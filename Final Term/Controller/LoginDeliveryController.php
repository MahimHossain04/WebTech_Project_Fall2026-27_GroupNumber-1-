<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateDeliveryLoginEmail($email)
{
    if ($email == "") {
        return "Email address is required.";
    }
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address.";
    }
    return "";
}

function validateDeliveryLoginPassword($password)
{
    if ($password == "") {
        return "Password is required.";
    }
    return "";
}

$Email = "";
$LoginMessage = "";
$LoginSuccess = false;
$EmailError = "";
$PasswordError = "";
$Remember = false;

if (isset($_COOKIE["remember_delivery_email"]) && is_string($_COOKIE["remember_delivery_email"])) {
    $Email = $_COOKIE["remember_delivery_email"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = is_string($_POST["email"] ?? null) ? strtolower(trim($_POST["email"])) : "";
    $Password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $Remember = isset($_POST["remember"]);
    $EmailError = validateDeliveryLoginEmail($Email);
    $PasswordError = validateDeliveryLoginPassword($Password);

    if ($EmailError != "") {
        $LoginMessage = $EmailError;
    } elseif ($PasswordError != "") {
        $LoginMessage = $PasswordError;
    } else {
        $db = new Database();
        $DeliveryMan = $db->loginDeliveryMan($Email, $Password);

        if (!$DeliveryMan) {
            $LoginMessage = "Email address or password is incorrect.";
        } elseif ($DeliveryMan["status"] == "pending") {
            $LoginMessage = "Your registration is waiting for admin approval.";
        } elseif ($DeliveryMan["status"] == "rejected") {
            $LoginMessage = "Your registration was rejected. Please contact the administrator.";
        } elseif ($DeliveryMan["status"] == "approved") {
            session_regenerate_id(true);
            $_SESSION["delivery_man_logged_in"] = true;
            $_SESSION["delivery_man_id"] = $DeliveryMan["id"];
            $_SESSION["delivery_man_name"] = $DeliveryMan["full_name"];
            $LoginMessage = "Login successful.";
            $LoginSuccess = true;

            // This cookie remembers only the email address. It does not sign in the user.
            $CookieOptions = [
                "expires" => time() + 86400 * 3,
                "path" => "/",
                "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                "httponly" => true,
                "samesite" => "Lax",
            ];
            if ($Remember) {
                setcookie("remember_delivery_email", $Email, $CookieOptions);
            } else {
                $CookieOptions["expires"] = time() - 86400 * 3;
                setcookie("remember_delivery_email", "", $CookieOptions);
            }
        } else {
            $LoginMessage = "Your account cannot log in at this time.";
        }
    }
}
?>