<style>
    /* Chatbot Styles */
    .chatbot-overlay {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 1060;
        width: 360px;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        opacity: 0;
        transform: translateY(20px) scale(0.95);
        pointer-events: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 500px;
        max-height: calc(100vh - 100px);
    }

    .chatbot-visible {
        opacity: 1 !important;
        transform: translateY(0) scale(1) !important;
        pointer-events: auto !important;
    }

    .chatbot-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
    }

    .chatbot-title-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chatbot-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        border: 1px solid #e2e8f0;
    }

    .chatbot-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 15px;
        line-height: 1.2;
    }

    .chatbot-status {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .chatbot-close-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-close-btn:hover {
        color: #0f172a;
    }

    .chatbot-body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #fafaf9;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* Scrollbar for chat body */
    .chatbot-body::-webkit-scrollbar {
        width: 6px;
    }

    .chatbot-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .chatbot-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .chat-msg {
        display: flex;
        gap: 12px;
        max-width: 85%;
        animation: chatSlideIn 0.3s ease forwards;
        opacity: 0;
        transform: translateY(10px);
    }

    @keyframes chatSlideIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-msg.bot {
        align-self: flex-start;
    }

    .chat-msg.user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .chat-msg-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }

    .chat-msg-bubble {
        padding: 12px 16px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.5;
        position: relative;
    }

    .bot .chat-msg-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-top-left-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .user .chat-msg-bubble {
        background: #0f172a;
        color: #ffffff;
        border-top-right-radius: 4px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
    }

    .chat-time {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 6px;
        display: block;
    }

    .user .chat-time {
        color: #cbd5e1;
        text-align: right;
    }

    .chatbot-footer {
        padding: 16px 20px;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
    }

    .chatbot-input-wrapper {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border-radius: 100px;
        padding: 6px 6px 6px 16px;
        border: 1px solid #e2e8f0;
        transition: border-color 0.2s;
    }

    .chatbot-input-wrapper:focus-within {
        border-color: #cbd5e1;
    }

    .chatbot-input {
        border: none;
        background: transparent;
        flex: 1;
        outline: none;
        font-size: 14px;
        color: #0f172a;
    }

    .chatbot-input::placeholder {
        color: #94a3b8;
    }

    .chatbot-send-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #0f172a;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.2s, background 0.2s;
        flex-shrink: 0;
    }

    .chatbot-send-btn:hover {
        background: #1e293b;
        transform: scale(1.05);
    }

    /* Typing Indicator Indicator */
    .typing-indicator {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        background: #cbd5e1;
        border-radius: 50%;
        animation: typingDot 1.4s infinite ease-in-out both;
    }

    .typing-dot:nth-child(1) {
        animation-delay: -0.32s;
    }

    .typing-dot:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes typingDot {

        0%,
        80%,
        100% {
            transform: scale(0);
        }

        40% {
            transform: scale(1);
        }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .chatbot-overlay {
            width: 100%;
            height: 100%;
            max-height: 100vh;
            bottom: 0;
            right: 0;
            border-radius: 0;
            border: none;
        }

        /* Account for mobile bottom nav bar */
        .chatbot-overlay.has-bottom-nav {
            height: calc(100% - 90px); /* 90px accounts for the actual bottom padding in layout */
            bottom: 60px; /* Base height of the bottom nav */
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .chatbot-header {
            padding: 16px;
        }

        .chatbot-body {
            padding: 16px;
        }

        .chatbot-footer {
            padding: 12px 16px;
        }
    }
</style>

<!-- Chatbot UI Container -->
<div id="chatbot-ui" class="chatbot-overlay">
    <!-- Header -->
    <div class="chatbot-header">
        <div class="chatbot-title-wrapper">
            <div class="chatbot-avatar">🤖</div>
            <div>
                <div class="chatbot-title">Asisten Belajar</div>
                <div class="chatbot-status">Siap membantu</div>
            </div>
        </div>
        <button class="chatbot-close-btn" id="chatbotCloseBtn" title="Tutup Chat">
            <i class="fas fa-times fs-5"></i>
        </button>
    </div>

    <!-- Body / Messages -->
    <div class="chatbot-body" id="chatbotBody">
        <!-- Initial Message -->
        <div class="chat-msg bot" style="animation-delay: 0.1s;">
            <div class="chat-msg-avatar">🤖</div>
            <div>
                <div class="chat-msg-bubble">
                    Halo {{ auth()->check() ? explode(' ', auth()->user()->name)[0] : 'Siswa' }}! Saya asisten
                    pembelajaranmu. Adakah materi yang ingin ditanyakan hari ini?
                </div>
                <span class="chat-time" id="chatInitTime"></span>
            </div>
        </div>
    </div>

    <!-- Footer / Input -->
    <div class="chatbot-footer">
        <form class="chatbot-input-wrapper" id="chatbotForm" onsubmit="event.preventDefault();">
            <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Tanyakan seputar materi..."
                autocomplete="off">
            <button type="submit" class="chatbot-send-btn" title="Kirim">
                <i class="fas fa-paper-plane" style="font-size: 14px; margin-right: 2px;"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('chatbotToggleBtn');
        const closeBtn = document.getElementById('chatbotCloseBtn');
        const chatbotUI = document.getElementById('chatbot-ui');
        const chatInitTime = document.getElementById('chatInitTime');
        const chatbotForm = document.getElementById('chatbotForm');
        const chatbotInput = document.getElementById('chatbotInput');
        const chatbotBody = document.getElementById('chatbotBody');

        // Set initial time
        const now = new Date();
        if (chatInitTime) {
            chatInitTime.innerText = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        // Toggle visibility
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const isMobile = window.innerWidth <= 768;
                if (isMobile) {
                    chatbotUI.classList.add('has-bottom-nav');
                } else {
                    chatbotUI.classList.remove('has-bottom-nav');
                }

                // Add active state to button if needed
                toggleBtn.classList.toggle('text-primary');

                chatbotUI.classList.toggle('chatbot-visible');

                // Focus input if opened
                if (chatbotUI.classList.contains('chatbot-visible')) {
                    setTimeout(() => chatbotInput.focus(), 300);
                }
            });
        }

        // Close button
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                chatbotUI.classList.remove('chatbot-visible');
                if (toggleBtn) toggleBtn.classList.remove('text-primary');
            });
        }

        // Send Message logic (Simulated)
        if (chatbotForm) {
            chatbotForm.addEventListener('submit', function () {
                const message = chatbotInput.value.trim();
                if (!message) return;

                const timeStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                // Add User Message
                const userMsgHTML = `
                    <div class="chat-msg user">
                        <div>
                            <div class="chat-msg-bubble">${escapeHTML(message)}</div>
                            <span class="chat-time">${timeStr}</span>
                        </div>
                    </div>
                `;
                chatbotBody.insertAdjacentHTML('beforeend', userMsgHTML);
                chatbotInput.value = '';
                scrollToBottom();

                // Show Typing Indicator
                const typingHTML = `
                    <div class="chat-msg bot" id="typingIndicator">
                        <div class="chat-msg-avatar">🤖</div>
                        <div>
                            <div class="chat-msg-bubble typing-indicator">
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                            </div>
                        </div>
                    </div>
                `;
                chatbotBody.insertAdjacentHTML('beforeend', typingHTML);
                scrollToBottom();

                // Simulate Bot Response after 1.5s
                setTimeout(() => {
                    const typingEl = document.getElementById('typingIndicator');
                    if (typingEl) typingEl.remove();

                    const botMsgHTML = `
                        <div class="chat-msg bot">
                            <div class="chat-msg-avatar">🤖</div>
                            <div>
                                <div class="chat-msg-bubble">Terima kasih atas pertanyaanmu. Karena saya masih dalam tahap konsep UI, jawaban otomatis AI belum dapat dibuat secara penuh. Namun, saya siap membantu kapanpun!</div>
                                <span class="chat-time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                            </div>
                        </div>
                    `;
                    chatbotBody.insertAdjacentHTML('beforeend', botMsgHTML);
                    scrollToBottom();
                }, 1500);
            });
        }

        function scrollToBottom() {
            chatbotBody.scrollTo({
                top: chatbotBody.scrollHeight,
                behavior: 'smooth'
            });
        }

        function escapeHTML(str) {
            return str.replace(/[&<>'"]/g,
                tag => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    "'": '&#39;',
                    '"': '&quot;'
                }[tag] || tag)
            );
        }
    });
</script>