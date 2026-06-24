<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db_name = "si_desa_native"; // We will create this DB in setup.php

// Attempt to connect without DB first to create it if it doesn't exist
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi ke MySQL gagal: " . $conn->connect_error);
}

// Create DB if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
$conn->select_db($db_name);

// Function to safely execute query
function executeQuery($sql) {
    global $conn;
    return $conn->query($sql);
}

// Helper to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['penduduk_id']);
}

// Helper to check if user is admin or operator
function isStaff() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'operator']);
}
?>
