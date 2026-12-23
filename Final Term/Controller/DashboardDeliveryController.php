<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (empty($_SESSION["delivery_man_logged_in"]) || empty($_SESSION["delivery_man_id"])) {
    header("Location: Login_Delivery.php");
    exit();
}

$DeliveryManId = (int) $_SESSION["delivery_man_id"];
$DashboardError = "";
$DashboardStats = false;
$AssignedDeliveries = false;

$db = new Database();
$DashboardStats = $db->getDeliveryDashboardStats($DeliveryManId);
$AssignedDeliveries = $db->getDeliveryManDeliveries($DeliveryManId);

if ($DashboardStats === false || $AssignedDeliveries === false) {
    $DashboardError = "Unable to load dashboard information. Please try again.";
}
?>
