// script.js
function validateForm() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    if (username === "" || password === "") {
        document.getElementById("error-message").textContent = "Please fill out all fields.";
        return false;
    }
    return true;
}
