// Cyber Garud Samhita - Client Scripts
document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Management
    const themeBtn = document.getElementById('theme-toggle-btn');
    const currentTheme = localStorage.getItem('cgs_theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon(currentTheme);

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const activeTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', activeTheme);
            localStorage.setItem('cgs_theme', activeTheme);
            updateThemeIcon(activeTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeBtn) return;
        themeBtn.innerHTML = theme === 'dark' 
            ? '<i class="bi bi-sun-fill text-warning"></i> Light Mode' 
            : '<i class="bi bi-moon-stars-fill text-primary"></i> Dark Mode';
    }

    // 2. Password Strength Evaluator (Local Client-Side)
    const pwdInput = document.getElementById('password-check-input');
    if (pwdInput) {
        const bar = document.getElementById('pwd-meter-bar');
        const text = document.getElementById('pwd-meter-text');
        const crackTime = document.getElementById('pwd-crack-time');

        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            let score = 0;
            if (val.length >= 8) score += 20;
            if (val.length >= 12) score += 20;
            if (val.length >= 16) score += 15;
            if (/[A-Z]/.test(val)) score += 15;
            if (/[0-9]/.test(val)) score += 15;
            if (/[^A-Za-z0-9]/.test(val)) score += 15;

            score = Math.min(score, 100);

            if (!bar || !text) return;

            bar.style.width = score + '%';
            if (score < 40) {
                bar.className = 'progress-bar bg-danger';
                text.textContent = 'Weak Password';
                if (crackTime) crackTime.textContent = 'Less than 1 second to a few minutes';
            } else if (score < 75) {
                bar.className = 'progress-bar bg-warning';
                text.textContent = 'Moderate Password';
                if (crackTime) crackTime.textContent = 'A few hours to several days';
            } else {
                bar.className = 'progress-bar bg-success';
                text.textContent = 'Strong Passphrase (Recommended)';
                if (crackTime) crackTime.textContent = 'Centuries (Resistant to brute force)';
            }
        });
    }

    // 3. Quick Copy Buttons
    document.querySelectorAll('.btn-copy').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                const text = targetEl.innerText || targetEl.value;
                navigator.clipboard.writeText(text).then(() => {
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i> Copied!';
                    setTimeout(() => { btn.innerHTML = originalHtml; }, 2000);
                });
            }
        });
    });

    // 4. SHA-256 Hash Verification Interactivity
    document.querySelectorAll('.btn-verify-hash').forEach(btn => {
        btn.addEventListener('click', async () => {
            const evidenceId = btn.getAttribute('data-evidence-id');
            const badge = document.getElementById('verify-status-' + evidenceId);
            if (!badge) return;

            badge.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Checking...';
            try {
                const res = await fetch(`/anveshan/evidence/${evidenceId}/verify`, { method: 'POST' });
                const json = await res.json();
                if (json.success && json.data.is_intact) {
                    badge.innerHTML = '<span class="badge bg-success"><i class="bi bi-shield-check"></i> SHA-256 INTACT</span>';
                } else {
                    badge.innerHTML = '<span class="badge bg-danger"><i class="bi bi-shield-x"></i> MISMATCH / TAMPERED</span>';
                }
            } catch {
                badge.innerHTML = '<span class="badge bg-secondary">Verification Error</span>';
            }
        });
    });
});
