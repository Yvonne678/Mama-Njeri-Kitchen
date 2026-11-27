<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit();
}
require_once "../php/db_connect.php";

$reservations = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");
$messages = $conn->query("SELECT * FROM messages ORDER BY submitted_at DESC");

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mama Njeri's Kitchen | Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f1e8;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        h1 {
            color: #6f4e37;
            text-align: center;
        }

        h2 {
            color: #6f4e37;
            margin-top: 40px;
        }

        .dashboard {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #6f4e37;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f5ef;
        }

        .empty {
            padding: 20px;
            color: #777;
        }
        .logout-button {
             display: inline-block;
             padding: 10px 20px;
             background: #6f4e37;
             color: white;
             text-decoration: none;
             border-radius: 5px;
             margin-bottom: 20px;
        }
        .logout-button:hover {
             background: #543a29;
        }
        .delete-button {
             background: #b83232;
             color: white;
             border: none;
             padding: 8px 14px;
             border-radius: 5px;
             cursor: pointer;
        }

        .delete-button:hover {
            background: #8f2525;
        }
    </style>
</head>

<body>
    <a href="logout.php" class="logout-button">Logout</a>

    <h1>Mama Njeri's Kitchen</h1>
    <p style="text-align:center;">Admin Dashboard</p>

    <div class="dashboard">
        <h2>Table Reservations</h2>

        <?php if ($reservations && $reservations->num_rows > 0): ?>

        <table>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>Guests</th>
                <th>Special Requests</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $reservations->fetch_assoc()): ?>
            <tr>
                <td><?= clean($row['full_name']) ?></td>
                <td><?= clean($row['phone']) ?></td>
                <td><?= clean($row['email']) ?></td>
                <td><?= clean($row['reservation_date']) ?></td>
                <td><?= clean($row['reservation_time']) ?></td>
                <td><?= clean($row['guests']) ?></td>
                <td><?= clean($row['message']) ?></td>
                <td>
                    <form action="delete.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this reservation?');">

                          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                          <input type="hidden" name="type" value="reservation">

                          <button type="submit" class="delete-button">Delete</button>
            </form>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>

        <?php else: ?>
            <p class="empty">No reservations found.</p>
        <?php endif; ?>
    </div>

    <div class="dashboard">
        <h2>Customer Messages</h2>

        <?php if ($messages && $messages->num_rows > 0): ?>

        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date Received</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $messages->fetch_assoc()): ?>
            <tr>
                <td><?= clean($row['name']) ?></td>
                <td><?= clean($row['email']) ?></td>
                <td><?= clean($row['message']) ?></td>
                <td><?= clean($row['submitted_at']) ?></td>
                 <td>
                    <form action="delete.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this message?');">
                          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                          <input type="hidden" name="type" value="message">
                          <button type="submit" class="delete-button">Delete</button>
            </form> 
                 </td>               
            </tr>
            <?php endwhile; ?>

        </table>

        <?php else: ?>
            <p class="empty">No messages found.</p>
        <?php endif; ?>
    </div>

</body>
</html>