<?php
if (isset($_GET['file'])) {
    $file = $_GET['file'];

    $command = "echo Processing file: " . $file;

    echo "<pre>";
    system($command);
    echo "</pre>";
} else {
    echo "Enter a filename in the URL using ?file=";
}
?>
