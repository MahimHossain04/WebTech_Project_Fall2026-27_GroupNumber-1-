<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["loged_in"]) || !$_SESSION["loged_in"] || !isset($_SESSION["user_id"]))
{
    header("Location: StudentLogin.php");
    exit();
}

$oldPassword      = "";
$newPassword      = "";
$confirmPassword  = "";
$oldPasswordError = "";
$newPasswordError = "";
$confirmError     = "";
$Message          = "";

function studentValidateNewPassword($password)
{
    if($password == "")
        return "New Password Is Required";
    if(strlen($password) < 8)
        return "Password Must be at least 8 characters";
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password))
        return "Must contain uppercase, lowercase, number and special character";
    return "";
}

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $oldPassword     = $_POST["old_password"]     ?? "";
    $newPassword     = $_POST["new_password"]     ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if($oldPassword == ""){
        $oldPasswordError = "Current Password Is Required";
    }

    $newPasswordError = studentValidateNewPassword($newPassword);

    if($confirmPassword == ""){
        $confirmError = "Confirm Password Is Required";
    }   
    else if($newPassword !== $confirmPassword){
        $confirmError = "Passwords do not match";
    }

    if($oldPasswordError == "" && $newPasswordError == "" && $confirmError == "")
    {
        $db   = new Database();
        $hash = $db->studentGetPasswordById((int)$_SESSION["user_id"]);

        if(!$hash || !password_verify($oldPassword, $hash))
        {
            $oldPasswordError = "Current Password is incorrect";
        }
        else if($oldPassword === $newPassword)
        {
            $newPasswordError = "New Password must be different from the current one";
        }
        else if($db->studentUpdatePassword((int)$_SESSION["user_id"], $newPassword))
        {
            session_regenerate_id(true);
            header("Location: StudentDetails.php");
            exit();
        }
        else
        {
            $Message = "Password update failed. Please try again.";
        }
    }
}
?>