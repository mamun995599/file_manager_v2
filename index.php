<?php
session_start();

// Detect available drives on Windows
$drives = [];
foreach (range('C', 'Z') as $letter) {
    $drive = $letter . ':\\';
    if (is_dir($drive)) {
        $drives[$letter] = $drive;
    }
}

// If dropdown changed
if (isset($_GET['target']) && isset($drives[$_GET['target']])) {
    $_SESSION['root_path'] = $drives[$_GET['target']];
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Default to C:\ if not set
if (!isset($_SESSION['root_path'])) {
    $_SESSION['root_path'] = $drives['C'] ?? 'C:\\';
}

// Inject root path before loading TinyFileManager
$_REQUEST['root_path'] = $_SESSION['root_path'];

// Dropdown menu
echo <<<HTML
<form method="get">
  <label for="target"><strong>Select Drive:</strong></label>
  <select name="target" id="target" onchange="this.form.submit()">
HTML;

foreach ($drives as $letter => $path) {
    $selected = ($_SESSION['root_path'] === $path) ? 'selected' : '';
    echo "<option value=\"$letter\" $selected>💽 $letter: Drive</option>";
}

echo <<<HTML
  </select>
</form>
<hr>
HTML;

// Load TinyFileManager
include 'tinyfilemanager.php';
?>
