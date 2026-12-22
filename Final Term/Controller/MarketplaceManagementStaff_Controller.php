<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../View/Page/Login_Staff.php");
    exit();
}

if (empty($_SESSION["staff_logged_in"]) || !isset($_SESSION["staff_username"]) || !is_string($_SESSION["staff_username"])) {
    header("Location: Login_Staff.php");
    exit();
}

$db = new Database();
$ReportedPosts = $db->getReportedPosts();
$ExchangeRequests = $db->getExchangeRequests();
$MarketplaceLoadFailed = !is_array($ReportedPosts) || !is_array($ExchangeRequests);
if (!is_array($ReportedPosts)) {
    $ReportedPosts = [];
}
if (!is_array($ExchangeRequests)) {
    $ExchangeRequests = [];
}

$ReportedPostStatuses = ["Pending", "Reviewed", "Rejected"];
$ReportedPostActions = ["Review post", "Keep post", "Remove post"];

$ExchangeRequestStatuses = ["Pending", "Accepted", "Declined", "Completed"];
$ExchangeRequestActions = ["View request", "Contact student"];

function validateMarketplaceChoice($value, $allowedValues, $requiredMessage)
{
    if ($value == "") {
        return $requiredMessage;
    }
    if (!in_array($value, $allowedValues, true)) {
        return "Select a valid option";
    }
    return "";
}

$MarketplaceSelections = [];
$MarketplaceFormErrors = [];
$MarketplaceMessage = $_SESSION["marketplace_management_message"] ?? "";
$MarketplaceMessageClass = "marketplaceMessage";
unset($_SESSION["marketplace_management_message"]);

if ($MarketplaceLoadFailed) {
    $MarketplaceMessage = "Unable to load marketplace items from the database.";
    $MarketplaceMessageClass = "marketplaceError";
}

if (!$MarketplaceLoadFailed && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $RecordType = $_POST["record_type"] ?? "";
    $RecordId = filter_var($_POST["record_id"] ?? "", FILTER_VALIDATE_INT);
    $Command = $_POST["command"] ?? "";

    $MarketplaceRecords = [
        "reported_post" => $ReportedPosts,
        "exchange_request" => $ExchangeRequests,
    ];
    $RecordExists = false;
    if (is_string($RecordType) && isset($MarketplaceRecords[$RecordType]) && $RecordId !== false && $RecordId > 0) {
        foreach ($MarketplaceRecords[$RecordType] as $MarketplaceRecord) {
            if ((int)$MarketplaceRecord["id"] === $RecordId) {
                $RecordExists = true;
                break;
            }
        }
    }

    if (!$RecordExists) {
        $MarketplaceMessage = "Invalid marketplace item.";
        $MarketplaceMessageClass = "marketplaceError";
    } elseif ($Command === "reset") {
        if ($db->updateMarketplaceItem($RecordType, $RecordId, "", "")) {
            $_SESSION["marketplace_management_message"] = "Selections reset.";
            header("Location: Marketplace_Management_staff.php");
            exit();
        }

        $MarketplaceMessage = "Unable to reset the marketplace item.";
        $MarketplaceMessageClass = "marketplaceError";
    } elseif ($Command === "save") {
        $StatusOptions = $RecordType === "reported_post" ? $ReportedPostStatuses : $ExchangeRequestStatuses;
        $ActionOptions = $RecordType === "reported_post" ? $ReportedPostActions : $ExchangeRequestActions;
        $Status = $_POST["status"] ?? "";
        $Action = $_POST["action"] ?? "";
        $Status = is_string($Status) ? $Status : "";
        $Action = is_string($Action) ? $Action : "";

        $StatusError = validateMarketplaceChoice($Status, $StatusOptions, "Please select a status");
        $ActionError = validateMarketplaceChoice($Action, $ActionOptions, "Please select an action");
        $MarketplaceSelections[$RecordType][$RecordId] = [
            "status" => $Status,
            "action" => $Action,
        ];
        $MarketplaceFormErrors[$RecordType][$RecordId] = [
            "status" => $StatusError,
            "action" => $ActionError,
        ];

        if ($StatusError == "" && $ActionError == "") {
            if ($db->updateMarketplaceItem($RecordType, $RecordId, $Status, $Action)) {
                $_SESSION["marketplace_management_message"] = "Update saved to the database.";
                header("Location: Marketplace_Management_staff.php");
                exit();
            }

            $MarketplaceMessage = "Unable to save the marketplace update.";
            $MarketplaceMessageClass = "marketplaceError";
        }
    } else {
        $MarketplaceMessage = "Invalid marketplace action.";
        $MarketplaceMessageClass = "marketplaceError";
    }
}
?>
