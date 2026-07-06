let authMode = 'login';

function toggleAuthMode() {
    authMode = authMode === 'login' ? 'signup' : 'login';
    const title = document.getElementById('authTitle');
    const subtitle = document.getElementById('authSubtitle');
    const passwordLabel = document.getElementById('passwordLabel');
    const confirmField = document.getElementById('confirmPasswordField');
    const rememberField = document.getElementById('rememberMeField');
    const socialLogin = document.getElementById('socialLogin');
    const switchText = document.getElementById('authSwitchText');
    const submitBtn = document.querySelector('#authModal form button[type="submit"]');

    if (!title || !subtitle) return;

    if (authMode === 'signup') {
        title.textContent = 'Create Account';
        subtitle.textContent = 'Sign up to start your learning journey';
        passwordLabel.textContent = 'New Password';
        if (confirmField) confirmField.classList.remove('hidden');
        if (rememberField) rememberField.classList.add('hidden');
        if (socialLogin) socialLogin.classList.add('hidden');
        switchText.innerHTML = 'Already have an account? <button type="button" onclick="toggleAuthMode()" class="font-semibold text-rose-600 hover:text-rose-700">Login</button>';
        if (submitBtn) submitBtn.textContent = 'Sign Up';
    } else {
        title.textContent = 'Welcome Back!';
        subtitle.textContent = 'Login to continue your learning journey';
        passwordLabel.textContent = 'Password';
        if (confirmField) confirmField.classList.add('hidden');
        if (rememberField) rememberField.classList.remove('hidden');
        if (socialLogin) socialLogin.classList.remove('hidden');
        switchText.innerHTML = "Don't have an account? <button type=\"button\" onclick=\"toggleAuthMode()\" class=\"font-semibold text-rose-600 hover:text-rose-700\">Sign up</button>";
        if (submitBtn) submitBtn.textContent = 'Login';
    }
}

function openAuthModal() {
    const modal = document.getElementById('authModal');
    if (!modal) return;
    modal.classList.remove('hidden');
    authMode = 'login';
    toggleAuthMode();
    document.body.style.overflow = 'hidden';
}

function closeAuthModal() {
    const modal = document.getElementById('authModal');
    if (!modal) return;
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input || !btn) return;
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;
    const eye = btn.querySelector('svg');
    if (!eye) return;
    const isHidden = eye.classList.contains('hidden');
    const eyeSvg = btn.querySelectorAll('svg');
    eyeSvg.forEach(svg => svg.classList.toggle('hidden'));
}

document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    const menuIcon = document.getElementById('menuIcon');
    const closeIcon = document.getElementById('closeIcon');

    if (btn && menu) {
        btn.addEventListener('click', function() {
            menu.classList.toggle('hidden');
            if (menuIcon && closeIcon) {
                menuIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            }
        });
    }

    const closeModal = function(e) {
        const modal = document.getElementById('authModal');
        if (e.target === modal && modal) {
            closeAuthModal();
        }
    };

    const modal = document.getElementById('authModal');
    if (modal) {
        modal.addEventListener('click', closeModal);
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAuthModal();
        }
    });
});
