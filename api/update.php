<?php
// api/update.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, POST"); // Izinkan PUT atau POST
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method != 'PUT' && $method != 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Method Not Allowed']);
    exit();
}

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Bad Request: ID is required for update']);
    exit();
}

// Ambil data JSON dari body
$data = json_decode(file_get_contents('php://input'), true);

try {
    // Cek dulu apakah course-nya ada
    $cek_sql = "SELECT * FROM courses WHERE id = ?";
    $cek_stmt = $db->prepare($cek_sql);
    $cek_stmt->execute([$id]);
    if ($cek_stmt->rowCount() == 0) {
         http_response_code(404); // Not Found
         echo json_encode(['message' => 'Course not found']);
         exit();
    }

    // Jika ada, update
    // Pastikan semua field ada di $data
    if (empty($data['title']) || !isset($data['price']) || !isset($data['description']) || !isset($data['image_url'])) {
        http_response_code(400); // Bad Request
        echo json_encode(['message' => 'Bad Request: All fields are required for update']);
        exit();
    }

    $sql = "UPDATE courses SET title = ?, description = ?, price = ?, image_url = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $data['title'],
        $data['description'],
        $data['price'],
        $data['image_url'],
        $id
    ]);

    http_response_code(200); // OK
    echo json_encode(['message' => 'Course updated successfully']);

} catch (PDOException $e) {
    http_response_code(500); // Server Error
    echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
}
?>