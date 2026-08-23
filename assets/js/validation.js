document.addEventListener('DOMContentLoaded', function () {
    const registrationForm = document.getElementById('registrationForm');

    if (registrationForm) {
        registrationForm.addEventListener('submit', function (event) {
            let valid = true;
            const fullname = document.getElementById('fullname').value.trim();
            const username = document.getElementById('username').value.trim();
            const phone = document.getElementById('phone').value.trim().replace(/[ -]/g, '');
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            clearError('fullnameError');
            clearError('usernameError');
            clearError('phoneError');
            clearError('passwordError');
            clearError('confirmPasswordError');

            if (fullname.length < 3 || fullname.length > 100) {
                showError('fullnameError', 'Enter a full name between 3 and 100 characters.');
                valid = false;
            }
            if (!/^[A-Za-z0-9_]{4,30}$/.test(username)) {
                showError('usernameError', 'Use 4-30 letters, numbers or underscore only.');
                valid = false;
            }
            if (!/^(?:\+?60|0)1\d{8,9}$/.test(phone)) {
                showError('phoneError', 'Enter a valid Malaysian mobile number.');
                valid = false;
            }
            if (password.length < 8 || password.length > 72) {
                showError('passwordError', 'Password must have between 8 and 72 characters.');
                valid = false;
            }
            if (confirmPassword !== password) {
                showError('confirmPasswordError', 'Passwords do not match.');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }

    const bookingForm = document.getElementById('bookingForm');
    const categoryInput = document.getElementById('ticket_category');
    const quantityInput = document.getElementById('quantity');

    if (bookingForm) {
        updateBookingTotal();
        categoryInput.addEventListener('change', updateBookingTotal);
        quantityInput.addEventListener('input', updateBookingTotal);

        bookingForm.addEventListener('submit', function (event) {
            let valid = true;
            const bookingDate = document.getElementById('booking_date');
            const quantity = Number(quantityInput.value);

            clearError('bookingDateError');
            clearError('categoryError');
            clearError('quantityError');

            if (!bookingDate.value || (bookingDate.min && bookingDate.value < bookingDate.min)) {
                showError('bookingDateError', 'Choose an allowed booking date.');
                valid = false;
            }
            if (!categoryInput.value) {
                showError('categoryError', 'Select a ticket category.');
                valid = false;
            }
            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 20) {
                showError('quantityError', 'Quantity must be between 1 and 20.');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }

    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = window.confirm('Delete this booking permanently? This action cannot be undone.');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    function updateBookingTotal() {
        const totalElement = document.getElementById('liveTotal');
        const selectedOption = categoryInput.options[categoryInput.selectedIndex];
        const unitPrice = selectedOption ? Number(selectedOption.dataset.price || 0) : 0;
        const quantity = Number(quantityInput.value || 0);
        totalElement.textContent = 'RM ' + (unitPrice * quantity).toFixed(2);
    }

    function showError(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = message;
        }
    }

    function clearError(elementId) {
        showError(elementId, '');
    }
});
