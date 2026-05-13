<script>
    var slug = '<?=$bot->slug?>';
    var botname = '<?=$bot->name?>';
    const csrfToken = '{{ csrf_token() }}';
    var boturl = '{{url('help/'.$bot->slug)}}';
    var botimg = '{{$bot->image??url('public/assets/img/mindly_logo.png')}}';
</script>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $bot->name??ResetMindly ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('public/chatbot/assets/style.css') ?>">
    <style>
      .chat-header {
            display: flex;
            justify-content: flex-start; /* Aligns the link to the left */
            padding: 15px 20px;
            width: 100%;
        }
 
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none; /* Removes the default underline */
            color: #757575; /* Soft gray for a calming look */
            font-size: 15px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 20px;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            background-color: #f5f5f5;
            color: #2c2c2c;
        }

        .back-link svg {
            transition: transform 0.2s ease;
        }

        .back-link:hover svg {
            transform: translateX(-4px); /* Gentle visual cue for going back */
        }
    </style>
</head>
<body>

<div class="chat-header">
    <a href="{{url('/')}}" class="back-link" id="backBtn">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        <span>Back</span>
    </a>
</div>
 

    <button class="new-chat-btn hidden" id="newChatBtn" onclick="startNewChat()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        New Chat
    </button>

    <!-- Chat Container -->
    <div class="chat-container" id="chatContainer">
        
        <div class="empty-state" id="emptyState">
            <div class=""><img src='<?= $bot->image?>'></img></div>
            <h1 class="empty-title">How can I help you today?</h1>
            <p class="empty-subtitle"><?=$bot->name?>. I'm here to support your creative journey.</p>
            @php $prompts = explode(',,',$bot->decisions);   @endphp
            <div class="suggestions">
                @foreach($prompts  as $prompt )
                <div class="suggestion-chip" onclick="useSuggestion('{{$prompt}}')">
                      {{$prompt}}
                </div>
                @endforeach

            </div>
        </div>

        <div class="messages-wrapper" id="messagesWrapper">
        </div>

    </div>

    <!-- Input Area -->
    <div class="input-area">
        <div class="input-wrapper">
            <div class="input-box">
                <textarea 
                    id="messageInput" 
                    placeholder="Type a message..." 
                    rows="1"
                    onkeydown="handleKeyDown(event)"
                    oninput="autoResize(this)"
                ></textarea>
                <button class="send-button" id="sendButton" onclick="sendMessage()" disabled>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
                <button class="stop-button hidden" id="stopButton" onclick="stopStreaming()">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <rect x="6" y="6" width="12" height="12" rx="2"></rect>
                    </svg>
                </button>
            </div>
            <p class="footer-text"><?=$bot->name ?> — Write Mindfully. Heal Deeply.</p>
        </div>
    </div><script src="<?= asset('public/chatbot/assets/script.js') ?>"></script>

</body>
</html>