<?php
// api/delete.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, POST"); // Izinkan DELETE atau POST
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method != 'DELETE' && $method != 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Method Not Allowed']);
    exit();
}

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id) {
    // Jika ID tidak ada di URL, coba ambil dari body (untuk metode POST)
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? intval($data['id']) : null;
}

if (!$id) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Bad Request: ID is required for delete']);
    exit();
}

try {
    $sql = "DELETE FROM courses WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        http_response_code(200); // OK
        echo json_encode(['message' => 'Course deleted successfully']);
    } else {
        http_response_code(404); // Not Found
        echo json_encode(['message' => 'Course not found or already deleted']);
    }

} catch (PDOException $e) {
    // Cek error foreign key (jika course sudah ada di enrollments)
    if ($e->errorInfo[1] == 1451) {
         http_response_code(409); // Conflict
         echo json_encode(['message' => 'Conflict: Cannot delete course. It is already referenced by enrollments.']);
    } else {
        http_response_code(500); // Server Error
        echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>