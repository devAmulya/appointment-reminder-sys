<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO appointments (client_name, contact_email, appointment_time) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $time);
    
    if ($stmt->execute()) {
        http_response_code(200);
        echo "Appointment booked successfully!";
    } else {
        http_response_code(500);
        echo "Error booking appointment.";
    }
    $stmt->close();
}
?>