<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Error Handling (ስህተቶችን መደበቅ እና መመዝገብ)
ini_set('display_errors', 0); // ለተጠቃሚ ስህተት አታሳይ
ini_set('log_errors', 1);    // ስህተቶችን መዝግብ
ini_set('error_log', 'sys_errors.log'); // በዝህ ፋይል ላይ ይመዘገባሉ

$host = 'localhost';
$dbname = 'Library_managment_systems';
$username = 'root'; 
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("ይቅርታ፣ በሲስተሙ ላይ ችግር አጋጥሟል። ቆይተው ይሞክሩ።"); 
}


?>