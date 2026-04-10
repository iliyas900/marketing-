<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | MarketExpand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000000; color: #eef2ff; font-size: 20px; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0f1a; }
        ::-webkit-scrollbar-thumb { background: #2c7a4d; border-radius: 10px; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 32px; }
        
        /* Navbar */
        .navbar { background: rgba(30, 99, 217, 0.95); border-bottom: 1px solid #1e3a2f; padding: 18px 0; position: sticky; top: 0; z-index: 100; backdrop-filter: blur(10px); }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo-area { display: flex; align-items: center; gap: 12px; }
        .logo-icon { background: #1f8a5c; width: 42px; height: 42px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .logo-text { font-size: 26px; font-weight: 700; background: linear-gradient(130deg, #b2f0c5, #3bc98a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .nav-links { display: flex; gap: 32px; align-items: center; flex-wrap: wrap; }
        .nav-links a { color: #cfecdd; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: #44e69c; }
        .nav-signin { background: #0f6e3f; padding: 8px 18px; border-radius: 40px; }
        
        /* Messages Layout */
        .messages-layout { display: flex; gap: 32px; margin: 40px 0 60px; min-height: 70vh; }
        .conversations-sidebar { width: 380px; background: #0a1812; border-radius: 32px; border: 1px solid #1c4e3a; overflow: hidden; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid #1c4e3a; }
        .sidebar-header h2 { font-size: 24px; margin-bottom: 16px; }
        .search-box { display: flex; align-items: center; background: #0c2119; border-radius: 40px; padding: 12px 18px; border: 1px solid #2b7754; }
        .search-box i { color: #3bc98a; margin-right: 12px; }
        .search-box input { background: none; border: none; color: white; font-size: 18px; width: 100%; outline: none; font-family: 'Inter', sans-serif; }
        .conversation-list { max-height: 600px; overflow-y: auto; }
        .conversation-item { display: flex; align-items: center; gap: 16px; padding: 20px 24px; cursor: pointer; transition: all 0.2s; border-bottom: 1px solid #1c4e3a; }
        .conversation-item:hover { background: #0c2119; }
        .conversation-item.active { background: #0d2b1f; border-left: 4px solid #3bc98a; }
        .conversation-avatar { width: 56px; height: 56px; background: #0d2b1f; border-radius: 28px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #3bc98a; }
        .conversation-info { flex: 1; }
        .conversation-name { font-weight: 600; font-size: 18px; margin-bottom: 4px; }
        .conversation-preview { font-size: 15px; color: #97b7a8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .conversation-time { font-size: 13px; color: #6b8f7e; }
        .unread-badge { background: #3bc98a; color: #000; border-radius: 20px; padding: 2px 8px; font-size: 12px; font-weight: 600; margin-left: 8px; }
        
        /* Chat Area */
        .chat-area { flex: 1; background: #0a1812; border-radius: 32px; border: 1px solid #1c4e3a; display: flex; flex-direction: column; }
        .chat-header { padding: 24px; border-bottom: 1px solid #1c4e3a; display: flex; justify-content: space-between; align-items: center; }
        .chat-contact { display: flex; align-items: center; gap: 16px; }
        .chat-contact-avatar { width: 52px; height: 52px; background: #0d2b1f; border-radius: 26px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: #3bc98a; }
        .chat-contact-info h3 { font-size: 22px; margin-bottom: 4px; }
        .chat-contact-info p { font-size: 14px; color: #3bc98a; }
        .chat-actions { display: flex; gap: 16px; }
        .chat-actions button { background: none; border: none; color: #97b7a8; font-size: 20px; cursor: pointer; padding: 8px; }
        .chat-actions button:hover { color: #3bc98a; }
        .chat-messages { flex: 1; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; gap: 20px; max-height: 500px; }
        .message { display: flex; gap: 12px; max-width: 70%; }
        .message.received { align-self: flex-start; }
        .message.sent { align-self: flex-end; flex-direction: row-reverse; }
        .message-avatar { width: 36px; height: 36px; background: #0d2b1f; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #3bc98a; }
        .message-bubble { background: #0c2119; padding: 12px 18px; border-radius: 20px; border: 1px solid #2b7754; }
        .message.sent .message-bubble { background: #1a5a3e; border-color: #3bc98a; }
        .message-text { font-size: 18px; margin-bottom: 6px; }
        .message-time { font-size: 12px; color: #97b7a8; }
        .chat-input { padding: 20px 24px; border-top: 1px solid #1c4e3a; display: flex; gap: 16px; align-items: center; }
        .chat-input input { flex: 1; background: #0c2119; border: 1px solid #2b7754; border-radius: 40px; padding: 14px 20px; color: white; font-size: 18px; font-family: 'Inter', sans-serif; outline: none; }
        .chat-input input:focus { border-color: #3bc98a; }
        .chat-input button { background: #0f6e3f; border: none; width: 50px; height: 50px; border-radius: 25px; color: white; font-size: 20px; cursor: pointer; }
        .chat-input button:hover { background: #1e8b57; }
        
        footer { background: #020805; padding: 40px 0 32px; border-top: 1px solid #194b36; margin-top: 40px; }
        .footer-copyright { text-align: center; font-size: 16px; color: #588d74; }
        @media (max-width: 900px) { .messages-layout { flex-direction: column; } .conversations-sidebar { width: 100%; } .message { max-width: 90%; } .container { padding: 0 20px; } .nav-links { gap: 16px; margin-top: 12px; } .nav-flex { flex-direction: column; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <div class="logo-area"><div class="logo-icon"><i class="fas fa-chart-line"></i></div><span class="logo-text">MarketExpand</span></div>
            <div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="partnerships.php">Partnerships</a><a href="analytics.php">Analytics</a><a href="integrations.php">Integrations</a><a href="messages.php" class="active">Messages</a><a href="settings.php">Settings</a><a href="login.php" class="nav-signin">Logout</a></div>
        </div>
    </nav>
    <div class="container">
        <div class="messages-layout">
            <div class="conversations-sidebar">
                <div class="sidebar-header"><h2><i class="fas fa-comments"></i> Conversations</h2><div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search messages..." id="searchInput"></div></div>
                <div class="conversation-list" id="conversationList">
                    <div class="conversation-item active" data-chat="partner1"><div class="conversation-avatar"><i class="fas fa-handshake"></i></div><div class="conversation-info"><div class="conversation-name">GlobalAlliance <span class="unread-badge">3</span></div><div class="conversation-preview">Q2 expansion strategy meeting...</div></div><div class="conversation-time">10:30 AM</div></div>
                    <div class="conversation-item" data-chat="partner2"><div class="conversation-avatar"><i class="fas fa-chart-pie"></i></div><div class="conversation-info"><div class="conversation-name">MarketFlow</div><div class="conversation-preview">Analytics dashboard integration is ready</div></div><div class="conversation-time">Yesterday</div></div>
                    <div class="conversation-item" data-chat="partner3"><div class="conversation-avatar"><i class="fas fa-code-branch"></i></div><div class="conversation-info"><div class="conversation-name">ScalePartner <span class="unread-badge">1</span></div><div class="conversation-preview">New reseller agreement draft attached</div></div><div class="conversation-time">Yesterday</div></div>
                    <div class="conversation-item" data-chat="partner4"><div class="conversation-avatar"><i class="fas fa-robot"></i></div><div class="conversation-info"><div class="conversation-name">AInexus</div><div class="conversation-preview">API documentation updated</div></div><div class="conversation-time">Monday</div></div>
                    <div class="conversation-item" data-chat="partner5"><div class="conversation-avatar"><i class="fas fa-chart-line"></i></div><div class="conversation-info"><div class="conversation-name">InsightEdge</div><div class="conversation-preview">Thanks for the partnership call</div></div><div class="conversation-time">Monday</div></div>
                </div>
            </div>
            <div class="chat-area">
                <div class="chat-header"><div class="chat-contact"><div class="chat-contact-avatar"><i class="fas fa-handshake"></i></div><div class="chat-contact-info"><h3 id="chatContactName">GlobalAlliance</h3><p><i class="fas fa-circle" style="font-size: 10px; color: #3bc98a;"></i> Active now</p></div></div><div class="chat-actions"><button><i class="fas fa-phone"></i></button><button><i class="fas fa-video"></i></button><button><i class="fas fa-ellipsis-v"></i></button></div></div>
                <div class="chat-messages" id="chatMessages"></div>
                <div class="chat-input"><input type="text" placeholder="Type your message..." id="messageInput"><button id="sendBtn"><i class="fas fa-paper-plane"></i></button></div>
            </div>
        </div>
    </div>
    <footer><div class="container"><div class="footer-copyright"><i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence.</div></div></footer>
    <script>
        const conversations = {
            partner1: { name: 'GlobalAlliance', avatar: 'handshake', messages: [{ text: 'Hello! We\'re excited about the Q2 expansion plan.', time: '10:30 AM', type: 'received' },{ text: 'Great to hear! Let\'s schedule a strategy call this week.', time: '10:32 AM', type: 'sent' },{ text: 'Absolutely. Our team has prepared market entry insights for EMEA region.', time: '10:35 AM', type: 'received' },{ text: 'Also, we\'ve identified 3 new potential channel partners in Germany.', time: '10:36 AM', type: 'received' }] },
            partner2: { name: 'MarketFlow', avatar: 'chart-pie', messages: [{ text: 'Hi team! The analytics dashboard integration is ready for testing.', time: '2:15 PM', type: 'received' },{ text: 'Perfect! We\'ll review it today.', time: '2:20 PM', type: 'sent' }] },
            partner3: { name: 'ScalePartner', avatar: 'code-branch', messages: [{ text: 'I\'ve attached the new reseller agreement draft.', time: '11:00 AM', type: 'received' },{ text: 'Thanks! Will review and get back to you.', time: '11:15 AM', type: 'sent' }] },
            partner4: { name: 'AInexus', avatar: 'robot', messages: [{ text: 'API documentation has been updated with new endpoints.', time: '9:00 AM', type: 'received' },{ text: 'Great! We\'ll integrate them next week.', time: '9:30 AM', type: 'sent' }] },
            partner5: { name: 'InsightEdge', avatar: 'chart-line', messages: [{ text: 'Thanks for the productive partnership call yesterday.', time: 'Yesterday', type: 'received' },{ text: 'Likewise! Looking forward to working together.', time: 'Yesterday', type: 'sent' }] }
        };
        let currentChat = 'partner1';
        function renderMessages(chatId) {
            const chat = conversations[chatId]; if (!chat) return;
            const container = document.getElementById('chatMessages');
            container.innerHTML = '';
            chat.messages.forEach(msg => { const div = document.createElement('div'); div.className = `message ${msg.type}`; div.innerHTML = `<div class="message-avatar"><i class="fas fa-${msg.type === 'sent' ? 'user' : chat.avatar}"></i></div><div class="message-bubble"><div class="message-text">${msg.text}</div><div class="message-time">${msg.time}</div></div>`; container.appendChild(div); });
            container.scrollTop = container.scrollHeight;
            document.getElementById('chatContactName').textContent = chat.name;
        }
        function sendMessage() {
            const input = document.getElementById('messageInput'); const text = input.value.trim(); if (!text) return;
            const now = new Date(); const time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            conversations[currentChat].messages.push({ text, time, type: 'sent' });
            renderMessages(currentChat); input.value = '';
        }
        document.querySelectorAll('.conversation-item').forEach(item => { item.addEventListener('click', function() { document.querySelectorAll('.conversation-item').forEach(ci => ci.classList.remove('active')); this.classList.add('active'); currentChat = this.getAttribute('data-chat'); renderMessages(currentChat); const badge = this.querySelector('.unread-badge'); if (badge) badge.remove(); }); });
        document.getElementById('sendBtn').addEventListener('click', sendMessage);
        document.getElementById('messageInput').addEventListener('keypress', (e) => { if (e.key === 'Enter') sendMessage(); });
        document.getElementById('searchInput').addEventListener('input', function(e) { const term = e.target.value.toLowerCase(); document.querySelectorAll('.conversation-item').forEach(item => { const name = item.querySelector('.conversation-name').textContent.toLowerCase(); item.style.display = name.includes(term) ? 'flex' : 'none'; }); });
        renderMessages('partner1');
    </script>
</body>
</html>