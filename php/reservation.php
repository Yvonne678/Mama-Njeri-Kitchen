<?php
require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $reservation_date = $_POST["date"];
    $reservation_time = $_POST["time"];
    $guests = (int) $_POST["guests"];
    $message = trim($_POST["message"]);

    $sql = "INSERT INTO reservations 
            (full_name, phone, email, reservation_date, reservation_time, guests, message)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssis",
        $full_name,
        $phone,
        $email,
        $reservation_date,
        $reservation_time,
        $guests,
        $message
    );

  if ($stmt->execute()) {
    header("Location: ../html/success.html");
    exit();
} else {
    echo "Error submitting reservation: " . $stmt->error;
}

    $stmt->close();

} else {
    echo "Please submit the reservation form.";
}

$conn->close();
?>