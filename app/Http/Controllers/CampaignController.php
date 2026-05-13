<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\CampaignSubscriber;
use App\Models\NewsletterSubscriber;
use App\Models\CampaignLog;
use App\Models\SmtpSetting;  
use App\Models\CampaignUser;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\UserDetail;

class CampaignController extends Controller
{
    /* ────────────────────────────────────────────
     |  LIST
     ─────────────────────────────────────────── */
    public function index()
    {
       // $campaigns = Campaign::with('users')->select('id','description','name','type','mail_from','start_date','end_date','status')->latest()->get();
		
		$campaigns = Campaign::with(['users', 'subscribers'])
    ->select('id','description','name','type','mail_from','start_date','end_date','status')
    ->latest()
    ->get();
	
        $users     = User::select('id', 'name', 'email')->get();
		
		$subscribers = NewsletterSubscriber::active()
                ->select('id','email')
                ->get();

        $colleges  = \App\Models\College::select('id', 'college_name', 'short_name')
                    ->where('college_status', 'active')  // ← apne column ke hisaab se
                    ->orderBy('college_name')
                    ->get();

        return view('admin.campaigns.index', compact('campaigns', 'users', 'subscribers', 'colleges'));
    }

    /* ────────────────────────────────────────────
     |  CREATE — show form
     ─────────────────────────────────────────── */
    public function create()
    {
        $users = User::select('id', 'name', 'email')->where('role','user')->get();

        $colleges  = \App\Models\College::select('id', 'college_name', 'short_name')
                    ->where('college_status', 'active')  // ← apne column ke hisaab se
                    ->orderBy('college_name')
                    ->get();
					
		$subscribers = NewsletterSubscriber::active()
	->select('id','email')
	->get();

        return view('admin.campaigns.create', compact('users', 'subscribers','colleges'));
    }

    public function getCollegeStudents($collegeId)
    {
         $userDetails = UserDetail::with('user')
                    ->where('university_id', $collegeId)
                    ->where('status', 1)
                    ->get();
    
    // ✅ user_id alag se pass karo
    $list = view('admin.campaigns.studentsSelect', ['users' => $userDetails])->render();
        $data['status']  = true;
        $data['message']  = $list;
        return response()->json($data);
    }
    
    /* ────────────────────────────────────────────
     |  STORE
     ─────────────────────────────────────────── */
    public function store(Request $request) 
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'type'            => 'required|in:onetime,recursive',
            'mail_template'   => 'required|string',
            'mail_from'       => 'required|max:255',
            'mail_subject'    => 'required|string|max:255',
            'time_difference' => 'nullable|integer|min:0',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'status'          => 'required|in:active,inactive,draft',
            'user_ids'        => 'nullable|array',
            'user_ids.*'      => 'exists:users,id',
			'subscriber_ids'   => 'nullable|array',
            'subscriber_ids.*' => 'exists:newsletter_subscribers,id',
        ]);

        $campaign = Campaign::create([
            'name'            => $validated['name'],
            'description'     => $validated['description'] ?? null,
            'type'            => $validated['type'],
            'mail_template'   => $validated['mail_template'],
            'mail_from'       => $validated['mail_from'],
            'mail_subject'    => $validated['mail_subject'],
            'time_difference' => $validated['time_difference'] ?? 0,
            'start_date'      => $validated['start_date'],
            'end_date'        => $validated['end_date'] ?? null,
            'status'          => $validated['status'],
        ]);

        if (!empty($validated['user_ids'])) {
            foreach ($validated['user_ids'] as $userId) {
                CampaignUser::create([
                    'campaign_id' => $campaign->id,
                    'user_id'     => $userId,
                ]);
            }
        }
		
		if (!empty($validated['subscriber_ids'])) {
    foreach ($validated['subscriber_ids'] as $sid) {
        CampaignSubscriber::create([
            'campaign_id'   => $campaign->id,
            'subscriber_id' => $sid,
        ]);
    }
}

        return redirect()->route('admin.campaigns.index')
                         ->with('success', 'Campaign created successfully.');
    }

    /* ────────────────────────────────────────────
     |  EDIT — show form
     ─────────────────────────────────────────── */
    public function edit($id)
    {
        $campaign        = Campaign::with('users')->findOrFail($id);
        $users           = User::select('id', 'name', 'email')->get();
        $selectedUserIds = $campaign->users->pluck('id')->toArray();

        $colleges  = \App\Models\College::select('id', 'college_name', 'short_name')
                    ->where('college_status', 'active')  // ← apne column ke hisaab se
                    ->orderBy('college_name')
                    ->get();

    // ✅ Selected users ke college IDs nikalo
    $selectedCollegeIds = \App\Models\UserDetail::whereIn('user_id', $selectedUserIds)
                            ->pluck('university_id')
                            ->unique()
                            ->toArray(); 
							
	$subscribers = NewsletterSubscriber::active()
    ->select('id','email')
    ->get();

$selectedSubscriberIds = CampaignSubscriber::where('campaign_id', $id)
    ->pluck('subscriber_id')
    ->toArray();

        return view('admin.campaigns.edit', compact('campaign', 'users', 'selectedUserIds' , 'colleges' , 'subscribers', 'selectedSubscriberIds',  'selectedCollegeIds'));
    }

    /* ────────────────────────────────────────────
     |  UPDATE
     ─────────────────────────────────────────── */
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'type'            => 'required|in:onetime,recursive',
            'mail_template'   => 'required|string',
            'mail_from'       => 'required|max:255',
            'mail_subject'    => 'required|string|max:255',
            'time_difference' => 'nullable|integer|min:0',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'status'          => 'required|in:active,inactive,draft',
            'user_ids'        => 'nullable|array',
            'user_ids.*'      => 'exists:users,id',
			'subscriber_ids'   => 'nullable|array',
            'subscriber_ids.*' => 'exists:newsletter_subscribers,id',
        ]);

        $campaign->update([
            'name'            => $validated['name'],
            'description'     => $validated['description'] ?? null,
            'type'            => $validated['type'],
            'mail_template'   => $validated['mail_template'],
            'mail_from'       => $validated['mail_from'],
            'mail_subject'    => $validated['mail_subject'],
            'time_difference' => $validated['time_difference'] ?? 0,
            'start_date'      => $validated['start_date'],
            'end_date'        => $validated['end_date'] ?? null,
            'status'          => $validated['status'],
        ]);

        CampaignUser::where('campaign_id', $campaign->id)->delete();
        if (!empty($validated['user_ids'])) {
            foreach ($validated['user_ids'] as $userId) {
                CampaignUser::create([
                    'campaign_id' => $campaign->id,
                    'user_id'     => $userId,
                ]);
            }
        }
		
		CampaignSubscriber::where('campaign_id', $campaign->id)->delete();

if (!empty($validated['subscriber_ids'])) {
    foreach ($validated['subscriber_ids'] as $sid) {
        CampaignSubscriber::create([
            'campaign_id'   => $campaign->id,
            'subscriber_id' => $sid,
        ]);
    }
}

        return redirect()->route('admin.campaigns.index')
                         ->with('success', 'Campaign updated successfully.');
    }

    /* ────────────────────────────────────────────
     |  DELETE
     ─────────────────────────────────────────── */
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        CampaignUser::where('campaign_id', $campaign->id)->delete();
        $campaign->delete();

        return response()->json(['success' => true, 'message' => 'Campaign deleted successfully.']);
    }

    /* ────────────────────────────────────────────
     |  FILTER (AJAX)
     ─────────────────────────────────────────── */
    public function filter(Request $request)
    {
        $query = Campaign::with('users');

        if ($request->filled('name'))      $query->where('name', 'like', '%' . $request->name . '%');
        if ($request->filled('type'))      $query->where('type', $request->type);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('from_date')) $query->whereDate('start_date', '>=', $request->from_date);
        if ($request->filled('to_date'))   $query->whereDate('start_date', '<=', $request->to_date);

        $campaigns = $query->latest()->get();

        $count = collect(['name','type','status','from_date','to_date'])
                    ->filter(fn($f) => $request->filled($f))->count();

        $viewdata = view('admin.campaigns.table', compact('campaigns'))->render();

        return response()->json([
            'success' => true,
            'data'    => ['viewdata' => $viewdata, 'count' => $count],
        ]);
    }

    /* ════════════════════════════════════════════
     |  SEND CAMPAIGN MAILS  ← MAIN LOGIC
     |  Response: JSON with summary
     ════════════════════════════════════════════ */
public function sendCampaignMails()
{
    $today = Carbon::today();

    $campaigns = Campaign::with([
        'campaignUsers.user',
        'campaignSubscribers.subscriber'  // 👈 add kiya
    ])
        ->where('status', 'active')
        ->whereDate('start_date', '<=', $today)
        ->where(function ($q) use ($today) {
            $q->whereNull('end_date')
              ->orWhereDate('end_date', '>=', $today);
        })->get();

    if ($campaigns->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No active campaigns found.',
            'data'    => ['total_sent' => 0, 'total_failed' => 0, 'campaigns_processed' => 0],
        ]);
    }

    $totalSent   = 0;
    $totalFailed = 0;
    $details     = [];

    foreach ($campaigns as $campaign) {
        $sent   = 0;
        $failed = 0;

        // ── SMTP config (ek baar per campaign) ──
        $smtp = SmtpSetting::first();
        Mail::purge();
        config([
            'mail.mailer'       => 'smtp',
            'mail.host'         => $smtp->hostname,
            'mail.port'         => $smtp->port,
            'mail.username'     => $smtp->email,
            'mail.password'     => $smtp->password,
            'mail.encryption'   => $smtp->security,
            'mail.from.address' => $smtp->email,
            'mail.from.name'    => config('app.name'),
        ]);

        // ════════════════════════════════
        //  1. REGISTERED USERS
        // ════════════════════════════════
        foreach ($campaign->campaignUsers as $campaignUser) {
            $user = $campaignUser->user;

            if (!$user || !$user->email) {
                $failed++;
                CampaignLog::create([
                    'user_id'       => $campaignUser->user_id,
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => 'N/A',
                    'mail'          => $campaign->mail_template,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'failed',
                    'message'       => 'User not found or email missing.',
                ]);
                continue;
            }

            // Onetime check
            if ($campaign->type == 'onetime') {
                $alreadySent = CampaignLog::where('campaign_id', $campaign->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'sent')
                    ->exists();
                if ($alreadySent) continue;
            }

            // Recursive check
            if ($campaign->type == 'recursive') {
                $lastLog = CampaignLog::where('campaign_id', $campaign->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'sent')
                    ->latest()->first();

                if ($lastLog) {
                    $nextAllowed = Carbon::parse($lastLog->created_at)->addMinutes($campaign->time_difference);
                    if (now()->lt($nextAllowed)) continue;
                }
            }

            try {
                $mailBody = $this->replaceDynamicVars($campaign->mail_template, $user, $campaign);

                Mail::to($user->email)
                    ->send(new CampaignMail($mailBody, $campaign->mail_subject, $smtp->email,$user->name ));

                CampaignLog::create([
                    'user_id'       => $user->id,
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => $user->email,
                    'mail'          => $mailBody,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'sent',
                    'message'       => null,
                ]);
                $sent++;

            } catch (\Exception $e) {
                CampaignLog::create([
                    'user_id'       => $user->id,
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => $user->email,
                    'mail'          => $campaign->mail_template,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'failed',
                    'message'       => $e->getMessage(),
                ]);
                $failed++;
            }
        }

        // ════════════════════════════════
        //  2. NEWSLETTER SUBSCRIBERS
        // ════════════════════════════════
        foreach ($campaign->campaignSubscribers as $subRow) {
            $sub = $subRow->subscriber;

            if (!$sub || !$sub->email) {
                $failed++;
                CampaignLog::create([
                    'user_id'       => null,
					'subscriber_id' => $sub->id ?? null, 
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => 'N/A',
                    'mail'          => $campaign->mail_template,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'failed',
                    'message'       => 'Subscriber not found or email missing.',
                ]);
                continue;
            }

            // Onetime check — email_sent_to se (kyunki user_id null hai)
            if ($campaign->type == 'onetime') {
                $alreadySent = CampaignLog::where('campaign_id', $campaign->id)
                    ->where('email_sent_to', $sub->email)
                    ->where('status', 'sent')
                    ->exists();
                if ($alreadySent) continue;
            }

            // Recursive check — email_sent_to se
            if ($campaign->type == 'recursive') {
                $lastLog = CampaignLog::where('campaign_id', $campaign->id)
                    ->where('email_sent_to', $sub->email)
                    ->where('status', 'sent')
                    ->latest()->first();

                if ($lastLog) {
                    $nextAllowed = Carbon::parse($lastLog->created_at)->addMinutes($campaign->time_difference);
                    if (now()->lt($nextAllowed)) continue;
                }
            }

            try {
                // Subscriber ke liye basic replacement (user object nahi hai)
                $mailBody = str_replace(
                    ['{{user_name}}', '{{user_email}}'],
                    [$sub->email, $sub->email],
                    $campaign->mail_template
                );

                Mail::to($sub->email)
                    ->send(new CampaignMail($mailBody, $campaign->mail_subject, $smtp->email,$sub->email));

                CampaignLog::create([
                    'user_id'       => null,  // subscriber hai, user nahi
					'subscriber_id' => $sub->id,
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => $sub->email,
                    'mail'          => $mailBody,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'sent',
                    'message'       => null,
                ]);
                $sent++;

            } catch (\Exception $e) {
                CampaignLog::create([
                    'user_id'       => null,
					 'subscriber_id' => $sub->id,  
                    'campaign_id'   => $campaign->id,
                    'email_sent_to' => $sub->email,
                    'mail'          => $campaign->mail_template,
                    'subject'       => $campaign->mail_subject,
                    'status'        => 'failed',
                    'message'       => $e->getMessage(),
                ]);
                $failed++;
            }
        }

        $totalSent   += $sent;
        $totalFailed += $failed;
        $details[]    = [
            'campaign' => $campaign->name,
            'sent'     => $sent,
            'failed'   => $failed,
        ];
    }

    return response()->json([
        'success' => true,
        'message' => 'Mails processed successfully.',
        'data'    => [
            'campaigns_processed' => $campaigns->count(),
            'total_sent'          => $totalSent,
            'total_failed'        => $totalFailed,
            'details'             => $details,
        ],
    ]);
}

    public function logs($id)
    {
        $campaign = \App\Models\Campaign::with('campaignUsers')->findOrFail($id);
    
        // Paginated logs with user relation
        $logs = \App\Models\CampaignLog::with('user', 'subscriber')
            ->where('campaign_id', $campaign->id)
            ->latest()
            ->paginate(20);
    
        // Summary counts
        $sentCount   = \App\Models\CampaignLog::where('campaign_id', $campaign->id)->where('status', 'sent')->count();
        $failedCount = \App\Models\CampaignLog::where('campaign_id', $campaign->id)->where('status', 'failed')->count();
    
        // ✅ Pass logs as JSON for JS popup (key = log id)
        // We send all logs (not paginated) for the JS modal lookup
        $allLogs = \App\Models\CampaignLog::with('user', 'subscriber')
            ->where('campaign_id', $campaign->id)
            ->latest()
            ->get();
    
        $logsJson = $allLogs->mapWithKeys(function($log) {
			   // 👇 user hai to user name, subscriber hai to email, dono nahi to 'Unknown'
        if ($log->user_id && $log->user) {
            $displayName = $log->user->name;
        } elseif ($log->subscriber_id && $log->subscriber) {
            $displayName = 'Subscriber: ' . $log->subscriber->email;
        } else {
            $displayName = 'Unknown';
        }
		
		
            return [
                $log->id => [
                    'id'            => $log->id,
                  //  'user_name'     => $log->user->name  ?? 'User Removed',
                    'user_name'     => $displayName,
                    'email_sent_to' => $log->email_sent_to,
                    'subject'       => $log->subject,
                    'mail'          => $log->mail,       // full HTML template
                    'status'        => $log->status,
                    'message'       => $log->message,
                    'created_at'    => $log->created_at
                                        ? $log->created_at->format('d M Y, h:i A')
                                        : '—',
                ]
            ];
        });
    
        return view('admin.campaigns.logs', compact(
            'campaign',
            'logs',
            'sentCount',
            'failedCount',
            'logsJson'
        ));
    }

private function replaceDynamicVars(string $template, \App\Models\User $user, \App\Models\Campaign $campaign): string
{
    $replacements = [
        // User variables
        '{{user_name}}'          => $user->name   ?? '',
        '{{user_email}}'         => $user->email  ?? '',
        '{{user_phone}}'         => $user->phone  ?? '',
 
        // Campaign variables
        '{{campaign_name}}'      => $campaign->name         ?? '',
        '{{campaign_subject}}'   => $campaign->mail_subject ?? '',
        '{{campaign_start_date}}'=> $campaign->start_date
                                        ? \Carbon\Carbon::parse($campaign->start_date)->format('d M Y')
                                        : '',
        '{{campaign_end_date}}'  => $campaign->end_date
                                        ? \Carbon\Carbon::parse($campaign->end_date)->format('d M Y')
                                        : '',
 
        // App / System variables
        '{{app_name}}'           => config('app.name'),
        '{{app_url}}'            => config('app.url'),
        '{{current_date}}'       => now()->format('d M Y'),
        '{{current_year}}'       => now()->format('Y'),
 
        // Links
        '{{unsubscribe_url}}'    => config('app.url') . '/unsubscribe?email=' . urlencode($user->email ?? ''),
        '{{login_url}}'          => config('app.url') . '/login',
    ];
 
    return str_replace(
        array_keys($replacements),
        array_values($replacements),
        $template
    );
}
 
 
 
}
