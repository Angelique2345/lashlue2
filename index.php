<?php
// 1. Start the session - MUST be the first thing called.
session_start();

// 2. CHECK LOGIN STATUS
// If the 'user_id' session variable is NOT set, the user is NOT logged in.
if (!isset($_SESSION['user_id'])) {
    // Redirect them to the login page
    header('Location: login.php');
    exit(); // Crucial: Stop script execution after redirect
}

// If the script reaches this point, the user is logged in.
include 'includes/header.php'; 
?>
<div class="container hero">
  <div class="hero-card card">
    <h1>Welcome to Lash Luxe</h1>
    <p>Premium lash extensions · professional styling · luxurious experience</p>
    <p><a href="services.php" class="btn">View Services</a></p>
  </div>
  <div>
    <img src="images/gallery5.jpg" alt="Lashes" style="max-width:360px;border-radius:14px;">
  </div>
</div>

<section class="container" style="padding:36px 0">
  <h2>Popular Services</h2>
  <div class="services-grid">
    <div class="card">
      <h3>Classic Lashes</h3>
      <p>Natural look, perfect for everyday glamour.</p>
      <p><strong>$50</strong></p>
    </div>
    <div class="card">
      <h3>Volume Lashes</h3>
      <p>Fuller, dramatic lash fans for a bold statement.</p>
      <p><strong>$80</strong></p>
    </div>
    <div class="card">
      <h3>Lash Lift</h3>
      <p>Lift and curl your natural lashes for weeks.</p>
      <p><strong>$40</strong></p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
