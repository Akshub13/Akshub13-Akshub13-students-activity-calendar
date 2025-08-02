<?php
// Include database connection
include("connection.php");

session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
    exit(); // Ensure the script stops executing after redirect
}

$i_id = $_SESSION['ins'];  // Get institute ID from session

// Prepare SQL query to fetch events for the specific institute
$query = "SELECT * FROM event WHERE i_id = $i_id";

// Execute the query
$result = mysqli_query($conn, $query);

// Check if the query was successful
if (!$result) {
    die("Error executing query: " . mysqli_error($conn));  // Print error if query fails
}

$events = [];
// Loop through the results and create an array of events
while ($row = mysqli_fetch_assoc($result)) {
    // Combine e_date and e_time into a single string in ISO 8601 format (YYYY-MM-DDTHH:MM:SS)
    $event_start = $row['e_date'] . 'T' . $row['e_time'];

    // Add event to the events array
    $events[] = [
        'title' => $row['e_name'],  // Event name
        'start' => $event_start,     // Event start (formatted as ISO 8601)
        'description' => $row['e_desc'], // Event description
        'id' => $row['e_id'],  // Event ID for reference
    ];
}

// Return events as a JSON response to FullCalendar
echo json_encode($events);

// Close the database connection
mysqli_close($conn);
?>
