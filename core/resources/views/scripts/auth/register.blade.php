<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function() {
    // Get input elements
    const usernameInput = document.getElementById("username");
    const emailInput = document.getElementById("email");
    const phoneInput = document.getElementById("phone");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirm_password");

    // Get alert divs
    const usernameAlert = document.getElementById("username-alert");
    const emailAlert = document.getElementById("email-alert");
    const phoneAlert = document.getElementById("phone-alert");
    const passwordAlert = document.getElementById("password-alert");
    const confirmPasswordAlert = document.getElementById("confirm_password-alert");

    // Elements অবজেক্ট আকারে চেক করা হচ্ছে যেন কোনোটা মিসিং থাকলে ক্র্যাশ না করে
    if(usernameInput) usernameInput.addEventListener("input", validateUsername);
    if(emailInput) emailInput.addEventListener("input", validateEmail);
    if(phoneInput) phoneInput.addEventListener("input", validatephone);
    if(passwordInput) passwordInput.addEventListener("input", validatePassword);
    if(confirmPasswordInput) confirmPasswordInput.addEventListener("input", validateConfirmPassword);

    function validateUsername() {
        if (!usernameInput || !usernameAlert) return;
        if (usernameInput.value.trim() === "") {
            clearAlert(usernameAlert);
            return;
        }
        if (usernameInput.value.length < 3) {
            usernameAlert.innerText = "Full Name should be more than 3 characters.";
            usernameAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else {
            clearAlert(usernameAlert);
        }
    }

    function validateEmail() {
        if (!emailInput || !emailAlert) return;
        if (emailInput.value.trim() === "") {
            clearAlert(emailAlert);
            return;
        }
        if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(emailInput.value)) {
            emailAlert.innerText = "Please enter a valid email address.";
            emailAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else {
            clearAlert(emailAlert);
        }
    }

    function validatephone() {
        if (!phoneInput || !phoneAlert) return;
        if (phoneInput.value.trim() === "") {
            clearAlert(phoneAlert);
            return;
        }
        if (!/^\d{11}$/.test(phoneInput.value)) {
            phoneAlert.innerText = "Please enter a 11 digit phone number.";
            phoneAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else {
            clearAlert(phoneAlert);
        }
    }

    function validatePassword() {
        if (!passwordInput || !passwordAlert) return;
        if (passwordInput.value.trim() === "") {
            clearAlert(passwordAlert);
            return;
        }
        if (passwordInput.value.length < 8) {
            passwordAlert.innerText = "Password should be more than 8 characters.";
            passwordAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else if (usernameInput && passwordInput.value === usernameInput.value) {
            passwordAlert.innerText = "Password should not match username.";
            passwordAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else {
            clearAlert(passwordAlert);
        }
    }

    function validateConfirmPassword() {
        if (!confirmPasswordInput || !confirmPasswordAlert || !passwordInput) return;
        if (confirmPasswordInput.value.trim() === "") {
            clearAlert(confirmPasswordAlert);
            return;
        }
        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmPasswordAlert.innerText = "Confirm password does not match password.";
            confirmPasswordAlert.className = "text-red-500 text-xs mt-1 block alert alert-white";
        } else {
            clearAlert(confirmPasswordAlert);
        }
    }

    function clearAlert(element) {
        element.innerText = "";
        element.className = "";
    }
});
</script>
