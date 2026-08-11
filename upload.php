<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'video_upload_system';
$username = 'root'; // Cambiar por tu usuario de MySQL
$password = ''; // Cambiar por tu contraseña de MySQL

// Configuración de subida de archivos
$uploadDir = 'uploads/';
$maxFileSize = 100 * 1024 * 1024; // 100MB
$allowedTypes = [
    'video/mp4',
    'video/avi',
    'video/mov',
    'video/wmv',
    'video/flv',
    'video/webm',
    'video/mkv'
];

try {
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar que se recibieron los datos del formulario
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }
    
    $usuario = trim($_POST['usuario'] ?? '');
    
    // Validar que se proporcionó el usuario
    if (empty($usuario)) {
        throw new Exception('Usuario es requerido');
    }
    
    // Verificar que se subió un archivo
    if (!isset($_FILES['videoFile']) || $_FILES['videoFile']['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'El archivo es demasiado grande (límite del servidor)',
            UPLOAD_ERR_FORM_SIZE => 'El archivo es demasiado grande (límite del formulario)',
            UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
            UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'No hay directorio temporal',
            UPLOAD_ERR_CANT_WRITE => 'No se puede escribir al disco',
            UPLOAD_ERR_EXTENSION => 'Subida detenida por extensión'
        ];
        
        $error = $_FILES['videoFile']['error'] ?? UPLOAD_ERR_NO_FILE;
        throw new Exception($errorMessages[$error] ?? 'Error desconocido en la subida');
    }
    
    $file = $_FILES['videoFile'];
    
    // Verificar el tamaño del archivo
    if ($file['size'] > $maxFileSize) {
        throw new Exception('El archivo es demasiado grande. Máximo permitido: ' . ($maxFileSize / 1024 / 1024) . 'MB');
    }
    
    // Verificar el tipo de archivo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        throw new Exception('Tipo de archivo no permitido. Solo se permiten archivos de video.');
    }
    
    // Crear directorio de subidas si no existe
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio de subidas');
        }
    }
    
    // Generar nombre único para el archivo
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = $usuario . '_' . time() . '_' . uniqid() . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    
    // Mover el archivo subido
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        throw new Exception('No se pudo mover el archivo subido');
    }
    
    // Obtener información del archivo
    $originalName = $file['name'];
    $contentType = $mimeType;
    
    // Insertar información en la base de datos
    $stmt = $pdo->prepare("
        INSERT INTO videos (usuario, path_video, nombre_video, type, content_type) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $usuario,
        $filePath,
        $originalName,
        $extension,
        $contentType
    ]);
    
    // Respuesta exitosa
    $response = [
        'success' => true,
        'message' => 'Video subido exitosamente',
        'data' => [
            'usuario' => $usuario,
            'nombre_archivo' => $originalName,
            'ruta_guardada' => $filePath,
            'tipo' => $extension,
            'content_type' => $contentType,
            'tamaño' => $file['size']
        ]
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    // Error de base de datos
    $response = [
        'success' => false,
        'message' => 'Error de conexión a la base de datos: ' . $e->getMessage()
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Error general
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
}
?>
