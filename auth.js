class Skincareform {
    constructor() {
        this.form = document.getElementById('loginForm') || document.getElementById('signupForm');
        this.isSignup = !!document.getElementById('signupForm');
        
        if (this.isSignup) {
            this.initSignup();
        } else {
            this.initLogin();
        }
    }
    
    initLogin() {
        console.log('Initializing login form...');
        this.emailInput = document.getElementById('email');
        this.passwordInput = document.getElementById('password');
        this.passwordToggle = document.getElementById('passwordToggle');
        this.submitButton = this.form.querySelector('.login-btn');
        this.successMessage = document.getElementById('successMessage');
        this.socialButtons = document.querySelectorAll('.social-btn');
        
        console.log('Form elements:', { form: this.form, emailInput: this.emailInput, passwordInput: this.passwordInput });
        
        this.bindLoginEvents();
        this.setupPasswordToggle();
        this.setupSocialButtons();
    }
    
    initSignup() {
        this.fullNameInput = document.getElementById('fullName');
        this.emailInput = document.getElementById('email');
        this.passwordInput = document.getElementById('password');
        this.confirmPasswordInput = document.getElementById('confirmPassword');
        this.termsCheckbox = document.getElementById('terms');
        this.submitButton = this.form.querySelector('.login-btn');
        this.successMessage = document.getElementById('successMessage');
        this.socialButtons = document.querySelectorAll('.social-btn');
        
        this.bindSignupEvents();
        this.setupPasswordToggles();
        this.setupSocialButtons();
    }
    
    bindLoginEvents() {
        this.form.addEventListener('submit', (e) => this.handleLoginSubmit(e));
        this.emailInput.addEventListener('blur', () => this.validateEmail());
        this.passwordInput.addEventListener('blur', () => this.validatePassword());
        this.emailInput.addEventListener('input', () => this.clearError('email'));
        this.passwordInput.addEventListener('input', () => this.clearError('password'));
    }
    
    bindSignupEvents() {
        this.form.addEventListener('submit', (e) => this.handleSignupSubmit(e));
        this.fullNameInput.addEventListener('blur', () => this.validateFullName());
        this.emailInput.addEventListener('blur', () => this.validateEmail());
        this.passwordInput.addEventListener('blur', () => this.validatePassword());
        this.confirmPasswordInput.addEventListener('blur', () => this.validateConfirmPassword());
        this.termsCheckbox.addEventListener('change', () => this.clearError('terms'));
        
        this.fullNameInput.addEventListener('input', () => this.clearError('fullName'));
        this.emailInput.addEventListener('input', () => this.clearError('email'));
        this.passwordInput.addEventListener('input', () => this.clearError('password'));
        this.confirmPasswordInput.addEventListener('input', () => this.clearError('confirmPassword'));
    }
    
    setupPasswordToggle() {
        this.passwordToggle.addEventListener('click', (e) => {
            e.preventDefault();
            const isPassword = this.passwordInput.type === 'password';
            this.passwordInput.type = isPassword ? 'text' : 'password';
            this.passwordToggle.classList.toggle('active', !isPassword);
        });
    }
    
    setupPasswordToggles() {
        const passwordToggles = document.querySelectorAll('.password-toggle');
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = toggle.getAttribute('data-target');
                const targetInput = document.getElementById(targetId);
                
                if (targetInput) {
                    const isPassword = targetInput.type === 'password';
                    targetInput.type = isPassword ? 'text' : 'password';
                    toggle.classList.toggle('active', !isPassword);
                }
            });
        });
    }
    
    setupSocialButtons() {
        this.socialButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const provider = button.classList.contains('google-btn') ? 'Google' : 'Apple';
                this.handleSocialLogin(provider, button);
            });
        });
    }
    
    
    validateFullName() {
        const fullName = this.fullNameInput.value.trim();
        
        if (!fullName) {
            this.showError('fullName', 'Tên đầy đủ không được để trống');
            return false;
        }
        
        if (fullName.length < 3) {
            this.showError('fullName', 'Tên phải có ít nhất 3 ký tự');
            return false;
        }
        
        this.clearError('fullName');
        return true;
    }
    
    validateEmail() {
        const email = this.emailInput.value.trim();
        
        if (!email) {
            this.showError('email', 'Email không được để trống');
            return false;
        }
        
        if (!email.includes('@gmail')) {
            this.showError('email', 'Email phải chứa @gmail (ví dụ: example@gmail.com)');
            return false;
        }
        
        const emailRegex = /^[^\s@]+@gmail\.com$/;
        if (!emailRegex.test(email)) {
            this.showError('email', 'Email không hợp lệ. Vui lòng nhập đúng định dạng @gmail.com');
            return false;
        }
        
        this.clearError('email');
        return true;
    }
    
    validatePassword() {
        const password = this.passwordInput.value;
        
        if (!password) {
            this.showError('password', 'Mật khẩu không được để trống');
            return false;
        }
        
        if (!/^\d{6}$/.test(password)) {
            this.showError('password', 'Mật khẩu phải là 6 chữ số (0-9)');
            return false;
        }
        
        this.clearError('password');
        return true;
    }
    
    validateConfirmPassword() {
        const password = this.passwordInput.value;
        const confirmPassword = this.confirmPasswordInput.value;
        
        if (!confirmPassword) {
            this.showError('confirmPassword', 'Vui lòng xác nhận mật khẩu');
            return false;
        }
        
        if (password !== confirmPassword) {
            this.showError('confirmPassword', 'Mật khẩu không trùng khớp');
            return false;
        }
        
        this.clearError('confirmPassword');
        return true;
    }
    
    validateTerms() {
        if (!this.termsCheckbox.checked) {
            this.showError('terms', 'Bạn phải đồng ý với điều khoản');
            return false;
        }
        
        this.clearError('terms');
        return true;
    }
    
    showError(field, message) {
        const input = document.getElementById(field) || document.getElementById(field + 'Error');
        if (!input) return;
        
        const formGroup = input.closest ? input.closest('.form-group') : input.parentElement.closest('.form-group');
        const errorElement = document.getElementById(`${field}Error`);
        
        if (formGroup) formGroup.classList.add('error');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
    }
    
    clearError(field) {
        const input = document.getElementById(field);
        if (!input) return;
        
        const formGroup = input.closest('.form-group');
        const errorElement = document.getElementById(`${field}Error`);
        
        if (formGroup) formGroup.classList.remove('error');
        if (errorElement) {
            errorElement.classList.remove('show');
            setTimeout(() => {
                errorElement.textContent = '';
            }, 200);
        }
    }
    
    // ===== SUBMIT HANDLERS =====
    
    async handleLoginSubmit(e) {
        e.preventDefault();
        
        const isEmailValid = this.validateEmail();
        const isPasswordValid = this.validatePassword();
        
        if (!isEmailValid || !isPasswordValid) {
            return;
        }
        
        this.setLoading(true);

        try {
            const payload = {
                action: 'login',
                email: this.emailInput.value.trim(),
                password: this.passwordInput.value
            };

            console.log('Sending login request:', payload);
            const resp = await fetch('../controller/AuthController.php?action=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await resp.json();
            console.log('Response:', data);
            if (data.success) {
                // chuyển hướng theo server trả về
                console.log('Login success, redirecting to:', data.redirect);
                setTimeout(() => {
                    window.location.href = data.redirect || '../index.php';
                }, 500);
            } else {
                this.showError('password', data.message || 'Đăng nhập thất bại');
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showError('password', 'Lỗi kết nối, vui lòng thử lại');
        } finally {
            this.setLoading(false);
        }
    }
    
    async handleSignupSubmit(e) {
        e.preventDefault();
        
        const isFullNameValid = this.validateFullName();
        const isEmailValid = this.validateEmail();
        const isPasswordValid = this.validatePassword();
        const isConfirmPasswordValid = this.validateConfirmPassword();
        const isTermsValid = this.validateTerms();
        
        if (!isFullNameValid || !isEmailValid || !isPasswordValid || !isConfirmPasswordValid || !isTermsValid) {
            return;
        }
        
        this.setLoading(true);

        try {
            const payload = {
                action: 'register',
                name: this.fullNameInput.value.trim(),
                email: this.emailInput.value.trim(),
                password: this.passwordInput.value
            };

            const resp = await fetch('../controller/AuthController.php?action=register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await resp.json();
            if (data.success) {
                // sau khi đăng ký thành công, chuyển tới trang đăng nhập
                window.location.href = '/auth/login.php';
            } else {
                this.showError('password', data.message || 'Đăng ký thất bại');
            }
        } catch (error) {
            this.showError('password', 'Lỗi kết nối, vui lòng thử lại');
        } finally {
            this.setLoading(false);
        }
    }
    
    async handleSocialLogin(provider, button) {
        console.log(`Signing in with ${provider}...`);
        
        const originalText = button.textContent;
        button.style.pointerEvents = 'none';
        button.style.opacity = '0.7';
        button.textContent = `Connecting to ${provider}...`;
        
        try {
            await new Promise(resolve => setTimeout(resolve, 1500));
            console.log(`Redirecting to ${provider} authentication...`);
        } catch (error) {
            console.error(`${provider} sign in failed: ${error.message}`);
        } finally {
            button.style.pointerEvents = 'auto';
            button.style.opacity = '1';
            button.textContent = originalText;
        }
    }
    
    setLoading(loading) {
        this.submitButton.classList.toggle('loading', loading);
        this.submitButton.disabled = loading;
        
        this.socialButtons.forEach(button => {
            button.style.pointerEvents = loading ? 'none' : 'auto';
            button.style.opacity = loading ? '0.6' : '1';
        });
    }
    
    showSuccess() {
        this.form.style.transform = 'scale(0.95)';
        this.form.style.opacity = '0';
        
        setTimeout(() => {
            this.form.style.display = 'none';
            const divider = document.querySelector('.divider');
            const socialLogin = document.querySelector('.social-login');
            const signupLink = document.querySelector('.signup-link');
            
            if (divider) divider.style.display = 'none';
            if (socialLogin) socialLogin.style.display = 'none';
            if (signupLink) signupLink.style.display = 'none';
            
            this.successMessage.classList.add('show');
        }, 300);
        
        setTimeout(() => {
            console.log('Redirecting...');
        }, 2500);
    }
}

// Initialize the form when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing Skincareform...');
    try {
        new Skincareform();
    } catch (e) {
        console.error('Error initializing form:', e);
    }
});
