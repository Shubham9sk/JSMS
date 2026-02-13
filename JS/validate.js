function validateForm() {
    const username = document.forms[0]["username"].value.trim();
    const email = document.forms[0]["email"].value.trim();
    const password = document.forms[0]["password"].value.trim();

    if (username === "" || email === "" || password === "") {
        alert("All fields must be filled out.");
        return false;
    }

    // Basic email format validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Strong password pattern: at least 1 uppercase, 1 special char, and min 8 characters
    const strongPasswordPattern = /^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\/-]).{8,}$/;
    if (!strongPasswordPattern.test(password)) {
        alert("Password must be at least 8 characters long, contain at least one uppercase letter and one special character.");
        return false;
    }

    return true;
}
