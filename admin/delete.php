<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit();
}

require_once "../php/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $type = $_POST["type"] ?? "";

    if ($id && $id > 0) {

        if ($type === "reservation") {
            $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
        } elseif ($type === "message") {
            $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
        } else {
            die("Invalid record type.");
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: dashboard.php");
exit();
?>
