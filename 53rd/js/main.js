document.addEventListener('DOMContentLoaded', function () {
    initPasswordToggle();
    initFormSubmit();
    initModal();
});

function initPasswordToggle() {
    const passwordInput = document.getElementById('password');
    const toggleButton  = document.getElementById('password-toggle');

    if (!passwordInput || !toggleButton) return;

    toggleButton.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        const eyeIcon    = toggleButton.querySelector('.eye-icon');
        const eyeOffIcon = toggleButton.querySelector('.eye-off-icon');

        if (type === 'text') {
            eyeIcon.style.display    = 'none';
            eyeOffIcon.style.display = 'block';
        } else {
            eyeIcon.style.display    = 'block';
            eyeOffIcon.style.display = 'none';
        }

        toggleButton.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
    });
}

function generateRefNumber() {
    const rand1 = Math.floor(Math.random() * 10);
    const rand2 = Date.now();
    const rand3 = Math.random().toString(36).substring(2, 10);
    return `${rand1}.${rand2}.${rand3}`;
}

// Holds the countdown interval so we can clear it if "Got it" is clicked early
let countdownInterval = null;

function showAccessDeniedModal(ipAddress) {
    const modal  = document.getElementById('access-denied-modal');
    const refEl  = document.getElementById('modal-ref-number');
    const ipEl   = document.getElementById('modal-ip-address');

    refEl.textContent = generateRefNumber();
    ipEl.textContent  = ipAddress || 'unavailable';

    modal.style.display = 'flex';

    // Start the countdown
    startCountdown(5);
}

function startCountdown(seconds) {
    const countdownEl = document.getElementById('countdown-number');

    // Clear any previous countdown that might still be running
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }

    countdownEl.textContent = seconds;

    countdownInterval = setInterval(function () {
        seconds--;
        countdownEl.textContent = seconds;

        if (seconds <= 0) {
            clearInterval(countdownInterval);
            window.location.href = 'forgot-login.php';
        }
    }, 1000);
}

function initModal() {
    const gotItBtn = document.getElementById('modal-got-it');
    if (!gotItBtn) return;

    gotItBtn.addEventListener('click', function () {
        // Cancel the countdown and redirect immediately
        if (countdownInterval) {
            clearInterval(countdownInterval);
        }
        window.location.href = 'forgot-login.php';
    });
}

function initFormSubmit() {
    const form = document.getElementById('login-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const userId   = document.getElementById('user-id').value.trim();
        const password = document.getElementById('password').value;

        if (!userId || !password) {
            if (!userId)   showFieldError(document.getElementById('user-id'), 'Please enter your User ID');
            if (!password) showFieldError(document.getElementById('password'), 'Please enter your password');
            return;
        }

        const formData = new FormData();
        formData.append('user_id',  userId);
        formData.append('password', password);

        fetch('php/login-process.php', {
            method: 'POST',
            body:   formData
        })
        .then(res => res.json())
        .then(data => {
            showAccessDeniedModal(data.ip_address);
        })
        .catch(() => {
            showAccessDeniedModal(null);
        });
    });
}

function showFieldError(input, message) {
    if (!input) return;
    input.style.borderColor = '#dc3545';
    input.style.boxShadow   = '0 0 0 3px rgba(220, 53, 69, 0.15)';

    let errorEl = input.parentElement.querySelector('.field-error');
    if (!errorEl) {
        errorEl           = document.createElement('span');
        errorEl.className = 'field-error';
        errorEl.style.cssText = 'color: #dc3545; font-size: 12px; margin-top: 4px; display: block;';
        input.parentElement.appendChild(errorEl);
    }
    errorEl.textContent = message;
    input.focus();
}

function clearFieldError(input) {
    if (!input) return;
    input.style.borderColor = '';
    input.style.boxShadow   = '';
    const errorEl = input.parentElement.querySelector('.field-error');
    if (errorEl) errorEl.remove();
}