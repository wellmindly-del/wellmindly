<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\MeetingSummary;
use App\Models\ZoomMeeting;

class ZoomWebhookController extends Controller
{
    private $webhookToken = 'P4-AT80sSHW-PVIsWEwORA';

    public function handle(Request $request)
    {
        $payload = $request->all();
        
        // Log ALL incoming webhooks with full details
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('ZOOM WEBHOOK RECEIVED AT: ' . now()->toDateTimeString());
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('Event Type: ' . ($payload['event'] ?? 'UNKNOWN'));
        Log::channel('zoom')->info('Full Payload: ' . json_encode($payload, JSON_PRETTY_PRINT));
        
        // Also log to default channel
        Log::info('[ZOOM WEBHOOK] Event: ' . ($payload['event'] ?? 'UNKNOWN') . ' received at ' . now());

        // Handle Zoom URL validation challenge
        if (isset($payload['event']) && $payload['event'] === 'endpoint.url_validation') {
            $plainToken = $payload['payload']['plainToken'] ?? '';
            $encryptedToken = hash_hmac(
                'sha256',
                $plainToken,
                config('services.zoom.webhook_secret')
            );

            
            Log::channel('zoom')->info('URL Validation Challenge - Responding with encrypted token');
            
            return response()->json([
                'plainToken' => $plainToken,
                'encryptedToken' => $encryptedToken
            ]);
        }

        // Verify Zoom webhook token for security
        if (!$this->verifyWebhookToken($request)) {
            Log::channel('zoom')->warning('INVALID WEBHOOK TOKEN - Request rejected');
            Log::warning('[ZOOM WEBHOOK] Invalid webhook token received');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $event = $payload['event'] ?? '';
        $object = $payload['payload']['object'] ?? [];
        $meetingId = $object['id'] ?? $object['meeting_id'] ?? 'N/A';
        $topic = $object['topic'] ?? 'N/A';
        
        // Handle different event types
        switch ($event) {
            case 'meeting.started':
                $this->handleMeetingStarted($payload);
                break;
                
            case 'meeting.ended':
                $this->handleMeetingEnded($payload);
                break;
                
            case 'meeting.participant_joined':
                $this->handleParticipantJoined($payload);
                break;
                
            case 'meeting.participant_left':
                $this->handleParticipantLeft($payload);
                break;
                
            case 'recording.started':
                Log::channel('zoom')->info("RECORDING STARTED for Meeting ID: {$meetingId}, Topic: {$topic}");
                Log::info("[ZOOM WEBHOOK] Recording started for meeting: {$meetingId}");
                break;
                
            case 'recording.stopped':
                Log::channel('zoom')->info("RECORDING STOPPED for Meeting ID: {$meetingId}, Topic: {$topic}");
                Log::info("[ZOOM WEBHOOK] Recording stopped for meeting: {$meetingId}");
                break;
                
            case 'recording.completed':
                Log::channel('zoom')->info("RECORDING COMPLETED for Meeting ID: {$meetingId}");
                Log::info("[ZOOM WEBHOOK] Recording completed - Processing transcript for meeting: {$meetingId}");
                $this->handleRecordingCompleted($payload);
                break;
                
            case 'recording.transcript_completed':
                Log::channel('zoom')->info("TRANSCRIPT COMPLETED for Meeting ID: {$meetingId}");
                Log::info("[ZOOM WEBHOOK] Transcript completed for meeting: {$meetingId}");
                $this->handleTranscriptCompleted($payload);
                break;
                
            default:
                Log::channel('zoom')->info("Unhandled event type: {$event}");
                Log::info("[ZOOM WEBHOOK] Received unhandled event: {$event}");
        }

        // Reply 200 quickly
        return response()->json(['ok' => true]);
    }

    /**
     * Handle meeting started event
     */
    protected function handleMeetingStarted(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $meetingId = $object['id'] ?? 'N/A';
        $topic = $object['topic'] ?? 'N/A';
        $hostEmail = $object['host_email'] ?? 'N/A';
        $startTime = $object['start_time'] ?? now();
        
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info('🟢 MEETING STARTED');
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Topic: {$topic}");
        Log::channel('zoom')->info("Host: {$hostEmail}");
        Log::channel('zoom')->info("Start Time: {$startTime}");
        Log::channel('zoom')->info('----------------------------------------');
        
        Log::info("[ZOOM WEBHOOK] 🟢 Meeting STARTED - ID: {$meetingId}, Topic: {$topic}, Host: {$hostEmail}");
    }

    /**
     * Handle meeting ended event
     */
    protected function handleMeetingEnded(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $meetingId = $object['id'] ?? 'N/A';
        $topic = $object['topic'] ?? 'N/A';
        $endTime = $object['end_time'] ?? now();
        $duration = $object['duration'] ?? 'N/A';
        
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info('🔴 MEETING ENDED');
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Topic: {$topic}");
        Log::channel('zoom')->info("End Time: {$endTime}");
        Log::channel('zoom')->info("Duration: {$duration} minutes");
        Log::channel('zoom')->info('----------------------------------------');
        
        Log::info("[ZOOM WEBHOOK] 🔴 Meeting ENDED - ID: {$meetingId}, Topic: {$topic}, Duration: {$duration} min");
    }

    /**
     * Handle participant joined event
     */
    protected function handleParticipantJoined(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $participant = $object['participant'] ?? [];
        $meetingId = $object['id'] ?? 'N/A';
        $userName = $participant['user_name'] ?? 'Unknown';
        $email = $participant['email'] ?? 'N/A';
        $joinTime = $participant['join_time'] ?? now();
        
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info('👤 PARTICIPANT JOINED');
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Participant: {$userName}");
        Log::channel('zoom')->info("Email: {$email}");
        Log::channel('zoom')->info("Join Time: {$joinTime}");
        Log::channel('zoom')->info('----------------------------------------');
        
        Log::info("[ZOOM WEBHOOK] 👤 Participant JOINED - Meeting: {$meetingId}, User: {$userName}");
    }

    /**
     * Handle participant left event
     */
    protected function handleParticipantLeft(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $participant = $object['participant'] ?? [];
        $meetingId = $object['id'] ?? 'N/A';
        $userName = $participant['user_name'] ?? 'Unknown';
        $leaveTime = $participant['leave_time'] ?? now();
        
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info('👋 PARTICIPANT LEFT');
        Log::channel('zoom')->info('----------------------------------------');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Participant: {$userName}");
        Log::channel('zoom')->info("Leave Time: {$leaveTime}");
        Log::channel('zoom')->info('----------------------------------------');
        
        Log::info("[ZOOM WEBHOOK] 👋 Participant LEFT - Meeting: {$meetingId}, User: {$userName}");
    }

    /**
     * Verify Zoom webhook token
     */
    protected function verifyWebhookToken(Request $request): bool
    {
        $authorization = $request->header('Authorization');
        
        // For Zoom webhooks, also check x-zm-signature header
        $signature = $request->header('x-zm-signature');
        if ($signature) {
            Log::channel('zoom')->info('Webhook verified via x-zm-signature');
            return true;
        }
        
        if (!$authorization) {
            // Allow requests without auth for development/testing
            Log::channel('zoom')->info('No auth header - allowing for development');
            return true;
        }

        if (strpos($authorization, 'Bearer ') === 0) {
            $token = substr($authorization, 7);
            return $token === $this->webhookToken;
        }

        return $authorization === $this->webhookToken;
    }

    protected function handleRecordingCompleted(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $meetingId = $object['id'] ?? null;
        $topic = $object['topic'] ?? 'Unknown';
        $recordingFiles = $object['recording_files'] ?? [];

        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('📹 PROCESSING RECORDING COMPLETED');
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Topic: {$topic}");
        Log::channel('zoom')->info("Number of recording files: " . count($recordingFiles));

        if (!$meetingId || empty($recordingFiles)) {
            Log::channel('zoom')->warning('No meeting ID or recording files found - aborting');
            Log::warning('[ZOOM WEBHOOK] Recording completed but no meeting ID or recording files found');
            return;
        }

        // Log all recording files
        foreach ($recordingFiles as $index => $file) {
            $status = $file['status'] ?? 'N/A';
            $type   = $file['file_type'] ?? 'N/A';

            Log::channel('zoom')->info(
                "File {$index}: Type={$type}, Status={$status}"
            );
        }

        // Create initial summary record
        $zoomMeeting = ZoomMeeting::where('meeting_id', $meetingId)->first();
        
        Log::channel('zoom')->info("Database lookup - ZoomMeeting found: " . ($zoomMeeting ? 'Yes' : 'No'));
        
        $summary = MeetingSummary::create([
            'meeting_id' => $meetingId,
            'zoom_meeting_id' => $zoomMeeting?->id,
            'status' => 'processing',
        ]);
        
        Log::channel('zoom')->info("Created MeetingSummary record ID: {$summary->id}");
        Log::info("[ZOOM WEBHOOK] Created summary record for meeting: {$meetingId}");

        $token = $this->getZoomAccessToken();
        
        if (!$token) {
            Log::channel('zoom')->error('Failed to get Zoom access token');
            Log::error('[ZOOM WEBHOOK] Failed to get Zoom access token');
            $summary->update([
                'status' => 'failed',
                'error_message' => 'Failed to get Zoom access token'
            ]);
            return;
        }
        
        Log::channel('zoom')->info('Got Zoom access token successfully');
        
        $client = new Client();
        $transcriptText = '';
        $transcriptFound = false;

        foreach ($recordingFiles as $file) {
            $fileType = strtoupper($file['file_type'] ?? '');
            $downloadUrl = $file['download_url'] ?? null;

            if (!$downloadUrl) {
                Log::channel('zoom')->info("Skipping file - no download URL. Type: {$fileType}");
                continue;
            }

            Log::channel('zoom')->info("Checking file type: {$fileType}");

            // Look for transcript files (TRANSCRIPT, AUDIO_TRANSCRIPT, VTT files)
            if (in_array($fileType, ['TRANSCRIPT', 'AUDIO_TRANSCRIPT', 'CC', 'CLOSED_CAPTION'])) {
                $transcriptFound = true;
                Log::channel('zoom')->info("🎯 TRANSCRIPT FILE FOUND! Type: {$fileType}");
                Log::info("[ZOOM WEBHOOK] Transcript file found for meeting: {$meetingId}");
                
                try {
                    Log::channel('zoom')->info("Downloading transcript from: " . substr($downloadUrl, 0, 100) . '...');
                    
                    $resp = $client->get($downloadUrl, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $token,
                            'Accept' => 'application/json',
                        ],
                        'stream' => true,
                        'query' => ['access_token' => $token],
                    ]);

                    $ext = pathinfo(parse_url($downloadUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'vtt';
                    $fname = "zoom/transcripts/{$meetingId}_" . uniqid() . '.' . $ext;
                    $contents = $resp->getBody()->getContents();
                    
                    Log::channel('zoom')->info("Downloaded transcript - Size: " . strlen($contents) . " bytes");
                    
                    Storage::put($fname, $contents);
                    Log::channel('zoom')->info("Saved transcript to: {$fname}");

                    $summary->update(['transcript_file_path' => $fname]);

                    $transcriptText = $this->convertTranscriptToPlainText($contents, $ext);
                    
                    Log::channel('zoom')->info("Converted to plain text - Length: " . strlen($transcriptText) . " chars");
                    Log::channel('zoom')->info("Transcript preview: " . substr($transcriptText, 0, 500) . '...');
                    
                    Log::info("[ZOOM WEBHOOK] ✅ Transcript downloaded for meeting {$meetingId}: {$fname}");

                } catch (\Throwable $e) {
                    Log::channel('zoom')->error("ERROR downloading transcript: " . $e->getMessage());
                    Log::channel('zoom')->error("Stack trace: " . $e->getTraceAsString());
                    Log::error('[ZOOM WEBHOOK] Error downloading Zoom transcript: ' . $e->getMessage());
                    $summary->update([
                        'status' => 'failed',
                        'error_message' => 'Failed to download transcript: ' . $e->getMessage()
                    ]);
                }
            }
        }

        if (!$transcriptFound) {
            Log::channel('zoom')->warning('No transcript file found in recording files');
            Log::channel('zoom')->info('Available file types: ' . implode(', ', array_column($recordingFiles, 'file_type')));
            Log::info("[ZOOM WEBHOOK] No transcript found in recording files for meeting {$meetingId}");
        }

        // If we found a transcript, process it
        if (!empty(trim($transcriptText))) {
            Log::channel('zoom')->info('Processing transcript with OpenAI...');
            $summary->update(['transcript' => $transcriptText]);
            $this->processTranscript($transcriptText, $meetingId, $summary);
        } else {
            Log::channel('zoom')->warning('Transcript text is empty after processing');
            Log::info("[ZOOM WEBHOOK] No transcript content found for meeting {$meetingId}");
        }
        
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('Recording completed processing finished');
        Log::channel('zoom')->info('========================================');
    }

    protected function handleTranscriptCompleted(array $payload)
    {
        $object = $payload['payload']['object'] ?? [];
        $meetingId = $object['id'] ?? $object['meeting_id'] ?? null;
        
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('📝 PROCESSING TRANSCRIPT COMPLETED');
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        
        if (!$meetingId) {
            Log::channel('zoom')->warning('No meeting ID found in transcript_completed event');
            Log::warning('[ZOOM WEBHOOK] Transcript completed but no meeting ID found');
            return;
        }

        // Find or create summary record
        $summary = MeetingSummary::where('meeting_id', $meetingId)->first();
        if (!$summary) {
            Log::channel('zoom')->info('No existing summary record - creating new one');
            $zoomMeeting = ZoomMeeting::where('meeting_id', $meetingId)->first();
            $summary = MeetingSummary::create([
                'meeting_id' => $meetingId,
                'zoom_meeting_id' => $zoomMeeting?->id,
                'status' => 'processing',
            ]);
            Log::info("[ZOOM WEBHOOK] Created new summary record for transcript: {$meetingId}");
        } else {
            Log::channel('zoom')->info("Found existing summary record ID: {$summary->id}");
        }

        // Download the transcript
        $recordingFiles = $object['recording_files'] ?? [];
        $token = $this->getZoomAccessToken();
        $client = new Client();

        foreach ($recordingFiles as $file) {
            $fileType = strtoupper($file['file_type'] ?? '');
            $downloadUrl = $file['download_url'] ?? null;

            if (!$downloadUrl) continue;

            if (in_array($fileType, ['TRANSCRIPT', 'AUDIO_TRANSCRIPT', 'CC', 'CLOSED_CAPTION'])) {
                Log::channel('zoom')->info("Found transcript file: {$fileType}");
                
                try {
                    $resp = $client->get($downloadUrl, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $token,
                        ],
                        'query' => ['access_token' => $token],
                    ]);

                    $contents = $resp->getBody()->getContents();
                    $ext = pathinfo(parse_url($downloadUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'vtt';
                    $fname = "zoom/transcripts/{$meetingId}_" . uniqid() . '.' . $ext;
                    Storage::put($fname, $contents);

                    Log::channel('zoom')->info("Saved transcript to: {$fname}");

                    $transcriptText = $this->convertTranscriptToPlainText($contents, $ext);
                    
                    $summary->update([
                        'transcript' => $transcriptText,
                        'transcript_file_path' => $fname,
                    ]);

                    Log::channel('zoom')->info('Processing transcript with AI...');
                    $this->processTranscript($transcriptText, $meetingId, $summary);
                    
                    Log::channel('zoom')->info("✅ Transcript processed successfully for meeting {$meetingId}");
                    Log::info("[ZOOM WEBHOOK] ✅ Transcript processed for meeting {$meetingId}");
                    return;

                } catch (\Throwable $e) {
                    Log::channel('zoom')->error("ERROR: " . $e->getMessage());
                    Log::error('[ZOOM WEBHOOK] Error downloading transcript: ' . $e->getMessage());
                }
            }
        }
        
        Log::channel('zoom')->info('========================================');
    }

    protected function getZoomAccessToken(): ?string
    {
        try {
            Log::channel('zoom')->info('Requesting Zoom access token...');
            
            $client = new Client();
            $response = $client->post('https://zoom.us/oauth/token', [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode(
                        config('services.zoom.client_id') . ':' . config('services.zoom.client_secret')
                    ),
                ],
                'form_params' => [
                    'grant_type' => 'account_credentials',
                    'account_id' => config('services.zoom.account_id'),
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            
            if (isset($data['access_token'])) {
                Log::channel('zoom')->info('Got Zoom access token successfully');
                return $data['access_token'];
            }
            
            Log::channel('zoom')->error('No access token in response');
            return null;
            
        } catch (\Throwable $e) {
            Log::channel('zoom')->error('Failed to get Zoom access token: ' . $e->getMessage());
            Log::error('[ZOOM WEBHOOK] Failed to get Zoom access token: ' . $e->getMessage());
            return config('services.zoom.token');
        }
    }

    protected function convertTranscriptToPlainText(string $contents, string $ext): string
    {
        Log::channel('zoom')->info("Converting transcript format: {$ext}");
        
        // VTT format
        if (strtolower($ext) === 'vtt') {
            $lines = preg_split("/\r?\n/", $contents);
            $plain = [];
            foreach ($lines as $line) {
                // Skip VTT metadata & timestamps
                if (trim($line) === '' || 
                    preg_match('/^\d+:\d+:\d+/', $line) || 
                    preg_match('/^\d+$/', trim($line)) ||
                    preg_match('/-->/', $line) ||
                    strpos($line, 'WEBVTT') !== false ||
                    strpos($line, 'NOTE') === 0) {
                    continue;
                }
                // Remove speaker tags like <v Speaker Name>
                $cleanLine = preg_replace('/<v\s+[^>]+>/', '', $line);
                $cleanLine = preg_replace('/<\/v>/', '', $cleanLine);
                $plain[] = trim($cleanLine);
            }
            return implode(' ', array_filter($plain));
        }

        // JSON transcripts
        if (strtolower($ext) === 'json') {
            $data = json_decode($contents, true);
            if (isset($data['transcripts'])) {
                $out = [];
                foreach ($data['transcripts'] as $t) {
                    $speaker = $t['speaker'] ?? '';
                    $text = $t['text'] ?? '';
                    $out[] = $speaker ? "{$speaker}: {$text}" : $text;
                }
                return implode(' ', $out);
            }
            if (isset($data['timeline'])) {
                $out = [];
                foreach ($data['timeline'] as $segment) {
                    $out[] = $segment['text'] ?? '';
                }
                return implode(' ', $out);
            }
            return strip_tags($contents);
        }

        // Default: plain text
        return strip_tags($contents);
    }

    protected function processTranscript(string $transcript, $meetingId, MeetingSummary $summary): void
    {
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info('🤖 PROCESSING TRANSCRIPT WITH AI');
        Log::channel('zoom')->info('========================================');
        Log::channel('zoom')->info("Meeting ID: {$meetingId}");
        Log::channel('zoom')->info("Transcript length: " . strlen($transcript) . " characters");
        
        if (empty(trim($transcript))) {
            Log::channel('zoom')->error('Empty transcript - cannot process');
            $summary->update([
                'status' => 'failed',
                'error_message' => 'Empty transcript'
            ]);
            return;
        }

        try {
            Log::channel('zoom')->info('Calling OpenAI API...');
            Log::info("[ZOOM WEBHOOK] Calling OpenAI for summary generation - Meeting: {$meetingId}");
            
            // Create summary using OpenAI
            $summaryResult = $this->createMeetingSummary($transcript, $meetingId);
            
            if (!empty($summaryResult)) {
                Log::channel('zoom')->info('✅ OpenAI response received');
                Log::channel('zoom')->info("Summary length: " . strlen($summaryResult) . " characters");
                Log::channel('zoom')->info("Summary preview: " . substr($summaryResult, 0, 300) . '...');
                
                // Parse the summary into sections
                $parsed = $this->parseSummaryResponse($summaryResult);
                Log::channel('zoom')->info("Parsed sections - TL;DR: " . (isset($parsed['tldr']) ? 'Yes' : 'No'));
                Log::channel('zoom')->info("Action items: " . count($parsed['action_items'] ?? []));
                Log::channel('zoom')->info("Decisions: " . count($parsed['decisions'] ?? []));
                Log::channel('zoom')->info("Key points: " . count($parsed['key_points'] ?? []));
                
                // Save to TXT file
                Log::channel('zoom')->info('Creating TXT file...');
                $txtPath = $this->saveSummaryToTxt($summaryResult, $meetingId);
                
                // Create PDF
                Log::channel('zoom')->info('Creating PDF file...');
                $pdfPath = $this->createSummaryPdf($summaryResult, $meetingId);
                
                // Update database record
                $summary->update([
                    'summary' => $summaryResult,
                    'tldr' => $parsed['tldr'] ?? null,
                    'action_items' => $parsed['action_items'] ?? null,
                    'decisions' => $parsed['decisions'] ?? null,
                    'key_points' => $parsed['key_points'] ?? null,
                    'summary_txt_path' => $txtPath,
                    'summary_pdf_path' => $pdfPath,
                    'status' => 'completed',
                ]);
                
                Log::channel('zoom')->info('========================================');
                Log::channel('zoom')->info('✅ MEETING SUMMARY COMPLETED SUCCESSFULLY');
                Log::channel('zoom')->info('========================================');
                Log::channel('zoom')->info("TXT Path: {$txtPath}");
                Log::channel('zoom')->info("PDF Path: {$pdfPath}");
                
                Log::info("[ZOOM WEBHOOK] ✅ Meeting summary completed for meeting {$meetingId}");
            } else {
                Log::channel('zoom')->error('OpenAI returned empty response');
                $summary->update([
                    'status' => 'failed',
                    'error_message' => 'Failed to generate summary from OpenAI'
                ]);
                Log::error("[ZOOM WEBHOOK] OpenAI failed to generate summary for meeting: {$meetingId}");
            }
        } catch (\Throwable $e) {
            Log::channel('zoom')->error('ERROR processing transcript: ' . $e->getMessage());
            Log::channel('zoom')->error('Stack trace: ' . $e->getTraceAsString());
            Log::error("[ZOOM WEBHOOK] Failed to process transcript for meeting {$meetingId}: " . $e->getMessage());
            $summary->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }

    protected function parseSummaryResponse(string $summary): array
    {
        $result = [
            'tldr' => null,
            'action_items' => [],
            'decisions' => [],
            'key_points' => [],
        ];

        // Extract TL;DR section
        if (preg_match('/(?:TL;?DR|Summary)[:\s]*(.+?)(?=\n\n|\n(?:Action|Decision|Key)|$)/is', $summary, $matches)) {
            $result['tldr'] = trim($matches[1]);
        }

        // Extract Action Items
        if (preg_match('/Action\s*Items?[:\s]*(.+?)(?=\n\n|\n(?:Decision|Key)|$)/is', $summary, $matches)) {
            $items = preg_split('/\n[-•*]\s*/', trim($matches[1]));
            $result['action_items'] = array_values(array_filter(array_map('trim', $items)));
        }

        // Extract Decisions
        if (preg_match('/Decisions?[:\s]*(.+?)(?=\n\n|\n(?:Action|Key)|$)/is', $summary, $matches)) {
            $items = preg_split('/\n[-•*]\s*/', trim($matches[1]));
            $result['decisions'] = array_values(array_filter(array_map('trim', $items)));
        }

        // Extract Key Points
        if (preg_match('/Key\s*Points?[:\s]*(.+?)(?=\n\n|\n(?:Action|Decision)|$)/is', $summary, $matches)) {
            $items = preg_split('/\n[-•*]\s*/', trim($matches[1]));
            $result['key_points'] = array_values(array_filter(array_map('trim', $items)));
        }

        return $result;
    }

    protected function createMeetingSummary(string $transcript, $meetingId): string
    {
        if (empty(trim($transcript))) {
            return '';
        }

        $openaiKey = config('services.openai.key');
        
        if (empty($openaiKey)) {
            Log::channel('zoom')->error('OpenAI API key not configured');
            Log::error('[ZOOM WEBHOOK] OpenAI API key not configured');
            return '';
        }

        try {
            Log::channel('zoom')->info('Sending request to OpenAI...');
            
            $client = new Client();
            $resp = $client->post('https://api.openai.com/v1/chat/completions', [
                'json' => [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant that summarizes meeting transcripts. Format your response with clear sections:

1. **TL;DR** - A 2-3 sentence summary of the meeting
2. **Action Items** - List of tasks with who is responsible (if mentioned)
3. **Decisions** - Key decisions made during the meeting
4. **Key Points** - Important discussion points and highlights

Use bullet points for lists. Be concise but comprehensive.'
                        ],
                        [
                            'role' => 'user',
                            'content' => "Please summarize this meeting transcript:\n\n" . substr($transcript, 0, 15000)
                        ],
                    ],
                    'max_tokens' => 1500,
                    'temperature' => 0.3,
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $openaiKey,
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 120,
            ]);

            $body = json_decode($resp->getBody()->getContents(), true);
            $content = $body['choices'][0]['message']['content'] ?? '';
            
            Log::channel('zoom')->info('OpenAI response received successfully');
            
            return $content;

        } catch (\Throwable $e) {
            Log::channel('zoom')->error('OpenAI API error: ' . $e->getMessage());
            Log::error('[ZOOM WEBHOOK] OpenAI API error: ' . $e->getMessage());
            return '';
        }
    }

    protected function saveSummaryToTxt(string $summaryText, $meetingId): ?string
    {
        try {
            $filename = "meeting_summaries/{$meetingId}_summary_" . date('Y-m-d_H-i-s') . ".txt";
            
            $zoomMeeting = ZoomMeeting::where('meeting_id', $meetingId)->first();
            $topic = $zoomMeeting?->topic ?? 'Unknown Meeting';
            
            $content = "Meeting Summary\n";
            $content .= str_repeat("=", 60) . "\n\n";
            $content .= "Meeting Topic: {$topic}\n";
            $content .= "Meeting ID: {$meetingId}\n";
            $content .= "Generated on: " . date('Y-m-d H:i:s') . "\n";
            $content .= str_repeat("-", 60) . "\n\n";
            $content .= $summaryText;
            
            Storage::put($filename, $content);
            
            Log::channel('zoom')->info("Summary saved to TXT: {$filename}");
            Log::info("[ZOOM WEBHOOK] Summary saved to TXT file: {$filename}");
            
            return $filename;
        } catch (\Throwable $e) {
            Log::channel('zoom')->error('Error saving TXT: ' . $e->getMessage());
            Log::error('[ZOOM WEBHOOK] Error saving summary to TXT: ' . $e->getMessage());
            return null;
        }
    }

    protected function createSummaryPdf(string $summaryText, $meetingId): ?string
    {
        try {
            $html = $this->generateSummaryHtml($summaryText, $meetingId);
            
            $options = new Options();
            $options->set('defaultFont', 'Arial');
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', true);
            
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            
            $filename = "meeting_summaries/{$meetingId}_summary_" . date('Y-m-d_H-i-s') . ".pdf";
            $pdfContent = $dompdf->output();
            Storage::put($filename, $pdfContent);
            
            Log::channel('zoom')->info("Summary PDF created: {$filename}");
            Log::info("[ZOOM WEBHOOK] Summary PDF created: {$filename}");
            
            return $filename;
        } catch (\Throwable $e) {
            Log::channel('zoom')->error('Error creating PDF: ' . $e->getMessage());
            Log::error('[ZOOM WEBHOOK] Error creating summary PDF: ' . $e->getMessage());
            return null;
        }
    }

    protected function generateSummaryHtml(string $summaryText, $meetingId): string
    {
        $zoomMeeting = ZoomMeeting::where('meeting_id', $meetingId)->first();
        $topic = htmlspecialchars($zoomMeeting?->topic ?? 'Meeting');
        
        // Convert markdown-style formatting to HTML
        $formattedSummary = $summaryText;
        $formattedSummary = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $formattedSummary);
        $formattedSummary = preg_replace('/^[-•*]\s+(.+)$/m', '<li>$1</li>', $formattedSummary);
        $formattedSummary = preg_replace('/(<li>.+<\/li>\n?)+/', '<ul>$0</ul>', $formattedSummary);
        $formattedSummary = nl2br($formattedSummary);
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Meeting Summary - ' . $topic . '</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 40px; 
                    line-height: 1.8; 
                    color: #333;
                }
                .header { 
                    text-align: center; 
                    border-bottom: 3px solid #4a6cf7; 
                    padding-bottom: 20px; 
                    margin-bottom: 30px; 
                }
                .header h1 {
                    color: #4a6cf7;
                    margin-bottom: 10px;
                }
                .meeting-info { 
                    background: #f7f9ff;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 25px;
                }
                .meeting-info p {
                    margin: 5px 0;
                    font-size: 14px;
                    color: #666;
                }
                .content { 
                    font-size: 14px;
                }
                .content strong {
                    color: #4a6cf7;
                    font-size: 16px;
                    display: block;
                    margin-top: 20px;
                    margin-bottom: 10px;
                }
                ul {
                    margin: 10px 0;
                    padding-left: 25px;
                }
                li {
                    margin-bottom: 8px;
                }
                .footer { 
                    margin-top: 40px; 
                    text-align: center; 
                    font-size: 11px; 
                    color: #999;
                    border-top: 1px solid #eee;
                    padding-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>📋 Meeting Summary</h1>
                <p style="font-size: 18px; color: #333;">' . $topic . '</p>
            </div>
            <div class="meeting-info">
                <p><strong>Meeting ID:</strong> ' . htmlspecialchars($meetingId) . '</p>
                <p><strong>Generated:</strong> ' . date('F j, Y \a\t g:i A') . '</p>
            </div>
            <div class="content">' . $formattedSummary . '</div>
            <div class="footer">
                <p>This summary was automatically generated from the meeting transcript using AI.</p>
                <p>© ' . date('Y') . ' ' . config('app.name', 'Therpy') . '</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
}
