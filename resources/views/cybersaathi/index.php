<?php
$pageTitle = "CyberSaathi AI Assistant | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-robot text-accent me-2"></i> CyberSaathi (साइबर साथी)</h3>
                <span class="text-muted small">Intelligent conversational cybersecurity companion supporting English, Hindi (हिन्दी) & Hinglish.</span>
            </div>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <label class="small fw-semibold text-muted">Language:</label>
                <select id="chat-language-select" class="form-select form-select-sm" style="width: 140px;">
                    <option value="en" selected>English</option>
                    <option value="hi">हिन्दी (Hindi)</option>
                    <option value="hinglish">Hinglish</option>
                </select>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Chat Interface -->
            <div class="col-lg-8">
                <div class="chat-window">
                    <!-- Chat Header -->
                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light-subtle">
                        <div class="d-flex align-items-center gap-2">
                            <div class="brand-icon" style="width: 32px; height: 32px; font-size: 1rem;">
                                <i class="bi bi-robot"></i>
                            </div>
                            <div>
                                <strong class="small d-block">CyberSaathi Active</strong>
                                <span class="text-muted" style="font-size: 0.68rem;"><i class="bi bi-circle-fill text-success me-1" style="font-size: 0.5rem;"></i> Safe Defensive Guardrails Online</span>
                            </div>
                        </div>
                        <span class="badge bg-secondary-subtle text-muted" style="font-size: 0.7rem;">Zero Secret Storage</span>
                    </div>

                    <!-- Chat Message Stream -->
                    <div class="chat-messages" id="chat-messages-container">
                        <div class="chat-bubble chat-bubble-assistant">
                            Hello! I am <strong>CyberSaathi</strong>, your cybersecurity assistant for Cyber Garud Samhita.<br><br>
                            You can ask me how to identify fake messages, what to do if money was debited fraudulently, how to secure hacked accounts, or learn cybersecurity principles.<br><br>
                            💡 <em>Privacy Reminder: Never share passwords, OTPs, or UPI PINs.</em>
                        </div>
                    </div>

                    <!-- Quick Prompt Chips -->
                    <div class="px-3 py-2 border-top bg-light-subtle d-flex gap-2 overflow-x-auto" style="white-space: nowrap;">
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2 chip-btn" data-prompt="Money was fraudulently debited from my UPI account. What should I do right now?">
                            🚨 UPI Fraud Help
                        </button>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2 chip-btn" data-prompt="Someone is video calling me claiming to be police / CBI digital arrest. What to do?">
                            ⚠️ Digital Arrest Video Call
                        </button>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2 chip-btn" data-prompt="My Instagram account was hacked. How do I recover it?">
                            🔐 Hacked Account Recovery
                        </button>
                        <button class="btn btn-sm btn-outline-secondary py-0 px-2 chip-btn" data-prompt="Explain the CIA Triad in simple terms.">
                            📖 CIA Triad Explanation
                        </button>
                    </div>

                    <!-- Chat Input Bar -->
                    <form id="chat-form" class="chat-input-bar">
                        <input type="text" id="chat-input" class="form-control" placeholder="Type your cybersecurity question or describe an incident..." autocomplete="off" required>
                        <button type="submit" class="btn btn-cgs-accent px-4" id="chat-send-btn">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Suspicious Message Fast Scanner -->
            <div class="col-lg-4">
                <div class="cgs-card p-4 mb-4">
                    <h6 class="fw-bold mb-2 text-danger"><i class="bi bi-shield-slash-fill me-1"></i> Quick Message Phishing Triage</h6>
                    <p class="small text-muted mb-3" style="font-size: 0.78rem;">
                        Paste an SMS, WhatsApp forward, or email snippet to analyze social engineering urgency and scam markers instantly.
                    </p>

                    <form id="quick-msg-form">
                        <div class="mb-3">
                            <textarea id="quick-msg-text" rows="4" class="form-control form-control-sm" placeholder="Paste suspicious SMS text here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-cgs-primary w-100" id="quick-msg-btn">
                            <i class="bi bi-search me-1"></i> Scan Message Indicators
                        </button>
                    </form>

                    <div id="quick-msg-result" class="mt-3 d-none"></div>
                </div>

                <!-- Emergency Helpline Card -->
                <div class="cgs-card p-3 border-danger border-start border-4">
                    <span class="small text-danger fw-bold text-uppercase d-block mb-1">Financial Emergency</span>
                    <h5 class="fw-bold text-danger mb-1"><i class="bi bi-telephone-outbound-fill me-1"></i> Call 1930</h5>
                    <p class="small text-muted mb-2" style="font-size: 0.75rem;">National Helpline for immediate freezing of fraudulent transactions.</p>
                    <a href="/raksha/helpline-1930" class="btn btn-sm btn-outline-danger w-100 py-1" style="font-size: 0.75rem;">1930 Guide</a>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const container = document.getElementById('chat-messages-container');
    const langSelect = document.getElementById('chat-language-select');
    let currentSessionId = null;

    // Chip buttons
    document.querySelectorAll('.chip-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            chatInput.value = btn.getAttribute('data-prompt');
            chatForm.dispatchEvent(new Event('submit'));
        });
    });

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = chatInput.value.trim();
        if (!text) return;

        // Append user bubble
        appendBubble(text, 'user');
        chatInput.value = '';

        // Append typing indicator
        const typingEl = document.createElement('div');
        typingEl.className = 'chat-bubble chat-bubble-assistant text-muted small fst-italic';
        typingEl.innerHTML = '<span class="spinner-grow spinner-grow-sm me-1"></span> CyberSaathi is thinking...';
        container.appendChild(typingEl);
        container.scrollTop = container.scrollHeight;

        try {
            let res = await fetch('/api/v1/cybersaathi/messages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    message: text,
                    language: langSelect.value,
                    session_id: currentSessionId
                })
            });

            if (!res.ok) {
                res = await fetch('/cybersaathi/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        message: text,
                        language: langSelect.value,
                        session_id: currentSessionId
                    })
                });
            }

            const json = await res.json();
            typingEl.remove();

            if (json.data && json.data.reply) {
                currentSessionId = json.data.session_id;
                appendBubble(json.data.reply, 'assistant');
            } else if (json.reply) {
                currentSessionId = json.session_id;
                appendBubble(json.reply, 'assistant');
            } else {
                appendBubble("I encountered an issue processing your request. Please try again.", 'assistant');
            }
        } catch (err) {
            try {
                // Secondary fallback attempt
                const fallbackRes = await fetch('/cybersaathi/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        message: text,
                        language: langSelect.value,
                        session_id: currentSessionId
                    })
                });
                const fallbackJson = await fallbackRes.json();
                typingEl.remove();
                if (fallbackJson.data && fallbackJson.data.reply) {
                    appendBubble(fallbackJson.data.reply, 'assistant');
                    return;
                }
            } catch(e) {}

            typingEl.remove();
            appendBubble("Network error connecting to CyberSaathi service. Please check your connection.", 'assistant');
        }
    });

    function formatMarkdown(text) {
        if (!text) return '';
        let escaped = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        escaped = escaped.replace(/\*(.*?)\*/g, '<em>$1</em>');
        escaped = escaped.replace(/`([^`]+)`/g, '<code class="px-1 bg-secondary-subtle rounded">$1</code>');
        return escaped.replace(/\n/g, '<br>');
    }

    function appendBubble(content, sender) {
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble chat-bubble-${sender}`;
        bubble.innerHTML = formatMarkdown(content);
        container.appendChild(bubble);
        container.scrollTop = container.scrollHeight;
    }

    // Quick Message Triage
    const quickForm = document.getElementById('quick-msg-form');
    const quickInput = document.getElementById('quick-msg-text');
    const quickResult = document.getElementById('quick-msg-result');
    const quickBtn = document.getElementById('quick-msg-btn');

    quickForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = quickInput.value.trim();
        if (!msg) return;

        quickBtn.disabled = true;
        quickBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Analyzing...';

        try {
            const res = await fetch('/api/v1/cybersaathi/messages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    message: "Analyze this message: " + msg,
                    language: langSelect.value
                })
            });
            const json = await res.json();
            quickBtn.disabled = false;
            quickBtn.innerHTML = '<i class="bi bi-search me-1"></i> Scan Message Indicators';

            if (json.data && json.data.reply) {
                quickResult.classList.remove('d-none');
                quickResult.innerHTML = `
                    <div class="p-3 rounded border border-warning" style="background-color: var(--cgs-bg); font-size: 0.78rem;">
                        ${json.data.reply.replace(/\n/g, '<br>')}
                    </div>
                `;
            }
        } catch {
            quickBtn.disabled = false;
            quickBtn.innerHTML = '<i class="bi bi-search me-1"></i> Scan Message Indicators';
        }
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
