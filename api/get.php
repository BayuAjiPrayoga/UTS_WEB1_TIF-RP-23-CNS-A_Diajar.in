<?php
include 'koneksi.php';
// api/get.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");



$method = $_SERVER['REQUEST_METHOD'];

if ($method != 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Method Not Allowed']);
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

try {
    if ($id) {
        // Ambil satu course by ID
        $sql = "SELECT * FROM courses WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($course) {
            http_response_code(200); // OK
            echo json_encode($course);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(['message' => 'Course not found']);
        }
    } else {
        // Ambil semua course
        $sql = "SELECT * FROM courses";
        $stmt = $db->query($sql);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200); // OK
        echo json_encode($courses);
    }
} catch (PDOException $e) {
    http_response_code(500); // Server Error
    echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
}
?>