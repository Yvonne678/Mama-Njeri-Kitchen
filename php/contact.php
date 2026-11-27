<?php
require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    $sql = "INSERT INTO messages (name, email, message)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        header("Location: ../html/contact-success.html");
        exit();
    } else {
        echo "Error sending message: " . $stmt->error;
    }

    $stmt->close();

} else {
    echo "Please submit the contact form.";
}

$conn->close();
?>
