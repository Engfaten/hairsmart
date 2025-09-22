<?php
// Start session if you need to track user data
session_start();

// Define the path to the downloads directory
$downloads_dir = 'downloads/';

// Get the filename from the URL parameter (make sure to sanitize it)
$filename = basename($_GET['file']);

// Full path to the file
$file_path = $downloads_dir . $filename;

// Check if the file exists
if (!file_exists($file_path)) {
    die("Error: File not found.");
}

// Set headers to force download
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($file_path) . "\"");
header("Content-Length: " . filesize($file_path));
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate");
header("Content-Transfer-Encoding: binary");

// Read the file and output it to the user
readfile($file_path);
exit;
