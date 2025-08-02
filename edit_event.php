<?php
include("connection.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['ins'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit();
}

// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id'], $data['name'], $data['description'], $data['date'], $data['time'])) {
    $event_id = intval($data['id']);
    $name = mysqli_real_escape_string($conn, $data['name']);
    $description = mysqli_real_escape_string($conn, $data['description']);
    $date = mysqli_real_escape_string($conn, $data['date']);
    $time = mysqli_real_escape_string($conn, $data['time']);
    

    // Update the event in the database
    $update_query = "UPDATE event SET e_name = '$name',  e_desc = '$description' , e_date = '$date', e_time = '$time' WHERE e_id = $event_id";

    if (mysqli_query($conn, $update_query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error updating event: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input data.']);
}

mysqli_close($conn);
?>
