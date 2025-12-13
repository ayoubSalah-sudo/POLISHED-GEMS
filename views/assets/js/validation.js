document.addEventListener('DOMContentLoaded', function () {

    // Helper function to show errors
    function showErrors(form, errors) {
        // Find or create error container
        let errorContainer = form.querySelector('.js-errors');
        if (!errorContainer) {
            // Try to find by ID convention if class not found inside form
            const formId = form.getAttribute('id');
            if (formId) {
                errorContainer = document.getElementById('js-errors');
            }
        }

        if (!errorContainer) return;

        // Clear previous errors
        errorContainer.innerHTML = '';
        errorContainer.classList.remove('d-none');

        // Create list
        const ul = document.createElement('ul');
        ul.className = 'mb-0';

        errors.forEach(function (error) {
            const li = document.createElement('li');
            li.textContent = error;
            ul.appendChild(li);
        });

        errorContainer.appendChild(ul);

        // Scroll to error container
        errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Helper function to clear errors
    function clearErrors(form) {
        let errorContainer = form.querySelector('.js-errors');
        if (!errorContainer) {
            const formId = form.getAttribute('id');
            if (formId) {
                errorContainer = document.getElementById('js-errors');
            }
        }

        if (errorContainer) {
            errorContainer.classList.add('d-none');
            errorContainer.innerHTML = '';
        }
    }

    // --- Reclamation Form (Create & Edit) ---
    const reclamationForm = document.getElementById('reclamation-form');
    if (reclamationForm) {
        reclamationForm.addEventListener('submit', function (e) {
            let errors = [];
            const title = document.getElementById('title').value.trim();
            const section = document.getElementById('section_id').value;
            const content = document.getElementById('content').value.trim();
            const priority = document.querySelector('[name="priority"]').value;

            if (title === '') {
                errors.push('Title is required.');
            } else if (title.length < 5) {
                errors.push('Title must be at least 5 characters long.');
            } else if (title.length > 150) {
                errors.push('Title must not exceed 150 characters.');
            }

            if (section === '') {
                errors.push('Please select a section.');
            }

            if (priority === '') {
                errors.push('Please select a priority.');
            }

            if (content === '') {
                errors.push('Content is required.');
            } else if (content.length < 20) {
                errors.push('Content must be at least 20 characters long.');
            }

            if (errors.length > 0) {
                e.preventDefault();
                showErrors(reclamationForm, errors);
            } else {
                clearErrors(reclamationForm);
            }
        });
    }

    // --- Login Form ---
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            let errors = [];
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (email === '') {
                errors.push('Email is required.');
            } else if (!/\S+@\S+\.\S+/.test(email)) {
                errors.push('Please enter a valid email address.');
            }

            if (password === '') {
                errors.push('Password is required.');
            }

            if (errors.length > 0) {
                e.preventDefault();
                showErrors(loginForm, errors);
            } else {
                clearErrors(loginForm);
            }
        });
    }

    // --- Register Form ---
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            let errors = [];
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;

            if (name === '') {
                errors.push('Full Name is required.');
            }

            if (email === '') {
                errors.push('Email is required.');
            } else if (!/\S+@\S+\.\S+/.test(email)) {
                errors.push('Please enter a valid email address.');
            }

            if (password === '') {
                errors.push('Password is required.');
            } else if (password.length < 6) {
                errors.push('Password must be at least 6 characters long.');
            }

            if (confirmPassword === '') {
                errors.push('Please confirm your password.');
            } else if (password !== confirmPassword) {
                errors.push('Passwords do not match.');
            }

            if (errors.length > 0) {
                e.preventDefault();
                showErrors(registerForm, errors);
            } else {
                clearErrors(registerForm);
            }
        });
    }

    // --- Profile Form ---
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', function (e) {
            let errors = [];
            const name = document.querySelector('input[name="name"]').value.trim();
            const email = document.querySelector('input[name="email"]').value.trim();

            const currentPassword = document.querySelector('input[name="current_password"]').value;
            const newPassword = document.querySelector('input[name="new_password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

            if (name === '') {
                errors.push('Full Name is required.');
            }

            if (email === '') {
                errors.push('Email is required.');
            } else if (!/\S+@\S+\.\S+/.test(email)) {
                errors.push('Please enter a valid email address.');
            }

            // Password change validation
            if (newPassword !== '' || confirmPassword !== '') {
                if (currentPassword === '') {
                    errors.push('Current password is required to set a new password.');
                }

                if (newPassword.length < 6) {
                    errors.push('New password must be at least 6 characters long.');
                }

                if (newPassword !== confirmPassword) {
                    errors.push('New passwords do not match.');
                }
            }

            if (errors.length > 0) {
                e.preventDefault();
                showErrors(profileForm, errors);
            } else {
                clearErrors(profileForm);
            }
        });
    }

    // --- Settings Form ---
    const settingsForm = document.getElementById('settings-form');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function (e) {
            // Settings usually just have selects/checkboxes which are hard to get wrong,
            // but we can add validation if needed.
            // For now, just clear errors.
            clearErrors(settingsForm);
        });
    }
});
