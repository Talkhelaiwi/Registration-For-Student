<?php

$host = "sql101.infinityfree.com";
$username = "if0_42533272";
$password = "";
$database = "if0_42533272_students";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>