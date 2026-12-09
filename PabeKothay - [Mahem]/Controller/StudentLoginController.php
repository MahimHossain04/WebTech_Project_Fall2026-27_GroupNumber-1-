<?php
$username = "";
$password = "";
$usernameerror = "";
$passworderror = "";
function validateUsername($username) {
    if ($username == "") {
        return "Username is required.";
    }
    return "";
}
function validatePassword($password) {
    if ($password == "") {
        return "Password is required.";
    }
    return "";
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $usernameerror = validateUsername($username);
    $passworderror = validatePassword($password);
    if($usernameerror == "" && $passworderror == "") {
        if($username == "student" && $password == "password") 
        {
            header("Location: Marketplace.php");
            exit();
        } else {
            $passworderror = "Invalid username or password.";
        }
    }
}
?>