// Chat page functionality

let currentUserId = null;
let pollInterval = null;

document.addEventListener('DOMContentLoaded', function() {
    loadCurrentUser();
    loadMessages();
    setupChatForm();
    
    // Poll for new messages every 2 seconds
    pollInterval = setInterval(loadMessages, 2000);
});

function loadCurrentUser() {
    fetch('profile.php?action=get_profile')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                currentUserId = data.data.id;
            }
        })
        .catch(error => {
            console.error('Error loading current user:', error);
        });
}

function setupChatForm() {
    const form = document.getElementById('chatForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
    }
}

function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    const formData = new FormData();
    formData.append('action', 'send_message');
    formData.append('message', message);
    
    fetch('chat.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            input.focus();
            loadMessages();
        } else {
            showMessage('chatMessage', data.message || 'Failed to send message', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('chatMessage', 'Error sending message', 'error');
    });
}

function loadMessages() {
    fetch('chat.php?action=get_messages&limit=100')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                displayMessages(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading messages:', error);
        });
}

function displayMessages(messages) {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;
    
    const scrollPosition = chatMessages.scrollTop;
    const isScrolledToBottom = scrollPosition + chatMessages.clientHeight >= chatMessages.scrollHeight - 50;
    
    const currentContent = chatMessages.innerHTML;
    let newContent = '';
    
    if (messages.length === 0) {
        newContent = '<div class="chat-loading">No messages yet. Start a conversation!</div>';
    } else {
        messages.forEach(msg => {
            const isOwnMessage = msg.user_id == currentUserId;
            const messageClass = isOwnMessage ? 'chat-message own' : 'chat-message';
            const timeFormatted = formatDate(msg.created_at);
            
            newContent += `
                <div class="${messageClass}">
                    <span class="chat-author">${msg.display_name || msg.username}</span>
                    <span class="chat-time">${timeFormatted}</span>
                    <div class="chat-text">${escapeHtml(msg.message)}</div>
                </div>
            `;
        });
    }
    
    chatMessages.innerHTML = newContent;
    
    // Auto-scroll to bottom if user was at bottom
    if (isScrolledToBottom || currentContent.includes('chat-loading')) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Cleanup
window.addEventListener('beforeunload', function() {
    if (pollInterval) {
        clearInterval(pollInterval);
    }
});
