<?php
// api/create.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method != 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Method Not Allowed']);
    exit();
}

// Ambil data JSON mentah dari body request
$data = json_decode(file_get_contents('php://input'), true);

// Validasi data
if (empty($data['title']) || !isset($data['price'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Bad Request: Title and price are required']);
    exit();
}

try {
    $sql = "INSERT INTO courses (title, description, price, image_url) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $data['title'],
        $data['description'] ?? '', // Default ke string kosong jika tidak ada
        $data['price'],
        $data['image_url'] ?? '' // Default ke string kosong jika tidak ada
    ]);
    
    http_response_code(201); // Created
    echo json_encode(['message' => 'Course created successfully', 'id' => $db->lastInsertId()]);

} catch (PDOException $e) {
    http_response_code(500); // Server Error
    echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
}
?>