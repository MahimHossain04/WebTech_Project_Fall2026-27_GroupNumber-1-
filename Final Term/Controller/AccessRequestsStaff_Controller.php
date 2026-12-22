<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../View/Page/Login_Staff.php");
    exit();
}

if (
    empty($_SESSION["staff_logged_in"]) ||!isset($_SESSION["staff_username"]) ||!is_string($_SESSION["staff_username"])
) {
    header("Location: Login_Staff.php");
    exit();
}

$AccessRequestTypes = [
    "new-account" => "New staff account",
    "permission-change" => "Permission change",
    "deactivation" => "Deactivate staff account",
];

$StaffUsername = $_SESSION["staff_username"];
$db = new Database();

$RequestType = "";
$StaffIdentifier = "";
$RequestReason = "";
$RequestErrors = [
    "type" => "",
    "staff" => "",
    "reason" => "",
];
$AccessMessage = $_SESSION["staff_access_message"] ?? "";
$AccessMessageClass = "formSuccessMessage";
unset($_SESSION["staff_access_message"]);

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Command = $_POST["command"] ?? "";

    if ($Command === "reset") {
        $_SESSION["staff_access_message"] = "Form reset.";
        header("Location: Access_Requests_staff.php");
        exit();
    }

    if ($Command === "submit") {
        $RequestType = $_POST["request_type"] ?? "";
        $StaffIdentifier = $_POST["staff_identifier"] ?? "";
        $RequestReason = $_POST["reason"] ?? "";
        $RequestType = is_string($RequestType) ? $RequestType : "";
        $StaffIdentifier = is_string($StaffIdentifier) ? trim($StaffIdentifier) : "";
        $RequestReason = is_string($RequestReason) ? trim($RequestReason) : "";

        if ($RequestType == "") {
            $RequestErrors["type"] = "Please select a request type.";
        } elseif (!isset($AccessRequestTypes[$RequestType])) {
            $RequestErrors["type"] = "Select a valid request type.";
        }

        if ($StaffIdentifier == "") {
            $RequestErrors["staff"] = "Please enter the staff name or work email.";
        }

        if ($RequestReason == "") {
            $RequestErrors["reason"] = "Please enter a reason for the request.";
        }

        if ($RequestErrors["type"] == "" && $RequestErrors["staff"] == "" && $RequestErrors["reason"] == "") {
            if ($db->createAccessRequest($StaffUsername, $RequestType, $StaffIdentifier, $RequestReason)) {
                $_SESSION["staff_access_message"] = "Request submitted for Admin approval.";
                header("Location: Access_Requests_staff.php");
                exit();
            }

            $AccessMessage = "Unable to submit the request. Please try again.";
            $AccessMessageClass = "formErrorMessage";
        }
    } else {
        $AccessMessage = "Invalid request action.";
        $AccessMessageClass = "formErrorMessage";
    }
}
?>
