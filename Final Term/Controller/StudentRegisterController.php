<?php
require_once __DIR__."/../Model/db.php";
$fullname = "";
$email = "";
$studentid = "";
$department = "";
$phone = "";
$location = "";
$username = "";
$password = "";
$confirm_password="";
$Gender = "";

$fullnameerror = "";
$emailerror = "";
$studentiderror = "";
$departmenterror = "";
$phoneerror = "";
$locationerror = "";
$usernameerror = "";
$passworderror = "";
$confirm_passworderror = "";

$GenderError = "";
$GenderFemaleChecked = "";
$GenderMaleChecked = "";
$GenderOtherChecked = "";

function studentValidateFullName($fullname)
{
    if($fullname == "")
        {
            return "Full Name Is Required";
        }
    return "";
}
function studentValidateEmail($email)
{
    if($email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}
function studentValidateStudentID($studentid)
{
    if($studentid == "")
        {
            return "Student ID Is Required";
        }
    return "";
}
function studentValidateDepartment($department)
{
    if($department == "")
        {
            return "Department Is Required";
        }
    return "";

}
function studentValidatePhone($phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if($phone == "")
        {
            return "Phone Number Is Required";
        }
    if(!preg_match($pattern, $phone))
        {
            return "Enter a Valid Phone Number";
        }
    return "";
}
function studentValidateLocation($location)
{
    if($location == "")
        {
            return "Location Is Required";
        }
    return "";
}
function studentValidateUsername($username)
{
    if($username == "")
        {
            return "Username Is Required";
        }
    if(strlen($username)<= 5)
        {
            return "Username Must be at least 5 characters";
        }
    return "";
}
function studentValidatePassword($password)
{
    if($password == "")
        {
            return "Password Is Required";
        }
    if(strlen($password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$password))
        {
            return "Please follow the rules";
        }
    return "";
}
function studentValidateConfirmPassword($password, $confirm_password)
{
    if($confirm_password == "")
        {
            return "Confirm Password Is Required";
        }
    if($password !== $confirm_password)
        {
            return "Passwords do not match";
        }
    return "";
}

function studentValidateGender($Gender)
{
    if (empty($Gender)) {
        return "Gender Is Required";
    }

    if ($Gender !== "Female" && $Gender !== "Male" && $Gender !== "Other") {
        return "Please select a valid Gender";
    }
    return "";
}

if(isset($_POST["checkUser"]))
    {
        $username = trim($_POST["username"] ?? "");
        $usernameerror = studentValidateUsername($username);
        if($usernameerror=="")
            {
                $db = new Database();
                if($db->studentUserExist($username, ""))
                    {
                        $usernameerror = "User Name Already Exist";
                    }
            }
        echo $usernameerror == "" ? "<span class='success'> User Name Available </span>": $usernameerror;
        exit();
        
    }
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $studentid = trim($_POST["studentid"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $Gender = trim($_POST["Gender"] ?? "");

    $fullnameerror = studentValidateFullName($fullname);
    $emailerror = studentValidateEmail($email);
    $studentiderror = studentValidateStudentID($studentid);
    $departmenterror = studentValidateDepartment($department);
    $phoneerror = studentValidatePhone($phone);
    $locationerror = studentValidateLocation($location);
    $usernameerror = studentValidateUsername($username);
    $passworderror = studentValidatePassword($password);
    $confirm_passworderror = studentValidateConfirmPassword($password, $confirm_password);
    $GenderError = studentValidateGender($Gender);

    if($fullnameerror == "" && $emailerror == "" && $studentiderror == "" && $departmenterror == "" && $phoneerror == "" && $locationerror == "" && $usernameerror == "" && $passworderror == "" && $confirm_passworderror == "" && $GenderError == "")
    {
        $db = new Database();
        if($db->studentUserExist($username, ""))
        {
            $usernameerror = "User Name Already Exist";
        }
        else if($db->studentUserExist("", $email))
        {
            $emailerror = "Email Already Exist";
        }
        else if($db->studentCreateUser($fullname, $email, $studentid, $department, $phone, $location, $username, $password, $Gender))
        {
            header("Location: StudentLogin.php");
            exit();
        }
        else{
            $usernameerror = "Registration Failed";
        }
    }
}   
?>