/**
 * Client-Side Form Validation (Module 1, 2)
 * University Student Information and Academic Management System
 */

document.addEventListener('DOMContentLoaded', () => {

    // Helper: Show error on an input
    function showError(input, errorElement, message) {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('active');
        }
    }

    // Helper: Clear error on an input
    function clearError(input, errorElement) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.classList.remove('active');
        }
    }

    // Helper: Email validation regex
    function isValidEmail(email) {
        const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return re.test(String(email).toLowerCase());
    }

    // Helper: 10-digit phone number regex
    function isValidPhone(phone) {
        const re = /^[0-9]{10}$/;
        return re.test(String(phone).trim());
    }

    // Helper: Alpha with spaces only
    function isAlphaWithSpaces(str) {
        const re = /^[a-zA-Z\s.]+$/;
        return re.test(String(str).trim());
    }

    // ==========================================
    // 1. LOGIN FORM VALIDATION
    // ==========================================
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');

        loginForm.addEventListener('submit', (e) => {
            let isValid = true;

            // Username check
            if (!usernameInput.value.trim()) {
                showError(usernameInput, usernameError, 'Username is required.');
                isValid = false;
            } else {
                clearError(usernameInput, usernameError);
            }

            // Password check
            if (!passwordInput.value.trim()) {
                showError(passwordInput, passwordError, 'Password is required.');
                isValid = false;
            } else {
                clearError(passwordInput, passwordError);
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Real-time clearing
        usernameInput && usernameInput.addEventListener('input', () => {
            if (usernameInput.value.trim()) clearError(usernameInput, usernameError);
        });
        passwordInput && passwordInput.addEventListener('input', () => {
            if (passwordInput.value.trim()) clearError(passwordInput, passwordError);
        });
    }

    // ==========================================
    // 2. REGISTRATION FORM VALIDATION
    // ==========================================
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const fullNameInput = document.getElementById('full_name');
        const usernameInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        const fullNameError = document.getElementById('fullNameError');
        const usernameError = document.getElementById('usernameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        registerForm.addEventListener('submit', (e) => {
            let isValid = true;

            // Full Name
            if (!fullNameInput.value.trim()) {
                showError(fullNameInput, fullNameError, 'Full name is required.');
                isValid = false;
            } else if (fullNameInput.value.trim().length < 3) {
                showError(fullNameInput, fullNameError, 'Full name must be at least 3 characters.');
                isValid = false;
            } else {
                clearError(fullNameInput, fullNameError);
            }

            // Username
            const userVal = usernameInput.value.trim();
            if (!userVal) {
                showError(usernameInput, usernameError, 'Username is required.');
                isValid = false;
            } else if (userVal.length < 3 || userVal.length > 20) {
                showError(usernameInput, usernameError, 'Username must be 3-20 characters.');
                isValid = false;
            } else if (!/^[a-zA-Z0-9_]+$/.test(userVal)) {
                showError(usernameInput, usernameError, 'Username can only contain letters, numbers, and underscores.');
                isValid = false;
            } else {
                clearError(usernameInput, usernameError);
            }

            // Email
            const emailVal = emailInput.value.trim();
            if (!emailVal) {
                showError(emailInput, emailError, 'Email address is required.');
                isValid = false;
            } else if (!isValidEmail(emailVal)) {
                showError(emailInput, emailError, 'Please enter a valid email address.');
                isValid = false;
            } else {
                clearError(emailInput, emailError);
            }

            // Password
            const passVal = passwordInput.value;
            if (!passVal) {
                showError(passwordInput, passwordError, 'Password is required.');
                isValid = false;
            } else if (passVal.length < 6) {
                showError(passwordInput, passwordError, 'Password must be at least 6 characters.');
                isValid = false;
            } else {
                clearError(passwordInput, passwordError);
            }

            // Confirm Password
            const confirmVal = confirmPasswordInput.value;
            if (!confirmVal) {
                showError(confirmPasswordInput, confirmPasswordError, 'Please confirm your password.');
                isValid = false;
            } else if (confirmVal !== passVal) {
                showError(confirmPasswordInput, confirmPasswordError, 'Passwords do not match.');
                isValid = false;
            } else {
                clearError(confirmPasswordInput, confirmPasswordError);
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // ==========================================
    // 3. STUDENT ADD / EDIT FORM VALIDATION
    // ==========================================
    const studentForm = document.getElementById('studentForm');
    if (studentForm) {
        const regNoInput = document.getElementById('reg_no');
        const nameInput = document.getElementById('name');
        const courseSelect = document.getElementById('course');
        const semesterSelect = document.getElementById('semester');
        const emailInput = document.getElementById('email');
        const contactInput = document.getElementById('contact_no');
        const cgpaInput = document.getElementById('cgpa');

        const regNoError = document.getElementById('regNoError');
        const nameError = document.getElementById('nameError');
        const courseError = document.getElementById('courseError');
        const semesterError = document.getElementById('semesterError');
        const emailError = document.getElementById('emailError');
        const contactError = document.getElementById('contactError');
        const cgpaError = document.getElementById('cgpaError');

        studentForm.addEventListener('submit', (e) => {
            let isValid = true;

            // Register Number
            const regVal = regNoInput.value.trim();
            if (!regVal) {
                showError(regNoInput, regNoError, 'Register Number is required.');
                isValid = false;
            } else if (regVal.length < 3 || regVal.length > 25) {
                showError(regNoInput, regNoError, 'Register Number must be between 3 and 25 characters.');
                isValid = false;
            } else if (!/^[A-Za-z0-9_-]+$/.test(regVal)) {
                showError(regNoInput, regNoError, 'Register Number can only contain alphanumeric characters, hyphens, and underscores.');
                isValid = false;
            } else {
                clearError(regNoInput, regNoError);
            }

            // Student Name
            const nameVal = nameInput.value.trim();
            if (!nameVal) {
                showError(nameInput, nameError, 'Student Name is required.');
                isValid = false;
            } else if (nameVal.length < 2) {
                showError(nameInput, nameError, 'Student Name must be at least 2 characters.');
                isValid = false;
            } else if (!isAlphaWithSpaces(nameVal)) {
                showError(nameInput, nameError, 'Student Name should only contain letters and spaces.');
                isValid = false;
            } else {
                clearError(nameInput, nameError);
            }

            // Course
            if (!courseSelect.value) {
                showError(courseSelect, courseError, 'Please select a Course.');
                isValid = false;
            } else {
                clearError(courseSelect, courseError);
            }

            // Semester
            if (!semesterSelect.value) {
                showError(semesterSelect, semesterError, 'Please select a Semester.');
                isValid = false;
            } else {
                clearError(semesterSelect, semesterError);
            }

            // Email ID
            const emailVal = emailInput.value.trim();
            if (!emailVal) {
                showError(emailInput, emailError, 'Email ID is required.');
                isValid = false;
            } else if (!isValidEmail(emailVal)) {
                showError(emailInput, emailError, 'Please enter a valid email address (e.g., student@university.edu).');
                isValid = false;
            } else {
                clearError(emailInput, emailError);
            }

            // Contact Number
            const contactVal = contactInput.value.trim();
            if (!contactVal) {
                showError(contactInput, contactError, 'Contact Number is required.');
                isValid = false;
            } else if (!isValidPhone(contactVal)) {
                showError(contactInput, contactError, 'Contact Number must be exactly 10 digits.');
                isValid = false;
            } else {
                clearError(contactInput, contactError);
            }

            // CGPA (Optional validation if provided)
            if (cgpaInput && cgpaInput.value.trim() !== '') {
                const cgpaVal = parseFloat(cgpaInput.value);
                if (isNaN(cgpaVal) || cgpaVal < 0 || cgpaVal > 10) {
                    showError(cgpaInput, cgpaError, 'CGPA must be a decimal between 0.00 and 10.00.');
                    isValid = false;
                } else {
                    clearError(cgpaInput, cgpaError);
                }
            }

            if (!isValid) {
                e.preventDefault();
                // Scroll to first invalid element
                const firstInvalid = document.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }
            }
        });
    }
});
