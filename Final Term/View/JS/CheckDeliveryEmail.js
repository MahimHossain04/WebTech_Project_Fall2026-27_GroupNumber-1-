function CheckDeliveryEmail() {
    var email = document.getElementById("email").value;
    var response = document.getElementById("email-error");
    var xhttp = new XMLHttpRequest();

    if (email == "") {
        response.textContent = "";
        response.classList.remove("success");
        return;
    }

    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            response.textContent = this.responseText;
            response.classList.remove("success");
            if (this.responseText == "Email address is available.") {
                response.classList.add("success");
            }
        } else if (this.readyState === 4) {
            response.textContent = "Error checking email address.";
        }
    };
    xhttp.open("POST", "../../Controller/RegistrationDeliveryController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}