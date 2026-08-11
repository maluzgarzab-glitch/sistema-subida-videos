<?php
// Configuración de la base de datos
// Modifica estos valores según tu configuración de MySQL

define('DB_HOST', 'localhost');
define('DB_NAME', 'video_upload_system');
define('DB_USER', 'root');        // Cambiar por tu usuario de MySQL
define('DB_PASS', '');           // Cambiar por tu contraseña de MySQL

// Configuración de subida de archivos
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB

// Tipos de archivo permitidos
define('ALLOWED_VIDEO_TYPES', [
    'video/mp4',
    'video/avi',
    'video/mov',
    'video/wmv',
    'video/flv',
    'video/webm',
    'video/mkv'
]);

// Función para conectar a la base de datos
function getDatabaseConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER,
            DB_PASS
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        throw new Exception('Error de conexión a la base de datos: ' . $e->getMessage());
    }
}

// Función para crear respuesta JSON
function jsonResponse($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Content-Type');
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
?>
