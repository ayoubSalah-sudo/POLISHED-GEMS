/**
 * Polished Gems Chatbot
 * Intelligent FAQ and Navigation Assistant
 */

class PolishedGemsBot {
    constructor() {
        this.isOpen = false;
        this.messages = [];
        this.knowledgeBase = this.initKnowledgeBase();
        this.init();
    }

    init() {
        this.createChatbotUI();
        this.attachEventListeners();
        this.greetUser();
    }

    initKnowledgeBase() {
        return {
            greetings: [
                "Hello! I'm the Polished Gems assistant. How can I help you today?",
                "Hi there! Welcome to Polished Gems. What can I do for you?",
                "Hey! I'm here to help. What do you need assistance with?"
            ],

            faqs: {
                'comment créer réclamation': {
                    answer: "To create a reclamation:\n1. Click 'NEW RECLAMATION' button\n2. Select your section\n3. Choose priority level\n4. Fill in title and description\n5. Optionally attach a file\n6. Click Submit!\n\nWould you like me to take you there?",
                    actions: ['create']
                },
                'comment voir mes réclamations': {
                    answer: "You can view all your reclamations by clicking on 'MY RECLAMATIONS' in the navigation menu. There you'll see the status, priority, and details of each one.",
                    actions: ['view']
                },
                'statut réclamation': {
                    answer: "Reclamation statuses:\n🔴 PENDING - Awaiting review\n🟡 IN PROGRESS - Being handled\n🟢 RESOLVED - Completed\n\nYou'll receive email notifications when the status changes!",
                    actions: []
                },
                'modifier réclamation': {
                    answer: "To edit a reclamation:\n1. Go to 'MY RECLAMATIONS'\n2. Find your reclamation\n3. Click the 'Edit' button\n4. Make your changes\n5. Save\n\nNote: You can only edit reclamations that are still PENDING.",
                    actions: []
                },
                'priorité urgente': {
                    answer: "Priority levels:\n🟢 LOW - Can wait\n🟡 MEDIUM - Normal attention\n🟠 HIGH - Important\n🔴 URGENT - Critical issue\n\nUrgent reclamations are handled first!",
                    actions: []
                },
                'fichier joindre': {
                    answer: "You can attach files (JPG, PNG, PDF, DOCX) up to 5MB. Simply drag and drop or click to browse when creating a reclamation.",
                    actions: []
                },
                'temps réponse': {
                    answer: "Response times:\n- URGENT: Within 24 hours\n- HIGH: 2-3 days\n- MEDIUM: 3-5 days\n- LOW: 5-7 days\n\nYou'll be notified by email when there's an update!",
                    actions: []
                },
                'contact admin': {
                    answer: "If you need immediate assistance, you can:\n1. Mark your reclamation as URGENT\n2. Check the FAQ section\n3. Contact us at: polishedgems@university.edu",
                    actions: []
                }
            },

            quickReplies: [
                "How to create a reclamation?",
                "Check my reclamations",
                "What are the priority levels?",
                "Response time?",
                "Contact support"
            ]
        };
    }

    createChatbotUI() {
        const container = document.createElement('div');
        container.className = 'chatbot-container';
        container.innerHTML = `
      <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
          <h3>💎 Polished Gems Assistant</h3>
          <button class="chatbot-close" id="chatbotClose">×</button>
        </div>
        
        <div class="chatbot-messages" id="chatbotMessages">
          <!-- Messages will appear here -->
        </div>
        
        <div class="chatbot-typing" id="chatbotTyping">
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        </div>
        
        <div class="chatbot-quick-replies" id="chatbotQuickReplies">
          <!-- Quick replies will appear here -->
        </div>
        
        <div class="chatbot-input-area">
          <input 
            type="text" 
            class="chatbot-input" 
            id="chatbotInput" 
            placeholder="Type your message..."
            autocomplete="off"
          />
          <button class="chatbot-send" id="chatbotSend">
            <i class="lni lni-telegram-original"></i>
          </button>
        </div>
      </div>
      
      <button class="chatbot-button" id="chatbotToggle"></button>
    `;

        document.body.appendChild(container);
    }

    attachEventListeners() {
        const toggle = document.getElementById('chatbotToggle');
        const close = document.getElementById('chatbotClose');
        const send = document.getElementById('chatbotSend');
        const input = document.getElementById('chatbotInput');

        toggle.addEventListener('click', () => this.toggleChat());
        close.addEventListener('click', () => this.toggleChat());
        send.addEventListener('click', () => this.sendMessage());
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.sendMessage();
        });
    }

    toggleChat() {
        this.isOpen = !this.isOpen;
        const window = document.getElementById('chatbotWindow');
        const toggle = document.getElementById('chatbotToggle');

        if (this.isOpen) {
            window.classList.add('active');
            toggle.innerHTML = '<i class="lni lni-close"></i>';
            document.getElementById('chatbotInput').focus();
        } else {
            window.classList.remove('active');
            toggle.innerHTML = '<i class="lni lni-comment"></i>';
        }
    }

    greetUser() {
        setTimeout(() => {
            const greeting = this.knowledgeBase.greetings[
                Math.floor(Math.random() * this.knowledgeBase.greetings.length)
            ];
            this.addMessage(greeting, 'bot');
            this.showQuickReplies();
        }, 500);
    }

    sendMessage() {
        const input = document.getElementById('chatbotInput');
        const message = input.value.trim();

        if (!message) return;

        this.addMessage(message, 'user');
        input.value = '';

        this.hideQuickReplies();
        this.showTyping();

        setTimeout(() => {
            this.hideTyping();
            this.processMessage(message);
        }, 1000);
    }

    processMessage(message) {
        const lowerMessage = message.toLowerCase();
        let response = null;

        // Check for greetings
        if (lowerMessage.match(/^(hi|hello|hey|bonjour|salut)/)) {
            response = "Hello! How can I assist you with your reclamations today?";
        }
        // Check FAQ
        else {
            for (const [key, value] of Object.entries(this.knowledgeBase.faqs)) {
                if (lowerMessage.includes(key)) {
                    response = value.answer;
                    break;
                }
            }
        }

        // Default response
        if (!response) {
            response = "I'm not sure I understand. Here are some things I can help with:\n\n" +
                "• Creating a reclamation\n" +
                "• Viewing your reclamations\n" +
                "• Understanding priority levels\n" +
                "• Response times\n" +
                "• Attaching files\n\n" +
                "Try asking about one of these topics!";
        }

        this.addMessage(response, 'bot');
        this.showQuickReplies();
    }

    addMessage(text, sender) {
        const messagesContainer = document.getElementById('chatbotMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message ${sender}`;

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        bubble.textContent = text;

        messageDiv.appendChild(bubble);
        messagesContainer.appendChild(messageDiv);

        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        this.messages.push({ text, sender, timestamp: new Date() });
    }

    showTyping() {
        document.getElementById('chatbotTyping').classList.add('active');
        const messagesContainer = document.getElementById('chatbotMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    hideTyping() {
        document.getElementById('chatbotTyping').classList.remove('active');
    }

    showQuickReplies() {
        const container = document.getElementById('chatbotQuickReplies');
        container.innerHTML = '';

        this.knowledgeBase.quickReplies.forEach(reply => {
            const btn = document.createElement('button');
            btn.className = 'quick-reply-btn';
            btn.textContent = reply;
            btn.addEventListener('click', () => {
                document.getElementById('chatbotInput').value = reply;
                this.sendMessage();
            });
            container.appendChild(btn);
        });

        container.classList.add('active');
    }

    hideQuickReplies() {
        document.getElementById('chatbotQuickReplies').classList.remove('active');
    }
}

// Initialize chatbot when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.polishedBot = new PolishedGemsBot();
});
