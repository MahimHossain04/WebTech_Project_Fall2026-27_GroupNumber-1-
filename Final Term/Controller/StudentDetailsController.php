<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if(isset($_POST["logout"]))
{
    $_SESSION = [];                    
    session_destroy();                 
    setcookie("remember_user", "", time() - 3600, "/");
    header("Location: StudentLogin.php");
    exit();
}

if(!isset($_SESSION["loged_in"]) || !$_SESSION["loged_in"] || !isset($_SESSION["user_id"]))
{
    header("Location: StudentLogin.php");
    exit();
}

$db   = new Database();
$user = $db->studentGetUserById((int)$_SESSION["user_id"]);

if(!$user)
{
    session_unset();
    session_destroy();
    header("Location: StudentLogin.php");
    exit();
}

$fullname   = $user["name"];
$email      = $user["email"];
$studentid  = $user["student_id"];
$department = $user["department"];
$phone      = $user["phone"];
$location   = $user["location"];
$username   = $user["username"];
$Gender     = $user["gender"];
?>