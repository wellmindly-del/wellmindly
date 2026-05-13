<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TherapyChatbot;

class TherapyChatbotController extends Controller
{
    public function index(Request $request, $botSlug){

        $botslug = $botSlug;
        $bot = TherapyChatbot::where('slug', $botSlug)->first();
        if(!$bot){
            return redirect(url('ai-chatbot'));
        }

        return view('chatbot.index',compact('botslug','bot'));
    }

    public function stream(Request $request, $botSlug)
    {
        return response()->stream(function () use ($request, $botSlug) {

            ignore_user_abort(true);
            set_time_limit(0);
    
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', false);

            $apiKey = config('openai.api_key');
            $apiUrl = config('openai.url');
    
            // ✅ Validate URL (prevents your earlier error)
            if (!filter_var($apiUrl, FILTER_VALIDATE_URL)) {
                echo "data: " . json_encode(['error' => 'Invalid API URL']) . "\n\n";
                flush();
                return;
            }
    
            $userMessage = $request->input('message', '');
            $conversationHistory = json_decode($request->input('history', '[]'), true);
    
            if (!is_array($conversationHistory)) {
                $conversationHistory = [];
            }
    
            // ✅ Get bot
            $bot = TherapyChatbot::where('slug', $botSlug)->first();
    
            if (!$bot) {
                echo "data: " . json_encode(['error' => 'Bot not found']) . "\n\n";
                flush();
                return;
            }
    
            // ✅ Build system prompt
            $systemPrompt = $this->buildSystemPrompt($bot);
    
            $messages = [
                ["role" => "system", "content" => $systemPrompt]
            ];
    
            foreach ($conversationHistory as $msg) {
                if (isset($msg['role'], $msg['content'])) {
                    $messages[] = $msg;
                }
            }
    
            $messages[] = [
                "role" => "user",
                "content" => $userMessage
            ];
    
            $data = [
                "model" => "gpt-4o-mini",
                "messages" => $messages,
                "temperature" => 0.7,
                "max_tokens" => 1000,
                "stream" => true
            ];
    
            $ch = curl_init();
    
            curl_setopt_array($ch, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => false,
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/json",
                    "Authorization: Bearer {$apiKey}",
                    "Accept: text/event-stream"
                ],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
    
                CURLOPT_WRITEFUNCTION => function ($ch, $chunk) {
    
                    $lines = explode("\n", $chunk);
    
                    foreach ($lines as $line) {
                        $line = trim($line);
    
                        if (!$line) continue;
    
                        if ($line === "data: [DONE]") {
                            echo "data: [DONE]\n\n";
                            flush();
                            continue;
                        }
    
                        if (str_starts_with($line, "data: ")) {
                            $json = substr($line, 6);
                            $decoded = json_decode($json, true);
    
                            if (isset($decoded['choices'][0]['delta']['content'])) {
                                echo "data: " . json_encode([
                                    'content' => $decoded['choices'][0]['delta']['content']
                                ], JSON_UNESCAPED_UNICODE) . "\n\n";
    
                                flush(); // ✅ only flush (safe)
                            }
    
                            // ✅ Handle API error
                            if (isset($decoded['error'])) {
                                echo "data: " . json_encode([
                                    'error' => $decoded['error']['message']
                                ]) . "\n\n";
    
                                flush();
                            }
                        }
                    }
    
                    return strlen($chunk);
                }
            ]);
    
            curl_exec($ch);
    
            // ✅ cURL error handling
            if (curl_errno($ch)) {
                echo "data: " . json_encode([
                    'error' => curl_error($ch)
                ]) . "\n\n";
    
                flush();
            }
    
            curl_close($ch);
    
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    /**
     * 🔥 Build System Prompt Dynamically
     */
    private function buildSystemPrompt($bot)
    {
        return $bot->summary;
    }
}