<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ChatMessageUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminChatController extends Controller
{
    const ONLINE_MINUTES = 2;

    // ── Helpers ────────────────────────────────────────────────────
    private function avatarColor(int $id): string
    {
        $colors = ['#8b5cf6','#f59e0b','#ec4899','#06b6d4','#10b981','#3b82f6','#f97316','#ef4444','#14b8a6','#a855f7'];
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
        return \Carbon\Carbon::parse($lastSeen)->gt(now()->subMinutes(self::ONLINE_MINUTES));
    }

    private function onlineLabel(?string $lastSeen): string
    {
        if (!$lastSeen) return 'Offline';
        $carbon = \Carbon\Carbon::parse($lastSeen);
        if ($carbon->gt(now()->subMinutes(self::ONLINE_MINUTES))) return 'Online';
        return 'Last seen ' . $carbon->diffForHumans();
    }

    private function formatMessage(ChatMessageUsers $msg): array
    {
        $sender = User::find($msg->send_from);
        $data   = [
            'id'          => $msg->id,
            'send_from'   => $msg->send_from,
            'send_to'     => $msg->send_to,
            'text'        => $msg->message ?? '',
            'time'        => $msg->send_date->format('h:i A'),
            'date'        => $msg->send_date->format('d M Y'),
            'seen'        => $msg->seen,
            'sender_name' => $sender->full_name ?? $sender->nick_name ?? 'User',
            'sender_nick' => $sender->nick_name ?? '',
            'initials'    => $this->initials($sender->full_name ?? $sender->nick_name ?? 'U'),
            'color'       => $this->avatarColor($msg->send_from),
            'file_url'    => null, 'file_name' => null,
            'file_type'   => null, 'file_size' => null, 'mime_type' => null,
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

    private function buildConvSummary($conv): ?array
    {
        $userA   = User::find($conv->user_a);
        $userB   = User::find($conv->user_b);
        $lastMsg = ChatMessageUsers::find($conv->last_msg_id);
        if (!$userA || !$userB) return null;

        $preview = 'No messages';
        if ($lastMsg) {
            if (!empty($lastMsg->file_path)) {
                $type    = $lastMsg->file_type ?? 'file';
                $icons   = ['image'=>'🖼️','video'=>'🎬','audio'=>'🎵','pdf'=>'📄','doc'=>'📝','sheet'=>'📊','archive'=>'🗜️'];
                $preview = ($icons[$type] ?? '📎') . ' ' . ($lastMsg->file_name ?? 'Attachment');
            } else {
                $preview = \Str::limit($lastMsg->message ?? '', 40);
            }
        }

        // $unread = ChatMessageUsers::where(function ($q) use ($conv) {
            // $q->where('send_from', $conv->user_a)->where('send_to', $conv->user_b);
        // })->orWhere(function ($q) use ($conv) {
            // $q->where('send_from', $conv->user_b)->where('send_to', $conv->user_a);
        // })->whereIn('seen', ['0', '2'])->count();
		
		$unread = ChatMessageUsers::where(function ($q) use ($conv) {
    $q->where(function ($q2) use ($conv) {
        $q2->where('send_from', $conv->user_a)
           ->where('send_to', $conv->user_b);
    })
    ->orWhere(function ($q2) use ($conv) {
        $q2->where('send_from', $conv->user_b)
           ->where('send_to', $conv->user_a);
    });
})
->whereIn('seen', ['0', '2'])  // '0' for unread, '2' for pending or unseen
->count();

        // $mediaCount = ChatMessageUsers::where(function ($q) use ($conv) {
            // $q->where('send_from', $conv->user_a)->where('send_to', $conv->user_b);
        // })->orWhere(function ($q) use ($conv) {
            // $q->where('send_from', $conv->user_b)->where('send_to', $conv->user_a);
        // })->whereNotNull('file_path')->where('file_path', '!=', '')->count();
		
$mediaCount = ChatMessageUsers::where(function ($q) use ($conv) {
    $q->where(function ($q2) use ($conv) {
        $q2->where('send_from', $conv->user_a)
           ->where('send_to', $conv->user_b);
    })
    ->orWhere(function ($q2) use ($conv) {
        $q2->where('send_from', $conv->user_b)
           ->where('send_to', $conv->user_a);
    });
})
->whereNotNull('file_path')
->count();
		



        return [
            'conv_key'        => $conv->user_a . '_' . $conv->user_b,
            'user_a_id'       => $conv->user_a,
            'user_b_id'       => $conv->user_b,
            'user_a_name'     => $userA->nick_name ?? $userA->full_name ?? 'User',
            'user_b_name'     => $userB->nick_name ?? $userB->full_name ?? 'User',
            'user_a_initials' => $this->initials($userA->full_name ?? $userA->nick_name ?? 'U'),
            'user_b_initials' => $this->initials($userB->full_name ?? $userB->nick_name ?? 'U'),
            'user_a_color'    => $this->avatarColor($conv->user_a),
            'user_b_color'    => $this->avatarColor($conv->user_b),
            'user_a_online'   => $this->isOnline($userA->last_seen_at),
            'user_b_online'   => $this->isOnline($userB->last_seen_at),
            'user_a_role'     => $userA->role ?? 'user',
            'user_b_role'     => $userB->role ?? 'user',
            'preview'         => $preview,
            'last_msg_at'     => $lastMsg ? $lastMsg->send_date->diffForHumans(null, true) : '',
            'last_msg_ts'     => $lastMsg ? $lastMsg->send_date->timestamp : 0,
            'total_messages'  => $conv->total_messages,
            'total_unread'    => $unread,
            'media_count'     => $mediaCount,
        ];
    }

    private function getRawConversations()
    {
        return DB::table('messagingchat_messages as m')
            ->select(
                DB::raw('LEAST(m.send_from, m.send_to) as user_a'),
                DB::raw('GREATEST(m.send_from, m.send_to) as user_b'),
                DB::raw('MAX(m.id) as last_msg_id'),
                DB::raw('MAX(m.send_date) as last_msg_at'),
                DB::raw('COUNT(*) as total_messages')
            )
            ->whereNull('m.deleted_at')
            ->groupBy('user_a', 'user_b')
            ->orderByDesc('last_msg_at')
            ->get();
    }

    // ── MAIN PAGE ──────────────────────────────────────────────────
    public function index()
    {
        $conversations = $this->getRawConversations();
        $formatted     = $conversations->map(fn($c) => $this->buildConvSummary($c))->filter()->values();

        $totalUsers    = User::count();
        $totalMessages = ChatMessageUsers::count();
        $activeToday   = ChatMessageUsers::whereDate('send_date', today())->count();
        $onlineNow     = User::where('last_seen_at', '>=', now()->subMinutes(self::ONLINE_MINUTES))->count();
        $totalUnread   = ChatMessageUsers::whereIn('seen', ['0', '2'])->count();
        $mediaMessages = ChatMessageUsers::whereNotNull('file_path')->count();
		
        return view('admin.chat.index', compact(
            'formatted','totalUsers','totalMessages','activeToday','onlineNow','totalUnread','mediaMessages'
        ));
    }

    // ── CONVERSATIONS POLL (5s) ────────────────────────────────────
    public function convPoll(Request $request)
    {
        $conversations = $this->getRawConversations();
        $formatted     = $conversations->map(fn($c) => $this->buildConvSummary($c))->filter()->values();
        $totalUnread   = ChatMessageUsers::whereIn('seen', ['0','2'])->count();

        return response()->json([
            'success'       => true,
            'conversations' => $formatted,
            'total_unread'  => $totalUnread,
            'latest_ts'     => $formatted->max('last_msg_ts') ?? 0,
        ]);
    }

    // ── MESSAGES POLL (3s) ─────────────────────────────────────────
    public function msgPoll(Request $request, $userAId, $userBId)
    {
        $userAId = (int) $userAId;
        $userBId = (int) $userBId;
        $afterId = (int) $request->get('after', 0);

        $newMessages = ChatMessageUsers::where(function ($q) use ($userAId, $userBId) {
            $q->where('send_from', $userAId)->where('send_to', $userBId);
        })->orWhere(function ($q) use ($userAId, $userBId) {
            $q->where('send_from', $userBId)->where('send_to', $userAId);
        })->where('id', '>', $afterId)->orderBy('send_date','asc')
          ->get()->map(fn($msg) => $this->formatMessage($msg));

        return response()->json(['success' => true, 'new_messages' => $newMessages]);
    }

    // ── LOAD FULL MESSAGES ─────────────────────────────────────────
    public function messages(Request $request, $userAId, $userBId)
    {
        $userAId  = (int) $userAId;
        $userBId  = (int) $userBId;
        // $messages = ChatMessageUsers::where(function ($q) use ($userAId, $userBId) {
            // $q->where('send_from', $userAId)->where('send_to', $userBId);
        // })->orWhere(function ($q) use ($userAId, $userBId) {
            // $q->where('send_from', $userBId)->where('send_to', $userAId);
        // })->orderBy('send_date','asc')->get()->map(fn($msg) => $this->formatMessage($msg));
		
		$messages = ChatMessageUsers::where(function ($q) use ($userAId, $userBId) {
    // Group the conditions inside a nested where block
    $q->where(function ($q2) use ($userAId, $userBId) {
        $q2->where('send_from', $userAId)
           ->where('send_to', $userBId);
    })
    ->orWhere(function ($q2) use ($userAId, $userBId) {
        $q2->where('send_from', $userBId)
           ->where('send_to', $userAId);
    });
})
->orderBy('send_date', 'asc')
->get()
->map(fn($msg) => $this->formatMessage($msg));

        $grouped = [];
        foreach ($messages as $msg) { $grouped[$msg['date']][] = $msg; }

        $userA      = User::find($userAId);
        $userB      = User::find($userBId);
        // $mediaCount = ChatMessageUsers::where(function ($q) use ($userAId, $userBId) {
            // $q->where('send_from', $userAId)->where('send_to', $userBId);
        // })->orWhere(function ($q) use ($userAId, $userBId) {
            // $q->where('send_from', $userBId)->where('send_to', $userAId);
        // })->whereNotNull('file_path')->count();
		
		$mediaCount = ChatMessageUsers::where(function ($q) use ($userAId, $userBId) {
    $q->where(function ($q2) use ($userAId, $userBId) {
        $q2->where('send_from', $userAId)
           ->where('send_to', $userBId);
    })
    ->orWhere(function ($q2) use ($userAId, $userBId) {
        $q2->where('send_from', $userBId)
           ->where('send_to', $userAId);
    });
})
->whereNotNull('file_path')
->whereRaw("TRIM(file_path) != ''")   // optional but recommended
->count();
		
	

        $aToB = ChatMessageUsers::where('send_from', $userAId)->where('send_to', $userBId)->count();
        $bToA = ChatMessageUsers::where('send_from', $userBId)->where('send_to', $userAId)->count();

        return response()->json([
            'success'  => true,
            'messages' => $grouped,
            'last_id'  => $messages->isNotEmpty() ? $messages->last()['id'] : 0,
            'user_a'   => ['id'=>$userA->id,'name'=>$userA->nick_name??$userA->full_name??'User','initials'=>$this->initials($userA->full_name??$userA->nick_name??'U'),'color'=>$this->avatarColor($userA->id),'online'=>$this->isOnline($userA->last_seen_at),'label'=>$this->onlineLabel($userA->last_seen_at),'role'=>$userA->role??'user','msg_count'=>$aToB],
            'user_b'   => ['id'=>$userB->id,'name'=>$userB->nick_name??$userB->full_name??'User','initials'=>$this->initials($userB->full_name??$userB->nick_name??'U'),'color'=>$this->avatarColor($userB->id),'online'=>$this->isOnline($userB->last_seen_at),'label'=>$this->onlineLabel($userB->last_seen_at),'role'=>$userB->role??'user','msg_count'=>$bToA],
            'stats'    => ['total'=>$messages->count(),'media'=>$mediaCount,'a_to_b'=>$aToB,'b_to_a'=>$bToA],
        ]);
    }

    // ── SEARCH CONVERSATIONS ───────────────────────────────────────
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 1) return response()->json(['conversations' => []]);

        $matchedUsers = User::where('nick_name','LIKE',"%{$q}%")->orWhere('full_name','LIKE',"%{$q}%")->pluck('id');
        if ($matchedUsers->isEmpty()) return response()->json(['conversations' => []]);

        $conversations = DB::table('chat_message_users as m')
            ->select(DB::raw('LEAST(m.send_from, m.send_to) as user_a'),DB::raw('GREATEST(m.send_from, m.send_to) as user_b'),DB::raw('MAX(m.id) as last_msg_id'),DB::raw('MAX(m.send_date) as last_msg_at'),DB::raw('COUNT(*) as total_messages'))
            ->where(function ($q2) use ($matchedUsers) { $q2->whereIn('m.send_from',$matchedUsers)->orWhereIn('m.send_to',$matchedUsers); })
            ->groupBy('user_a','user_b')->orderByDesc('last_msg_at')->limit(20)->get();

        $formatted = $conversations->map(fn($c) => $this->buildConvSummary($c))->filter()->values();
        return response()->json(['conversations' => $formatted]);
    }

    // ── SEARCH WITHIN MESSAGES ─────────────────────────────────────
    public function searchMessages(Request $request, $userAId, $userBId)
    {
        $q       = trim($request->get('q',''));
        $userAId = (int) $userAId;
        $userBId = (int) $userBId;
        if(!$q) return response()->json(['results'=>[]]);

        $msgs = ChatMessageUsers::where(function ($qb) use ($userAId,$userBId) {
            $qb->where('send_from',$userAId)->where('send_to',$userBId);
        })->orWhere(function ($qb) use ($userAId,$userBId) {
            $qb->where('send_from',$userBId)->where('send_to',$userAId);
        })->where('message','LIKE',"%{$q}%")->orderBy('send_date','desc')->limit(30)
          ->get()->map(fn($msg) => $this->formatMessage($msg));

        return response()->json(['results' => $msgs]);
    }

    // ── STATS REFRESH ──────────────────────────────────────────────
    public function stats()
    {
        return response()->json([
            'total_users'    => User::count(),
            'total_messages' => ChatMessageUsers::count(),
            'active_today'   => ChatMessageUsers::whereDate('send_date', today())->count(),
            'online_now'     => User::where('last_seen_at','>=',now()->subMinutes(self::ONLINE_MINUTES))->count(),
            'total_unread'   => ChatMessageUsers::whereIn('seen',['0','2'])->count(),
            'media_messages' => ChatMessageUsers::whereNotNull('file_path')->count(),
        ]);
    }

    // ── EXPORT CONVERSATION ────────────────────────────────────────
    public function export(Request $request, $userAId, $userBId)
    {
        $userAId = (int) $userAId;
        $userBId = (int) $userBId;
        $format  = $request->get('format', 'txt');

        $messages = ChatMessageUsers::where(function ($q) use ($userAId,$userBId) {
            $q->where('send_from',$userAId)->where('send_to',$userBId);
        })->orWhere(function ($q) use ($userAId,$userBId) {
            $q->where('send_from',$userBId)->where('send_to',$userAId);
        })->orderBy('send_date','asc')->get();

        $userA = User::find($userAId);
        $userB = User::find($userBId);
        $nameA = $userA->nick_name ?? $userA->full_name ?? "User{$userAId}";
        $nameB = $userB->nick_name ?? $userB->full_name ?? "User{$userBId}";

        if ($format === 'csv') {
            $headers  = ['Content-Type'=>'text/csv','Content-Disposition'=>"attachment; filename=\"chat_{$nameA}_{$nameB}.csv\""];
            $callback = function () use ($messages, $nameA, $nameB, $userAId) {
                $h = fopen('php://output','w');
                fputcsv($h, ['ID','Sender','Receiver','Message','File','Seen','Time']);
                foreach ($messages as $msg) {
                    fputcsv($h, [$msg->id, $msg->send_from==$userAId?$nameA:$nameB, $msg->send_from==$userAId?$nameB:$nameA, $msg->message??'', $msg->file_name??'', $msg->seen, $msg->send_date->format('Y-m-d H:i:s')]);
                }
                fclose($h);
            };
            return response()->stream($callback, 200, $headers);
        }

        $lines = ["Chat Export: {$nameA} ↔ {$nameB}", "Exported: ".now()->format('d M Y H:i'), str_repeat('─',50),''];
        foreach ($messages as $msg) {
            $sender = $msg->send_from==$userAId ? $nameA : $nameB;
            $text   = $msg->message ?? ($msg->file_name ? "[File: {$msg->file_name}]" : '');
            $lines[] = "[{$msg->send_date->format('d M Y h:i A')}] {$sender}: {$text}";
        }
        return response(implode("\n",$lines), 200, [
            'Content-Type'        => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"chat_{$nameA}_{$nameB}.txt\"",
        ]);
    }
	
	
	
	public function unreadCount()
{
    //$count = Message::where('is_read', 0)->count(); // apni condition adjust kar lena
	$totalUnread   = ChatMessageUsers::whereIn('seen', ['0', '2'])->count();
    return response()->json([
        'count' => $totalUnread
    ]);
}

}