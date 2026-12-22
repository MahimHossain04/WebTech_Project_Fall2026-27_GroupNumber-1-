<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateStaffLoginUsername($username)
{
    if ($username == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $username)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validateStaffLoginPassword($password)
{
    if ($password == "") {
        return "Password Is Required";
    }
    if (strlen($password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password)) {
        return "Please follow the password rules";
    }
    return "";
}

$Username = "";
$UsernameError = "";
$PasswordError = "";
$LoginError = "";
$Remember = false;

if (isset($_COOKIE["remember_staff_username"]) && is_string($_COOKIE["remember_staff_username"])) {
    $Username = $_COOKIE["remember_staff_username"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Username = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UsernameError = validateStaffLoginUsername($Username);
    $PasswordError = validateStaffLoginPassword($Password);

    if ($UsernameError == "" && $PasswordError == "") {
        $db = new Database();
        $Staff = $db->loginUser($Username, $Password);

        if ($Staff) {
            session_regenerate_id(true);
            unset($_SESSION["staff_accounts"]);
            $_SESSION["staff_logged_in"] = true;
            $_SESSION["staff_id"] = $Staff["ID"];
            $_SESSION["staff_username"] = $Staff["Username"];

            if ($Remember) {
                setcookie("remember_staff_username", $Username, time() + 86400 * 3, "/");
            } else {
                setcookie("remember_staff_username", "", time() - 86400 * 3, "/");
            }

            header("Location: Dashboard_staff.php");
            exit();
        }

        $LoginError = "Username or password is incorrect.";
    }
}
?>
