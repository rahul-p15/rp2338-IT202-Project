<?php
// Rahul Patel
// IT202 Section 002
// Phase 1 Assignment
// 02/13/2026
// rp2338@njit.edu

function getDB() {
    $host = "localhost";
    $username = "rug_user";
    $password = "RugPass123";
    $database = "rug";

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}
?>
    
    
