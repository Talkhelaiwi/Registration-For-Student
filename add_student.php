<?php

header("Content-Type: application/json");

require_once "db.php";

$response = [
    "success" => false,
    "message" => "Could not add student."
];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $response["message"] = "Invalid request.";
    echo json_encode($response);
    exit;
}

$fullName = trim($_POST["full_name"] ?? "");
$studentId = trim($_POST["student_id"] ?? "");
$age = intval($_POST["age"] ?? 0);
$department = trim($_POST["department"] ?? "");
$email = trim($_POST["email"] ?? "");

if (
    $fullName === "" ||
    $studentId === "" ||
    $age <= 0 ||
    $department === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $response["message"] = "Please enter valid student information.";
    echo json_encode($response);
    exit;
}

$sql = "
    INSERT INTO students
    (
        full_name,
        student_id,
        age,
        department,
        email,
        status
    )
    VALUES (?, ?, ?, ?, ?, 0)
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $response["message"] = "Database request failed.";
    echo json_encode($response);
    exit;
}

$stmt->bind_param(
    "ssiss",
    $fullName,
    $studentId,
    $age,
    $department,
    $email
);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["message"] = "Student added successfully.";
} else {
    $response["message"] = "Could not save student.";
}

$stmt->close();
$conn->close();

echo json_encode($response);

?>