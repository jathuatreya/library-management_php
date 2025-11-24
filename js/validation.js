function validateRegister() {
    let email = document.getElementById("email").value;
    let pass = document.getElementById("password").value;

    if (email === "" || pass === "") {
        alert("All fields are required");
        return false;
    }
    return true;
}
