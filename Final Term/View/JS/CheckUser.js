function CheckUser() {
    var username = document.getElementById("username").value;
    var response = document.getElementById("userresponse");
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            response.innerHTML = this.responseText;
        } else if (this.readyState === 4) {
            response.textContent = "Error checking username.";
        }
    };
    xhttp.open("POST", "../../Controller/RegistrationStaff_Controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

document.getElementById("username").addEventListener("input", CheckUser);
