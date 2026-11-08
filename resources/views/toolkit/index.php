<?php
$pageTitle = "Interactive Cybersecurity Toolkit | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-tools text-primary me-2"></i> Interactive Cybersecurity Toolkit</h3>
                <span class="text-muted small">Practical defensive utilities, password estimators, cryptographic hashing, and phishing simulation practice.</span>
            </div>
        </div>

        <div class="row g-4">
            <!-- Tool 1: Password Strength Evaluator -->
            <div class="col-lg-6">
                <div class="cgs-card p-4 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-key-fill text-warning fs-4"></i>
                        <div>
                            <h5 class="fw-bold mb-0">Password Strength & Entropy Estimator</h5>
                            <span class="small text-muted">Evaluated locally in your browser. Never sent over the internet.</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="text" id="password-check-input" class="form-control" placeholder="Test a sample passphrase (e.g. garud-secure-river-42)..." autocomplete="off">
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                            <span>Strength Rating:</span>
                            <span id="pwd-meter-text" class="text-muted">Enter a password</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" id="pwd-meter-bar" style="width: 0%;"></div>
                        </div>
                    </div>

                    <div class="p-2 rounded bg-light-subtle small border mb-3">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Estimated Brute Force Crack Time:</span>
                        <strong id="pwd-crack-time" class="text-primary">N/A</strong>
                    </div>

                    <div class="small text-muted">
                        <strong>NIST SP 800-63B Recommendation:</strong> Use long 15+ character passphrases composed of 4 random words rather than short complex passwords with difficult symbols.
                    </div>
                </div>
            </div>

            <!-- Tool 2: Cryptographic Hash Generator -->
            <div class="col-lg-6">
                <div class="cgs-card p-4 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-hash text-success fs-4"></i>
                        <div>
                            <h5 class="fw-bold mb-0">SHA-256 / SHA-1 Hash Generator</h5>
                            <span class="small text-muted">Generate cryptographic digests to verify file or text integrity.</span>
                        </div>
                    </div>

                    <form id="hash-tool-form">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Input Text or String</label>
                            <input type="text" id="hash-text-input" class="form-control form-control-sm" placeholder="Enter text to hash..." required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-cgs-primary mb-3">Calculate Hashes</button>
                    </form>

                    <div id="hash-tool-result" class="d-none">
                        <div class="p-2 rounded bg-light-subtle border small font-monospace mb-2" style="font-size: 0.75rem;">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">SHA-256:</span>
                            <span id="hash-sha256-val" class="text-primary text-break"></span>
                        </div>
                        <div class="p-2 rounded bg-light-subtle border small font-monospace" style="font-size: 0.75rem;">
                            <span class="text-muted d-block" style="font-size: 0.68rem;">MD5:</span>
                            <span id="hash-md5-val" class="text-muted text-break"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tool 3: Phishing Simulator Practice -->
            <div class="col-lg-6">
                <div class="cgs-card p-4 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-shield-shaded text-danger fs-4"></i>
                        <div>
                            <h5 class="fw-bold mb-0">Controlled Phishing Identification Practice</h5>
                            <span class="small text-muted">Test your real-world instincts on controlled phishing vs genuine emails.</span>
                        </div>
                    </div>

                    <div class="p-3 rounded border mb-3" style="background-color: var(--cgs-bg);">
                        <span class="badge bg-secondary-subtle text-dark mb-1 font-monospace" style="font-size: 0.7rem;">Scenario #1</span>
                        <h6 class="fw-bold small mb-1">Subject: "Payment Refund Approved - Scan QR to Credit ₹4,200"</h6>
                        <span class="d-block small text-muted font-monospace mb-2" style="font-size: 0.72rem;">From: support@phonepe-refund-desk.top</span>
                        <p class="small text-muted mb-0">
                            "Dear User, your duplicate electricity recharge refund of ₹4,200 is waiting. Scan attached QR code on PhonePe or Paytm to receive instant cashback."
                        </p>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button class="btn btn-sm btn-outline-danger w-50" onclick="document.getElementById('phish-scenario-res').innerHTML = '<div class=\'alert alert-success p-2 small mt-2\'><i class=\'bi bi-check-circle-fill\'></i> <strong>CORRECT!</strong> This is a classic QR code scam. You NEVER scan a QR code or enter a PIN to receive money!</div>';">
                            🚨 Flag as Phishing Scam
                        </button>
                        <button class="btn btn-sm btn-outline-success w-50" onclick="document.getElementById('phish-scenario-res').innerHTML = '<div class=\'alert alert-danger p-2 small mt-2\'><i class=\'bi bi-x-circle-fill\'></i> <strong>INCORRECT!</strong> Scanning this QR code will deduct ₹4,200 from your account!</div>';">
                            ✅ Genuine Refund
                        </button>
                    </div>
                    <div id="phish-scenario-res"></div>
                </div>
            </div>

            <!-- Tool 4: QR Code Safety Guide -->
            <div class="col-lg-6">
                <div class="cgs-card p-4 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-qr-code-scan text-info fs-4"></i>
                        <div>
                            <h5 class="fw-bold mb-0">QR Code Safety & Quishing Guide</h5>
                            <span class="small text-muted">Understanding malicious QR codes in public places and payments.</span>
                        </div>
                    </div>

                    <div class="list-group list-group-flush small">
                        <div class="list-group-item bg-transparent px-0 py-2">
                            <strong>1. QR Codes are Only For Outgoing Payments</strong>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">Scanning a merchant QR code always initiates an OUTFLOW of money from your bank.</p>
                        </div>
                        <div class="list-group-item bg-transparent px-0 py-2">
                            <strong>2. Tampered Stickers on Parking Meters & Cafes</strong>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">Always check if a malicious sticker has been pasted over the legitimate shop QR code.</p>
                        </div>
                        <div class="list-group-item bg-transparent px-0 py-2">
                            <strong>3. Preview the Destination URL</strong>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">Use a QR scanner that displays the destination web link before opening it in a browser.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.getElementById('hash-tool-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const txt = document.getElementById('hash-text-input').value;
    if (!txt) return;

    const res = await fetch('/toolkit/calculate-hash', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'text=' + encodeURIComponent(txt)
    });
    const json = await res.json();
    if (json.success) {
        document.getElementById('hash-tool-result').classList.remove('d-none');
        document.getElementById('hash-sha256-val').textContent = json.sha256;
        document.getElementById('hash-md5-val').textContent = json.md5;
    }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
