<?php

header("Content-Type: application/json");

require_once "db.php";

$response = [
    "success" => false,
    "message" => "Unable to update status."
];

$id = intval($_POST["id"] ?? 0);

if ($id <= 0) {
    echo json_encode($response);
    exit;
}

$sql = "
UPDATE students
SET status = CASE
    WHEN status = 0 THEN 1
    ELSE 0
END
WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["message"] = "Status updated.";
}

$stmt->close();
$conn->close();

echo json_encode($response);

?>