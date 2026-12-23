<?php
require_once __DIR__ . "/../Model/db.php";

function validateDeliveryFullName($fullName)
{
    if ($fullName == "") {
        return "Full name is required.";
    }
    if (strlen($fullName) > 100 || !preg_match("/^[a-zA-Z. '-]{3,100}$/", $fullName)) {
        return "Full name must be 3-100 letters, spaces, dots, hyphens, or apostrophes.";
    }
    return "";
}

function validateDeliveryDateOfBirth($dateOfBirth)
{
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $dateOfBirth)) {
        return "Enter a valid date of birth.";
    }
    $dateParts = explode("-", $dateOfBirth);
    if (count($dateParts) != 3 || !checkdate((int)($dateParts[1] ?? 0), (int)($dateParts[2] ?? 0), (int)($dateParts[0] ?? 0))) {
        return "Enter a valid date of birth.";
    }
    if ($dateOfBirth > date("Y-m-d")) {
        return "Date of birth cannot be in the future.";
    }
    return "";
}

function validateDeliveryGender($gender)
{
    if (!in_array($gender, ["female", "male", "other", "prefer-not-to-say"], true)) {
        return "Select a valid gender.";
    }
    return "";
}

function validateDeliveryEmail($email)
{
    if ($email == "") {
        return "Email address is required.";
    }
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address of 100 characters or fewer.";
    }
    return "";
}

function validateDeliveryPhone($phone)
{
    if ($phone == "") {
        return "Phone number is required.";
    }
    if (!preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $phone)) {
        return "Enter a valid Bangladesh phone number.";
    }
    return "";
}

function validateDeliveryAddress($address)
{
    if ($address == "") {
        return "Present address is required.";
    }
    if (strlen($address) > 255) {
        return "Present address must be 255 characters or fewer.";
    }
    return "";
}

function validateDeliveryArea($deliveryArea)
{
    if (!in_array($deliveryArea, ["dhaka-south", "dhaka-north"], true)) {
        return "Select a valid delivery area.";
    }
    return "";
}

function validateDeliveryVehicleType($vehicleType)
{
    if (!in_array($vehicleType, ["bicycle", "motorcycle", "other"], true)) {
        return "Select a valid vehicle type.";
    }
    return "";
}

function validateDeliveryIdentityNumber($identityNumber)
{
    if ($identityNumber == "") {
        return "National ID or Student ID is required.";
    }
    if (strlen($identityNumber) < 5 || strlen($identityNumber) > 50 || !preg_match('/^[a-zA-Z0-9\-\/ ]+$/', $identityNumber)) {
        return "Enter a valid ID using 5-50 letters, numbers, spaces, hyphens, or slashes.";
    }
    return "";
}

function validateDeliveryPassword($password)
{
    if ($password == "") {
        return "Password is required.";
    }
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters.";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password)) {
        return "Password must include uppercase, lowercase, a number, and a symbol.";
    }
    return "";
}

function validateDeliveryConfirmPassword($password, $confirmPassword)
{
    if ($confirmPassword == "") {
        return "Confirm your password.";
    }
    if ($password != $confirmPassword) {
        return "Passwords do not match.";
    }
    return "";
}

$FormData = [
    "full_name" => "",
    "date_of_birth" => "",
    "gender" => "",
    "email" => "",
    "phone" => "",
    "address" => "",
    "delivery_area" => "",
    "vehicle_type" => "",
    "identity_number" => "",
];

$Errors = [];
$RegistrationMessage = "";
$RegistrationSuccess = false;

if (isset($_POST["checkEmail"])) {
    $PostedEmail = $_POST["email"] ?? "";
    $EmailToCheck = is_string($PostedEmail) ? strtolower(trim($PostedEmail)) : "";
    $EmailError = validateDeliveryEmail($EmailToCheck);
    if ($EmailError == "") {
        $db = new Database();
        if ($db->deliveryEmailExists($EmailToCheck)) {
            $EmailError = "This email address is already registered.";
        }
    }
    echo $EmailError == ""
        ? "Email address is available."
        : $EmailError;
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    foreach ($FormData as $FieldName => $FieldValue) {
        $PostedValue = $_POST[$FieldName] ?? "";
        $FormData[$FieldName] = is_string($PostedValue) ? trim($PostedValue) : "";
    }
    $FormData["email"] = strtolower($FormData["email"]);
    $Password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $ConfirmPassword = is_string($_POST["confirm_password"] ?? null) ? $_POST["confirm_password"] : "";

    $Errors["full_name"] = validateDeliveryFullName($FormData["full_name"]);
    $Errors["date_of_birth"] = validateDeliveryDateOfBirth($FormData["date_of_birth"]);
    $Errors["gender"] = validateDeliveryGender($FormData["gender"]);
    $Errors["email"] = validateDeliveryEmail($FormData["email"]);
    $Errors["phone"] = validateDeliveryPhone($FormData["phone"]);
    $Errors["address"] = validateDeliveryAddress($FormData["address"]);
    $Errors["delivery_area"] = validateDeliveryArea($FormData["delivery_area"]);
    $Errors["vehicle_type"] = validateDeliveryVehicleType($FormData["vehicle_type"]);
    $Errors["identity_number"] = validateDeliveryIdentityNumber($FormData["identity_number"]);
    $Errors["password"] = validateDeliveryPassword($Password);
    $Errors["confirm_password"] = validateDeliveryConfirmPassword($Password, $ConfirmPassword);
    $Errors = array_filter($Errors, function ($Error) {
        return $Error != "";
    });

    if (empty($Errors)) {
        $db = new Database();
        if ($db->deliveryEmailExists($FormData["email"])) {
            $Errors["email"] = "This email address is already registered.";
        } elseif ($db->registerDeliveryMan(
            $FormData["full_name"],
            $FormData["date_of_birth"],
            $FormData["gender"],
            $FormData["email"],
            $FormData["phone"],
            $FormData["address"],
            $FormData["delivery_area"],
            $FormData["vehicle_type"],
            $FormData["identity_number"],
            $Password
        )) {
            $RegistrationMessage = "Registration successful. You can now log in with your email and password.";
            $RegistrationSuccess = true;
            foreach ($FormData as $FieldName => $FieldValue) {
                $FormData[$FieldName] = "";
            }
        } else {
            $RegistrationMessage = "Registration failed. Please try again.";
        }
    }
}
?>