<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$message = $data['message'] ?? '';

if (empty($name) || empty($email)) {
    echo json_encode([
        "message" => "Name and email are required"
    ]);
} else {
    echo json_encode([
        "message" => "Thank you $name! Your message has been received."
    ]);
}
?>