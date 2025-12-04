<?php 
// Note: session_start() must be done in index.php or login.php before this include
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Lash Luxe</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        
        <div class="brand">
            <img src="images/logo.png" alt="Lash Luxe Logo" class="logo">
        </div>
        
        <button id="menu-toggle" class="mobile-menu-icon" aria-expanded="false">
            ☰
        </button>

        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="gallery.php">Gallery</a>
            <a href="booking.php">Booking</a>
            <a href="contact.php">Contact</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php endif; ?>

            <a href="https://wa.me/14734173675" target="_blank" class="btn wa-btn">WA</a>
            <a href="https://www.instagram.com/_lash_lu_xe_?igsh=ZDNlZDc0MzIxNw==" target="_blank" class="btn instagram-btn">Instagram</a>
        </nav>
    </div>
</header>
<main>
