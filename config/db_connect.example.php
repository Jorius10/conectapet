<?php
// db_connect.example.php
// Ejemplo de configuración para clonar el proyecto

class Database {
    private static ?\mysqli $instance = null;

    private static string $host = 'TU_HOST';       // usualmente 'localhost'
    private static string $user = 'TU_USUARIO';   // reemplaza por tu usuario
    private static string $password = 'TU_PASSWORD'; // reemplaza por tu contraseña
    private static string $dbname = 'TU_DB';      // nombre de la base de datos
    private static int $port = 3306;

    private function __construct() {}

    public static function getConnection(): \mysqli {
        if (self::$instance === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new \mysqli(self::$host, self::$user, self::$password, self::$dbname, self::$port);
            if ($conn->connect_errno) {
                error_log("DB connect error: " . $conn->connect_error);
                throw new \RuntimeException("Error de conexión a la base de datos.");
            }
            $conn->set_charset('utf8mb4');
            self::$instance = $conn;
        }
        return self::$instance;
    }

    public static function close(): void {
        if (self::$instance !== null) {
            self::$instance->close();
            self::$instance = null;
        }
    }
}

// Para compatibilidad con el resto de archivos
try {
    $conn = Database::getConnection();
} catch (Throwable $e) {
    http_response_code(500);
    echo "Error en la conexión. Configura db_connect.local.php correctamente.";
    exit;
}
