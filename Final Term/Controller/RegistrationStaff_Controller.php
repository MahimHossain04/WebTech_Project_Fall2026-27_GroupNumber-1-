<?php
require_once __DIR__ . "/../Model/db.php";

function validateStaffName($name)
{
    if ($name == "") {
        return "Name Is Required";
    }
    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $name)) {
        return "Name Must be 3-50 letters (Space and dot will be allowed)";
    }
    return "";
}

function validateStaffUsername($username)
{
    if ($username == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $username)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validateStaffPhone($phone)
{
    if ($phone == "") {
        return "Phone Is Required";
    }
    if (!preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $phone)) {
        return "Enter a Valid Phone Number";
    }
    return "";
}

function validateStaffEmail($email)
{
    if ($email == "") {
        return "Email Is Required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50) {
        return "Enter a Valid Email Address (maximum 50 characters)";
    }
    return "";
}

function validateStaffGender($gender)
{
    if (!in_array($gender, ["female", "male", "other", "prefer-not-to-say"], true)) {
        return "Select a Gender";
    }
    return "";
}

function validateStaffSupportAreas($supportAreas)
{
    if (empty($supportAreas)) {
        return "Select at least one Support Area";
    }
    return "";
}

function validateStaffPassword($password)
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

function validateStaffConfirmPassword($password, $confirmPassword)
{
    if ($confirmPassword == "") {
        return "Confirm Your Password";
    }
    if ($password != $confirmPassword) {
        return "Passwords Do Not Match";
    }
    return "";
}

$FirstName = "";
$LastName = "";
$Username = "";
$WorkEmail = "";
$Phone = "";
$Gender = "";
$SupportAreas = [];
$Password = "";
$ConfirmPassword = "";

$FirstNameError = "";
$LastNameError = "";
$UsernameError = "";
$WorkEmailError = "";
$PhoneError = "";
$GenderError = "";
$SupportAreasError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$RegistrationError = "";

if (isset($_POST["checkUser"])) {
    $Username = trim($_POST["username"] ?? "");
    $UsernameError = validateStaffUsername($Username);

    if ($UsernameError == "") {
        $db = new Database();
        if ($db->userExist($Username)) {
            $UsernameError = "User Name Already Exist";
        }
    }

    echo $UsernameError == ""
        ? "<span class='success' style='color: #15803d;'>User Name Available</span>"
        : $UsernameError;
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $FirstName = trim($_POST["first_name"] ?? "");
    $LastName = trim($_POST["last_name"] ?? "");
    $Username = trim($_POST["username"] ?? "");
    $WorkEmail = strtolower(trim($_POST["work_email"] ?? ""));
    $Phone = trim($_POST["phone"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirm_password"] ?? "";

    $AllowedSupportAreas = ["customer-complaints","listing-review","delivery-support","general-support",];
    $PostedSupportAreas = $_POST["support_areas"] ?? [];
    if (is_array($PostedSupportAreas)) {
        $PostedSupportAreaValues = array_values($PostedSupportAreas);
        for ($areaIndex = 0; $areaIndex < count($PostedSupportAreaValues); $areaIndex++) {
            $area = $PostedSupportAreaValues[$areaIndex];
            if (is_string($area) && in_array($area, $AllowedSupportAreas, true)) {
                $SupportAreas[] = $area;
            }
        }
    }

    $FirstNameError = validateStaffName($FirstName);
    $LastNameError = validateStaffName($LastName);
    $UsernameError = validateStaffUsername($Username);
    $WorkEmailError = validateStaffEmail($WorkEmail);
    $PhoneError = validateStaffPhone($Phone);
    $GenderError = validateStaffGender($Gender);
    $SupportAreasError = validateStaffSupportAreas($SupportAreas);
    $PasswordError = validateStaffPassword($Password);
    $ConfirmPasswordError = validateStaffConfirmPassword($Password, $ConfirmPassword);

    if ($FirstNameError == "" && $LastNameError == "" && $UsernameError == "" && $WorkEmailError == "" && $PhoneError == "" && $GenderError == "" && $SupportAreasError == "" && $PasswordError == "" && $ConfirmPasswordError == "") {
        $db = new Database();
        if ($db->userExist($Username)) {
            $UsernameError = "User Name Already Exist";
        } elseif ($db->createUser($FirstName,$LastName,$Username,$WorkEmail,$Phone,$Gender,$SupportAreas,$Password)) {
            header("Location: Login_Staff.php");
            exit();
        } else {
            $RegistrationError = "Registration Failed";
        }
    }
}
?>
