<?php

namespace App\Http\Controllers;

use App\Models\ChatContact;
use App\Models\ChatMessageUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MessagingController extends Controller
{
    const ONLINE_MINUTES = 2;

    // ── Helpers ────────────────────────────────────────────────────
    private function avatarColor(int $id): string
    {
        $colors = [
            '#8b5cf6','#f59e0b','#ec4899','#06b6d4',
            '#10b981','#3b82f6','#f97316','#ef4444',
            '#14b8a6','#a855f7',
        ];
        return $colors[$id % count($colors)];
    }

    private function initials(string $name): string
    {
        $parts = explode(' ', trim($name));
        $init  = strtoupper(substr($parts[0], 0, 1));
        if (isset($parts[1])) $init .= strtoupper(substr($parts[1], 0, 1));
        return $init;
    }

    private function isOnline(?string $lastSeen): bool
    {
        if (!$lastSeen) return false;
        return \Carbon\Carbon::parse($lastSeen)
            ->gt(now()->subMinutes(self::ONLINE_MINUTES));
    }

    private function onlineLabel(?string $lastSeen): string
    {
        if (!$lastSeen) return 'Offline';
        $carbon = \Carbon\Carbon::parse($lastSeen);
        if ($carbon->gt(now()->subMinutes(self::ONLINE_MINUTES))) return 'Online';
        return 'Last seen ' . $carbon->diffForHumans();
    }

    /**
     * Format a message row for JSON response.
     * Handles text, images, videos, audio, and all file types.
     */
    private function formatMessage(ChatMessageUsers $msg, int $me): array
    {
        $isMe   = $msg->send_from == $me;
        $sender = User::find($msg->send_from);

        $data = [
            'id'          => $msg->id,
            'direction'   => $isMe ? 'outgoing' : 'incoming',
            'text'        => $msg->message ?? '',
            'time'        => $msg->send_date->format('h:i A'),
            'date'        => $msg->send_date->format('d M Y'),
            'seen'        => $msg->seen,
            'sender_name' => $sender->full_name ?? $sender->nick_name ?? 'User',
            'initials'    => $this->initials($sender->full_name ?? $sender->nick_name ?? 'U'),
            'color'       => $this->avatarColor($msg->send_from),
            'file_url'    => null,
            'file_name'   => null,
            'file_type'   => null,
            'file_size'   => null,
            'mime_type'   => null,
        ];

        if (!empty($msg->file_path)) {
            $data['file_url']  = asset('public/' . $msg->file_path);
            $data['file_name'] = $msg->file_name ?? basename($msg->file_path);
            $data['file_type'] = $msg->file_type ?? 'file';
            $data['file_size'] = $msg->file_size ?? null;
            $data['mime_type'] = $msg->mime_type ?? null;
        }

        return $data;
    }

    // ── PING ───────────────────────────────────────────────────────
    public function ping()
    {
        DB::table('users')
            ->where('id', Auth::id())
            ->update(['last_seen_at' => now()]);

        return response()->json(['ok' => true]);
    }

    // ── ONLINE STATUS ──────────────────────────────────────────────
    public function onlineStatus(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) return response()->json(['statuses' => []]);

        $users = DB::table('users')
            ->whereIn('id', $ids)
            ->select('id', 'last_seen_at')
            ->get();

        $statuses = [];
        foreach ($users as $u) {
            $online = $this->isOnline($u->last_seen_at);
            $statuses[$u->id] = [
                'online' => $online,
                'label'  => $this->onlineLabel($u->last_seen_at),
            ];
        }

        return response()->json(['statuses' => $statuses]);
    }

    // ── MAIN PAGE ──────────────────────────────────────────────────
    // public function index() 
    // {
    //     $me = Auth::id();
    //     DB::table('users')->where('id', $me)->update(['last_seen_at' => now()]);

    //     $contacts = ChatContact::with('contactUser')
    //         ->where('user_id', $me)
    //         ->orderByDesc('last_message_at')
    //         ->get()
    //         ->map(function ($c) use ($me) {
    //             $u = $c->contactUser;
    //             $lastMsg = ChatMessageUsers::conversation($me, $u->id)
    //                 ->latest('send_date')->first();
    //             $unread  = ChatMessageUsers::where('send_from', $u->id)
    //                 ->where('send_to', $me)->where('seen', '0')->count();

    //             $preview = 'No messages yet';
    //             if ($lastMsg) {
    //                 if (!empty($lastMsg->file_path)) {
    //                     $type = $lastMsg->file_type ?? 'file';
    //                     $icons = ['image' => '🖼️', 'video' => '🎬', 'audio' => '🎵', 'pdf' => '📄', 'doc' => '📝', 'sheet' => '📊', 'archive' => '🗜️'];
    //                     $icon = $icons[$type] ?? '📎';
    //                     $preview = $icon . ' ' . ($lastMsg->file_name ?? 'Attachment');
    //                 } else {
    //                     $preview = \Str::limit($lastMsg->message, 35);
    //                 }
    //             }

    //             return [
    //                 'id'       => $u->id,
    //                 'name'     => $u->full_name ?? $u->name,
    //                 'nick'     => $u->nick_name ?? '',
    //                 'role'     => $u->role ?? 'user',
    //                 'preview'  => $preview,
    //                 'time'     => $lastMsg ? $lastMsg->send_date->diffForHumans(null, true) : '',
    //                 'unread'   => $unread,
    //                 'color'    => $this->avatarColor($u->id),
    //                 'initials' => $this->initials($u->full_name ?? $u->name ?? $u->nick_name ?? 'U'),
    //                 'online'   => $this->isOnline($u->last_seen_at),
    //             ];
    //         });

    //     return view('customer.messaging.chat', compact('contacts'));
    // }

    public function index()
{
    $latestAssessment = DB::table('assessments')
        ->where('user_id', Auth::id())
        ->latest()
        ->first();

    $riskLevel = strtolower(trim($latestAssessment->risk_level ?? ''));

    $isStudent = Auth::user()->userDetail?->is_student == 1;

    if (
        $isStudent &&
        (
            !$latestAssessment ||
            $latestAssessment->is_completed != 1 ||
            $riskLevel === 'high'
        )
    ) {
        return redirect()->route('customer.dashboard');
    }

    // =========================
    // CHAT LOGIC
    // =========================

    $me = Auth::id();

    DB::table('users')
        ->where('id', $me)
        ->update(['last_seen_at' => now()]);

$contacts = ChatContact::with('contactUser')
            ->where('user_id', $me)
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($c) use ($me) {
                $u = $c->contactUser;
                $lastMsg = ChatMessageUsers::conversation($me, $u->id)
                    ->latest('send_date')->first();
                $unread  = ChatMessageUsers::where('send_from', $u->id)
                    ->where('send_to', $me)->where('seen', '0')->count();

                $preview = 'No messages yet';
                if ($lastMsg) {
                    if (!empty($lastMsg->file_path)) {
                        $type = $lastMsg->file_type ?? 'file';
                        $icons = ['image' => '🖼️', 'video' => '🎬', 'audio' => '🎵', 'pdf' => '📄', 'doc' => '📝', 'sheet' => '📊', 'archive' => '🗜️'];
                        $icon = $icons[$type] ?? '📎';
                        $preview = $icon . ' ' . ($lastMsg->file_name ?? 'Attachment');
                    } else {
                        $preview = \Str::limit($lastMsg->message, 35);
                    }
                }

                return [
                    'id'       => $u->id,
                    'name'     => $u->full_name ?? $u->name,
                    'nick'     => $u->nick_name ?? '',
                    'role'     => $u->role ?? 'user',
                    'preview'  => $preview,
                    'time'     => $lastMsg ? $lastMsg->send_date->diffForHumans(null, true) : '',
                    'unread'   => $unread,
                    'color'    => $this->avatarColor($u->id),
                    'initials' => $this->initials($u->full_name ?? $u->name ?? $u->nick_name ?? 'U'),
                    'online'   => $this->isOnline($u->last_seen_at),
                ];
            });

        return view('customer.messaging.chat', compact('contacts'));
    }


    // ── SEARCH ─────────────────────────────────────────────────────
    // public function search(Request $request)
    // {
    //     $q  = trim($request->get('q', ''));
    //     $me = Auth::id();

    //     if (strlen($q) < 1) return response()->json(['users' => []]);

    //     $alreadyAdded = ChatContact::where('user_id', $me)
    //         ->pluck('contact_user_id')->toArray();

    //     $users = User::where('id', '!=', $me)
    //         ->where('nick_name', 'LIKE', "%{$q}%")
    //         ->whereNotIn('id', $alreadyAdded)
    //         ->select('id', 'full_name', 'nick_name', 'role', 'last_seen_at')
    //         ->limit(10)->get()
    //         ->map(function ($u) {
    //             return [
    //                 'id'       => $u->id,
    //                 'name'     => $u->full_name ?? $u->name,
    //                 'nick'     => $u->nick_name,
    //                 'role'     => $u->role ?? 'user',
    //                 'color'    => $this->avatarColor($u->id),
    //                 'initials' => $this->initials($u->full_name ?? $u->nick_name ?? 'U'),
    //                 'online'   => $this->isOnline($u->last_seen_at),
    //             ];
    //         });

    //     return response()->json(['users' => $users]);
    // }

    public function search(Request $request)
{
    $q  = trim($request->get('q', ''));
    $me = Auth::id();

    $alreadyAdded = ChatContact::where('user_id', $me)
        ->pluck('contact_user_id')
        ->toArray();

    $users = User::where('id', '!=', $me)
        ->whereNotIn('id', $alreadyAdded)
        ->where('role', 'user')

        ->when($q, function ($query) use ($q) {
            $query->where('nick_name', 'LIKE', "%{$q}%");
        })

        ->select('id', 'full_name', 'nick_name', 'role', 'last_seen_at')
        ->limit(20)
        ->get()

        ->map(function ($u) {
            return [
                'id'       => $u->id,
                'name'     => $u->full_name ?? $u->name,
                'nick'     => $u->nick_name,
                'role'     => $u->role ?? 'user',
                'color'    => $this->avatarColor($u->id),
                'initials' => $this->initials($u->full_name ?? $u->nick_name ?? 'U'),
                'online'   => $this->isOnline($u->last_seen_at),
            ];
        });

    return response()->json([
        'users' => $users
    ]);
}

    // ── ADD CONTACT ────────────────────────────────────────────────
    public function addContact(Request $request)
    {
        $request->validate(['contact_id' => 'required|integer|exists:users,id']);
        $me        = Auth::id();
        $contactId = (int) $request->contact_id;

        if ($me === $contactId)
            return response()->json(['success' => false, 'message' => 'Apne aap ko add nahi kar sakte!']);

        ChatContact::firstOrCreate(
            ['user_id' => $me,        'contact_user_id' => $contactId],
            ['last_message_at' => now()]
        );
        ChatContact::firstOrCreate(
            ['user_id' => $contactId, 'contact_user_id' => $me],
            ['last_message_at' => now()]
        );

        $user = User::find($contactId);
        return response()->json([
            'success' => true,
            'contact' => [
                'id'       => $user->id,
                'name'     => $user->full_name ?? $user->name,
                'nick'     => $user->nick_name,
                'role'     => $user->role ?? 'user',
                'preview'  => 'No messages yet',
                'time'     => '',
                'unread'   => 0,
                'color'    => $this->avatarColor($user->id),
                'initials' => $this->initials($user->full_name ?? $user->nick_name ?? 'U'),
                'online'   => $this->isOnline($user->last_seen_at),
            ],
        ]);
    }

    // ── LOAD MESSAGES ──────────────────────────────────────────────
    public function messages(Request $request, $contactId)
    {
        $me        = Auth::id();
        $contactId = (int) $contactId;

        ChatMessageUsers::where('send_from', $contactId)
            ->where('send_to', $me)
            ->whereIn('seen', ['0', '2'])
            ->update(['seen' => '1']);

        $messages = ChatMessageUsers::conversation($me, $contactId)
            ->orderBy('send_date', 'asc')->get()
            ->map(fn($msg) => $this->formatMessage($msg, $me));

        $grouped = [];
        foreach ($messages as $msg) {
            $grouped[$msg['date']][] = $msg;
        }

        $contact    = User::find($contactId);
        $onlineInfo = [
            'online' => $this->isOnline($contact->last_seen_at ?? null),
            'label'  => $this->onlineLabel($contact->last_seen_at ?? null),
        ];

        return response()->json([
            'success'  => true,
            'messages' => $grouped,
            'online'   => $onlineInfo,
        ]);
    }

    // ── SEND (text + optional file) ────────────────────────────────
public function send(Request $request)
{
    $request->validate([
        'receiver_id' => 'required|integer|exists:users,id',
        'message'     => 'nullable|string|max:2000',
        'file'        => 'nullable|file|max:51200', // 50MB max
    ]);

    if (empty($request->message) && !$request->hasFile('file')) {
        return response()->json(['success' => false, 'message' => 'Message or file required']);
    }

    $me         = Auth::id();
    $receiverId = (int) $request->receiver_id;

    // Update last seen
    DB::table('users')->where('id', $me)->update(['last_seen_at' => now()]);

    $msgData = [
        'send_from' => $me,
        'send_to'   => $receiverId,
        'message'   => $request->message ?? '',
        'send_date' => now(),
        'seen'      => '2',
    ];

    if ($request->hasFile('file')) {
        $file = $request->file('file');

        // ✅ Store directly in public disk
        $path = $file->store('chat_attachments', 'public');

        $mimeType = $file->getMimeType();

        $msgData['file_path'] = $path;
        $msgData['file_name'] = $file->getClientOriginalName();
        $msgData['file_size'] = $file->getSize();
        $msgData['file_type'] = $this->categorizeFileType($mimeType);
        $msgData['mime_type'] = $mimeType;
    }

    // Create message
    $msg = ChatMessageUsers::create($msgData);

    // Update contacts
    ChatContact::firstOrCreate(
        ['user_id' => $me, 'contact_user_id' => $receiverId],
        ['last_message_at' => now()]
    );
    ChatContact::firstOrCreate(
        ['user_id' => $receiverId, 'contact_user_id' => $me],
        ['last_message_at' => now()]
    );

    ChatContact::where('user_id', $me)->where('contact_user_id', $receiverId)
        ->update(['last_message_at' => now()]);
    ChatContact::where('user_id', $receiverId)->where('contact_user_id', $me)
        ->update(['last_message_at' => now()]);

    return response()->json([
        'success' => true,
        'message' => $this->formatMessage($msg, $me),
    ]);
}

    /**
     * Categorize MIME type into a simple label for the frontend.
     */
    private function categorizeFileType(string $mime): string
    {
        if (str_starts_with($mime, 'image/')) return 'image';
        if (str_starts_with($mime, 'video/')) return 'video';
        if (str_starts_with($mime, 'audio/')) return 'audio';
        if (in_array($mime, ['application/pdf'])) return 'pdf';
        if (in_array($mime, [
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ])) return 'doc';
        if (in_array($mime, [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ])) return 'sheet';
        if (in_array($mime, [
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed'
        ])) return 'archive';
        return 'file';
    }

    // ── POLL ───────────────────────────────────────────────────────
    public function poll(Request $request, $contactId)
    {
        $me        = Auth::id();
        $contactId = (int) $contactId;
        $afterId   = (int) $request->get('after', 0);

        DB::table('users')->where('id', $me)->update(['last_seen_at' => now()]);

        $newMessages = ChatMessageUsers::where('send_from', $contactId)
            ->where('send_to', $me)
            ->where('id', '>', $afterId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn($msg) => $this->formatMessage($msg, $me));

        if ($newMessages->count() > 0) {
            ChatMessageUsers::where('send_from', $contactId)
                ->where('send_to', $me)
                ->whereIn('seen', ['0', '2'])
                ->update(['seen' => '1']);
        }

        $seenMyMessages = ChatMessageUsers::where('send_from', $me)
            ->where('send_to', $contactId)
            ->where('seen', '1')
            ->pluck('id');

        $contact = DB::table('users')
            ->where('id', $contactId)
            ->select('last_seen_at')
            ->first();

        return response()->json([
            'success'          => true,
            'new_messages'     => $newMessages,
            'seen_message_ids' => $seenMyMessages,
            'online'           => [
                'online' => $this->isOnline($contact->last_seen_at ?? null),
                'label'  => $this->onlineLabel($contact->last_seen_at ?? null),
            ],
        ]);
    }

    // ── GLOBAL POLL ────────────────────────────────────────────────
    public function globalPoll(Request $request)
    {
        $me      = Auth::id();
        $afterId = (int) $request->get('after', 0);

        DB::table('users')->where('id', $me)->update(['last_seen_at' => now()]);

        $totalUnread = ChatMessageUsers::where('send_to', $me)
			 ->whereIn('seen', ['0', '2'])
            ->count();

        $perContact = ChatMessageUsers::where('send_to', $me)
            ->whereIn('seen', ['0', '2'])
            ->select('send_from', DB::raw('count(*) as cnt'))
            ->groupBy('send_from')
            ->get()
            ->pluck('cnt', 'send_from');

        $newMsgs = ChatMessageUsers::where('send_to', $me) 
            ->where('id', '>', $afterId)
            ->whereIn('seen', ['0', '2'])
            ->select('id', 'send_from', 'message', 'file_name', 'file_path', 'file_type', 'send_date')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($msg) {
                $type = $msg->file_type ?? 'file';
                $icons = ['image' => '🖼️', 'video' => '🎬', 'audio' => '🎵', 'pdf' => '📄', 'doc' => '📝', 'sheet' => '📊', 'archive' => '🗜️'];
                $icon = $icons[$type] ?? '📎';
                $preview = !empty($msg->file_path)
                    ? $icon . ' ' . ($msg->file_name ?? 'Attachment')
                    : \Str::limit($msg->message, 35);
					
					       // Sender ki info fetch karo
        $sender = User::select('id','full_name','nick_name','role','last_seen_at')
            ->find($msg->send_from);
			
                return [
                    'id'         => $msg->id,
                    'contact_id' => $msg->send_from,
                    'preview'    => $preview,
                    'time'       => $msg->send_date->diffForHumans(null, true),
					'sender' => [
                'id'       => $sender->id,
                'name'     => $sender->full_name ?? $sender->nick_name ?? 'User',
                'nick'     => $sender->nick_name ?? '',
                'role'     => $sender->role ?? 'user',
                'color'    => $this->avatarColor($sender->id),
                'initials' => $this->initials($sender->full_name ?? $sender->nick_name ?? 'U'),
                'online'   => $this->isOnline($sender->last_seen_at),
            ],
                ]; 
            });

        return response()->json([
            'success'         => true,
            'total_unread'    => $totalUnread,
            'contacts_unread' => $perContact,
            'new_messages'    => $newMsgs,
        ]);
    }

    // ── DELETE MESSAGE ─────────────────────────────────────────────
    public function deleteMessage($id)
    {
        $me  = Auth::id();
        $msg = ChatMessageUsers::where('id', $id)->where('send_from', $me)->first();
        if (!$msg) return response()->json(['success' => false]);

        if (!empty($msg->file_path)) {
            Storage::disk('public')->delete($msg->file_path);
        }

        $msg->update(['deleted_by' => $me]); 
        $msg->delete();
        return response()->json(['success' => true]);
    }

    // ── UNREAD COUNT ───────────────────────────────────────────────
    public function unreadCount()
    {
        $count = ChatMessageUsers::where('send_to', Auth::id())
            ->whereIn('seen', ['0', '2'])
            ->count();
        return response()->json(['count' => $count]);
    }

    // ── REMOVE CONTACT ─────────────────────────────────────────────
    public function removeContact(Request $request)
    {
        $request->validate(['contact_id' => 'required|integer']);
        ChatContact::where('user_id', Auth::id())
            ->where('contact_user_id', $request->contact_id)
            ->delete();
        return response()->json(['success' => true]);
    }
}