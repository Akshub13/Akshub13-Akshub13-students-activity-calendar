<?php
include("connection.php");
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
}
// Get the report_id from the URL parameter
$report_id = $_GET['report_id'];

// Query to fetch the PDF BLOB data and the report name
$query = "SELECT re_report, re_name FROM report WHERE r_id = $report_id";
$result = mysqli_query($conn, $query);

// Check if the report exists
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $fileData = $row['re_report'];  // BLOB data (PDF content)
    $fileName = $row['re_name'];    // Report name (e.g., the PDF file name)

    // Optionally, set this to true if you want to force download, or false for inline viewing
    $forceDownload = false;

    // Set the appropriate headers for serving the PDF file
    header('Content-Type: application/pdf');  // Tell the browser it's a PDF

    if ($forceDownload) {
        // Force download
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
    } else {
        // Display the PDF inline in the browser
        header('Content-Disposition: inline; filename="' . $fileName . '"');
    }
    header('Content-Length: ' . strlen($fileData)); // Length of the BLOB data

    // Output the PDF BLOB data to the browser
    echo $fileData;
} else {
    echo "Report not found.";
}
?>
