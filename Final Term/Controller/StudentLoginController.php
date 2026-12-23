<?php
require_once __DIR__."/../Model/db.php";
session_start();
$username = "";
$password = "";
$usernameerror = "";
$passworderror = "";
$Message = "";
$Remember= false;
if(isset($_COOKIE["remember_user"]))
    {
        $username = $_COOKIE["remember_user"];
        $Remember = true;
    }
function studentValidateUsername($username) {
    if ($username == "") {
        return "Username is required.";
    }
    return "";
}
function studentValidatePassword($password) {
    if ($password == "") {
        return "Password is required.";
    }
    return "";
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $usernameerror = studentValidateUsername($username);
    $passworderror = studentValidatePassword($password);
    if($usernameerror == "" && $passworderror == "") 
        {
            $db = new Database();
            $User = $db->studentLoginUser($username, $password);
                
            if($User)
                {

                session_regenerate_id(true);
                $_SESSION ["loged_in"] = true;
                $_SESSION["username"] = $username;
                $_SESSION["user_id"]  = (int)$User["id"];
                
                $Message = "Logged In Successfully";
                
                if($Remember)
                    {
                        setcookie("remember_user", $username, time() + 86400 * 3, "/");
                    }
                else{
                    setcookie("remember_user", "", time() - 86400 * 3, "/");
                }
                header("Location: Marketplace.php");
                exit();
            }
            else{
                $Message = "Login Not Okay";
            }
    }
}
?>