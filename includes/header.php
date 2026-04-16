<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkSync - Smart Parking Management</title>
    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar animate-fade-in">
    <div class="brand">
        <i class="fa-solid fa-car-side"></i>
        <span>ParkSync</span>
    </div>
    <ul class="nav-links">
        <li><a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="entry.php" class="<?= ($current_page == 'entry.php') ? 'active' : '' ?>">Vehicle Entry</a></li>
        <li><a href="exit.php" class="<?= ($current_page == 'exit.php') ? 'active' : '' ?>">Vehicle Exit</a></li>
        <li><a href="history.php" class="<?= ($current_page == 'history.php') ? 'active' : '' ?>">History</a></li>
    </ul>
</nav>

<div class="container">
    <?php
    // Display session messages (success or error)
    if (isset($_SESSION['success_msg'])) {
        echo '<div class="alert alert-success animate-fade-in"><i class="fa-solid fa-check-circle"></i> ' . $_SESSION['success_msg'] . '</div>';
        unset($_SESSION['success_msg']);
    }
    if (isset($_SESSION['error_msg'])) {
        echo '<div class="alert alert-danger animate-fade-in"><i class="fa-solid fa-triangle-exclamation"></i> ' . $_SESSION['error_msg'] . '</div>';
        unset($_SESSION['error_msg']);
    }
    ?>
