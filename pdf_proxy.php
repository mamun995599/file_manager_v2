<?php
session_start();

$base_dir = $_SESSION['root_path'] ?? 'C:/';
$file = $_GET['file'] ?? '';
$full_path = realpath($base_dir . '/' . $file);

// Security check: Ensure file is inside selected base dir
if (!$full_path || strpos($full_path, realpath($base_dir)) !== 0 || !file_exists($full_path)) {
    http_response_code(404);
    echo "File not found";
    exit;
}

// Set headers for inline PDF preview
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($full_path);
