<?php
include 'db.php';

// Logic: Find appointments happening within the next 24 hours that haven't been notified yet.
$sql = "SELECT id, client_name, contact_email, appointment_time 
        FROM appointments 
        WHERE appointment_time BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 1 DAY) 
        AND is_notified = 0";

$result = $conn->query($sql);
$notifications = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Simulate sending an email notification
        $notifications[] = "Reminder sent to " . $row['client_name'] . " (" . $row['contact_email'] . ") for appointment at " . $row['appointment_time'];
        
        // Update database so they aren't notified again
        $update = $conn->query("UPDATE appointments SET is_notified = 1 WHERE id = " . $row['id']);
    }
    echo json_encode(["status" => "success", "messages" => $notifications]);
} else {
    echo json_encode(["status" => "empty", "message" => "No pending notifications for the next 24 hours."]);
}
?>