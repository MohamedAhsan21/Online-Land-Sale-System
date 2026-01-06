function registration() {
    // Initialize validation flag
    var isValid = true;

    // Get form values
    var nic = document.getElementById('nic').value;
    var phone = document.getElementById('phone').value;
    var email = document.getElementById('email').value;
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;

    // Phone number validation (only digits and length check)
    var phonePattern = /^[0-9]{10}$/;  // Example for a 10-digit phone number
    if (!phonePattern.test(phone)) {
        alert('Please enter a valid phone number (10 digits).');
        isValid = false;
    }

    // Validate email format
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        isValid = false;
    }

    // Password match check
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        isValid = false;
    }

    // NIC validation (example for Sri Lankan NIC)
    var nicPattern = /^[0-9]{9}[vVxX]$/;  // NIC pattern with 9 digits followed by 'v', 'V', 'x', or 'X'
    if (!nicPattern.test(nic)) {
        alert('Please enter a valid NIC number.');
        isValid = false;
    }

    // If form is not valid, prevent submission
    if (!isValid) {
        return false;  // Stop the form from submitting
    }

    // If all validations pass, allow form submission
    return true;
}
