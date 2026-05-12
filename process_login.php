<?php

session_start();

header("Content-Type: application/json");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if (!$data) {

    echo json_encode([
        "status" => "error"
    ]);

    exit;
}

// simpan session
$_SESSION['user'] = $data;

echo json_encode([
    "status" => "success"
]);
?>