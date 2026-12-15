<?php
// includes/functions.php

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function displayError($errorMsg) {
    if (!empty($errorMsg)) {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
        echo $errorMsg;
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        echo "</div>";
    }
}

function displaySuccess($successMsg) {
    if (!empty($successMsg)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
        echo $successMsg;
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        echo "</div>";
    }
}
?>
