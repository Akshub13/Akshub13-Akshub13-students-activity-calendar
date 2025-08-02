<?php
include("connection.php");
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
}

// Decode incoming JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['name'], $data['description'], $data['date'], $data['time'])) {
    $name = mysqli_real_escape_string($conn, $data['name']);
    $description = mysqli_real_escape_string($conn, $data['description']);
    $date = mysqli_real_escape_string($conn, $data['date']);
    $time = mysqli_real_escape_string($conn, $data['time']);

    // Ensure time is in 'HH:MM:SS' format
    if (strlen($time) == 5) {
        $time = $time . ":00"; // Add seconds to time
    }

    $start_date = date('Y-m-d', strtotime($date));  // Format date
    $start_time = date('H:i:s', strtotime($time));  // Format time

    // Get institute ID from session
    $i_id = $_SESSION['ins'];

    // Insert event into database
    $sql = "INSERT INTO event (e_name, e_desc, e_date, e_time, i_id) VALUES ('$name', '$description', '$start_date', '$start_time', '$i_id')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
}
?>
