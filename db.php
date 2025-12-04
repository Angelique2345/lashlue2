<?php
// includes/db.php

$DB_HOST = 'sql113.infinityfree.com';     
$DB_USER = 'if0_40560431';               
$DB_PASS = 'Tallisha123456';             
$DB_NAME = 'if0_40560431_lashluxe';       

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die('DB Connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
