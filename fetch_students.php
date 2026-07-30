<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

require_once "db.php";

$sql = "
    SELECT
        id,
        full_name,
        student_id,
        age,
        department,
        email,
        status
    FROM students
    ORDER BY id DESC
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Query failed",
        "error" => $conn->error
    ]);
    exit;
}

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

$conn->close();

echo json_encode([
    "success" => true,
    "students" => $students
]);

?>