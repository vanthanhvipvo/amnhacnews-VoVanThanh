@php
    $user = Auth::user();
@endphp

@if ($user && $user->role === 'user')
    <!-- Chat Messenger Button -->
    <div id="chatMessenger" class="chat-messenger-btn" onclick="toggleChat()">
        <i class="fa-solid fa-comments"></i> Chat
        <span id="chatNotification" class="chat-notification hidden"></span>
    </div>

    <!-- Chat Popup -->
    <div id="chatPopup" class="chat-popup hidden">
        <div class="chat-header">
            <span>Hỗ trợ Chat - {{ $user->name }}</span>
            <button onclick="toggleChat()" class="close-btn">&times;</button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <p><em>Chào bạn {{ $user->name }}! Bạn cần hỗ trợ gì?</em></p>
        </div>
        <div class="chat-input-area">
            <input type="text" id="chatInput" placeholder="Nhập tin nhắn..."
                onkeydown="if(event.key==='Enter'){sendMessage();}">
            <button onclick="sendMessage()">Gửi</button>
        </div>
    </div>

    <style>
        /* CSS giữ nguyên như bạn đã viết */
        .chat-messenger-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            padding: 12px 18px;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 10000;
            user-select: none;
        }

        .chat-messenger-btn i {
            font-size: 20px;
        }

        .chat-popup {
            position: fixed;
            bottom: 70px;
            right: 20px;
            width: 320px;
            max-height: 400px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            font-family: Arial, sans-serif;
            z-index: 10000;
        }

        .hidden {
            display: none !important;
        }

        .chat-header {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 18px;
        }

        .close-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            line-height: 1;
        }

        .chat-messages {
            flex: 1;
            padding: 10px 15px;
            overflow-y: auto;
            font-size: 14px;
            color: #333;
            background: #f9f9f9;
            min-height: 150px;
        }

        .chat-messages p {
            margin: 6px 0;
            padding: 8px 12px;
            border-radius: 12px;
            max-width: 80%;
            word-wrap: break-word;
        }

        .chat-messages p.user-message {
            background: #d0e8ff;
            margin-left: auto;
            text-align: right;
        }

        .chat-messages p.admin-message {
            background: #e1e1e1;
            margin-right: auto;
            text-align: left;
            font-style: italic;
            color: #555;
        }

        .chat-input-area {
            display: flex;
            border-top: 1px solid #ccc;
            padding: 10px 15px;
            gap: 8px;
        }

        .chat-input-area input {
            flex: 1;
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 20px;
            border: 1px solid #ccc;
            outline: none;
        }

        .chat-input-area button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }
    </style>

    <script>
        const chatPopup = document.getElementById('chatPopup');
        const chatMessengerBtn = document.getElementById('chatMessenger');
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        const chatNotification = document.getElementById('chatNotification');

        window.toggleChat = function() {
            chatPopup.classList.toggle('hidden');
            if (!chatPopup.classList.contains('hidden')) {
                chatNotification.classList.add('hidden');
            }
        };

        async function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            // Hiển thị tin nhắn user
            const userMsg = document.createElement('p');
            userMsg.classList.add('user-message');
            userMsg.textContent = message;
            chatMessages.appendChild(userMsg);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            chatInput.value = '';

            // Tạo phản hồi tự động của bot
            setTimeout(() => {
                const botReply = document.createElement('p');
                botReply.classList.add('admin-message');

                // Logic phản hồi đơn giản
                let reply = 'Cảm ơn bạn đã gửi tin nhắn! Chúng tôi sẽ phản hồi sớm.';
                const msg = message.toLowerCase();

                if (msg.includes('giúp')) {
                    reply = 'Bạn cần giúp đỡ điều gì? Mình có thể hỗ trợ về tài khoản, bài viết, hoặc sự kiện.';
                } else if (msg.includes('xin chào') || msg.includes('chào')) {
                    reply = 'Xin chào bạn! Mình có thể giúp gì cho bạn hôm nay?';
                } else if (msg.includes('liên hệ')) {
                    reply =
                        'Bạn có thể liên hệ admin qua email: admin@amnhacnews.vn | Hoặc trực tiếp qua vanthanhvipvo@gmail.com | SĐT: 0367964072';
                } else if (msg.includes('thông báo')) {
                    reply = 'Do nhà phát triển quá mệt nên chức năng này chưa được triển khai.';
                } else if (msg.includes('alo')) {
                    reply = 'Lô gì mà lô, thằng code đang mệt 🧠💻';
                } else if (msg.includes('admin đâu')) {
                    reply = 'Admin đang uống cà phê, bạn vui lòng để lại lời nhắn nha!';
                } else if (msg.includes('đang làm gì')) {
                    reply = 'Đang ngồi debug đống code rối như tơ vò nè 😓';
                } else if (msg.includes('bug')) {
                    reply = 'Bạn thấy bug ở đâu không? Để mình ghi vào “sổ thù hận” 😤';
                } else if (msg.includes('cảm ơn')) {
                    reply = 'Không có chi! Chúc bạn một ngày tuyệt vời 🎶✨';
                } else if (msg.includes('buồn')) {
                    reply = 'Buồn thì nghe nhạc lên nha 🎧 Gửi bạn một bài nhạc chill 🎵';
                } else if (msg.includes('hỏi gì')) {
                    reply =
                        'Bạn có thể hỏi về tài khoản, bài viết, sự kiện âm nhạc, hoặc chỉ đơn giản là tám cho vui!';
                }


                botReply.textContent = reply;
                chatMessages.appendChild(botReply);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 500); // Trễ 0.5s cho giống người thật
        }
    </script>
@endif
