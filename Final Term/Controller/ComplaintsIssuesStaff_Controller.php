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

$db = new Database();
$Complaints = $db->getComplaintRequests();
$ComplaintLoadFailed = !is_array($Complaints);
if ($ComplaintLoadFailed) {
    $Complaints = [];
}

$ComplaintStatuses = [
    "open" => "Open",
    "in_progress" => "In Progress",
    "resolved" => "Resolved",
];
$ComplaintActions = ["Review complaint", "Contact student", "Close complaint"];

function validateComplaintOption($value, $allowedValues, $message)
{
    if ($value == "") {
        return $message;
    }
    if (!in_array($value, $allowedValues, true)) {
        return "Select a valid option";
    }
    return "";
}

$ComplaintSelections = [];
$ComplaintErrors = [];
$ComplaintMessage = $_SESSION["complaint_management_message"] ?? "";
$ComplaintMessageClass = "formSuccessMessage";
unset($_SESSION["complaint_management_message"]);

if ($ComplaintLoadFailed) {
    $ComplaintMessage = "Unable to load complaints from the database.";
    $ComplaintMessageClass = "formErrorMessage";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $ComplaintId = filter_var($_POST["complaint_id"] ?? "", FILTER_VALIDATE_INT);
    $Command = $_POST["command"] ?? "";
    $ComplaintExists = false;
    for ($index = 0; $index < count($Complaints); $index++) {
        if ((int)$Complaints[$index]["id"] === $ComplaintId) {
            $ComplaintExists = true;
            break;
        }
    }

    if ($ComplaintLoadFailed || $ComplaintId === false || $ComplaintId < 1 || !$ComplaintExists) {
        $ComplaintMessage = "Invalid complaint.";
        $ComplaintMessageClass = "formErrorMessage";
    } elseif ($Command === "reset") {
        $_SESSION["complaint_management_message"] = "No changes were saved.";
        header("Location: Complaints_Issues_staff.php");
        exit();
    } elseif ($Command === "save") {
        $Status = $_POST["status"] ?? "";
        $Action = $_POST["action"] ?? "";
        $Status = is_string($Status) ? $Status : "";
        $Action = is_string($Action) ? $Action : "";

        $StatusError = validateComplaintOption($Status, array_keys($ComplaintStatuses), "Please select a status");
        $ActionError = validateComplaintOption($Action, $ComplaintActions, "Please select an action");
        $ComplaintSelections[$ComplaintId] = [
            "status" => $Status,
            "action" => $Action,
        ];
        $ComplaintErrors[$ComplaintId] = [
            "status" => $StatusError,
            "action" => $ActionError,
        ];

        if ($StatusError == "" && $ActionError == "") {
            if ($db->updateComplaintStatus($ComplaintId, $Status)) {
                $_SESSION["complaint_management_message"] = "Complaint status updated in the database.";
                header("Location: Complaints_Issues_staff.php");
                exit();
            }

            $ComplaintMessage = "Unable to save the complaint status. Please try again.";
            $ComplaintMessageClass = "formErrorMessage";
        }
    } else {
        $ComplaintMessage = "Invalid complaint action.";
        $ComplaintMessageClass = "formErrorMessage";
    }
}
?>
