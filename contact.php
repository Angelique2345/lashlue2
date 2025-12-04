<?php
// 1. Database Connection and Session Start
include 'includes/db.php';
session_start();

// 2. CHECK LOGIN PROTECTION
// Redirects the user if they are NOT logged in.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Data Sanitization and Retrieval
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Use the logged-in user's ID
    $user_id = $_SESSION['user_id']; 

    // 3. SECURE DATABASE INSERT (Prepared Statement)
    // NOTE: Ensure your 'messages' table has a 'user_id' column
    $stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    
    // 'i' for integer (user_id), 's' for strings
    $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
    
    if($stmt->execute()){
        $success = "Thanks — your message has been sent!";
    } else {
        $error = "Sorry, could not send your message. Please try again. " . $conn->error;
    }
    $stmt->close();
}

include 'includes/header.php';
?>
<div class="container" style="padding:40px 0">
    <h2>Contact Us</h2>
    <?php if($success): ?><div class="notice success" style="color:green;"><?=$success?></div><?php endif; ?>
    <?php if($error): ?><div class="notice error" style="color:red;"><?=$error?></div><?php endif; ?>
    
    <div class="card" style="max-width:700px;">
        <form method="POST">
            <div class="form-row">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Subject</label>
                <input type="text" name="subject">
            </div>
            <div class="form-row">
                <label>Message</label>
                <textarea name="message" rows="5" required></textarea>
            </div>
            <button class="btn" type="submit">Send Message</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
