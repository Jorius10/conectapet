<?php
// db_connect.php
// Singleton simple para mysqli. Incluye $conn retrocompatible.

class Database {
    private static ?\mysqli $instance = null;

    // Configuración — cámbiala si hace falta
    private static string $host = 'localhost';
    private static string $user = 'root';
    private static string $password = '';
    private static string $dbname = 'conectapet';
    private static int $port = 3306; // si usas otro puerto, cámbialo

    // Constructor privado para evitar instanciación
    private function __construct() {}

    // Obtener la instancia mysqli
    public static function getConnection(): \mysqli {
        if (self::$instance === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new \mysqli(self::$host, self::$user, self::$password, self::$dbname, self::$port);
            if ($conn->connect_errno) {
                // Manejo simple de error (puedes loguear o mostrar mensaje distinto)
                error_log("DB connect error: " . $conn->connect_error);
                throw new \RuntimeException("Error de conexión a la base de datos.");
            }
            // Ajustes recomendados
            $conn->set_charset('utf8mb4');
            self::$instance = $conn;
        }
        return self::$instance;
    }

    // Cerrar conexión (opcional; normalmente no hace falta)
    public static function close(): void {
        if (self::$instance !== null) {
            self::$instance->close();
            self::$instance = null;
        }
    }
}

// Para mantener retrocompatibilidad con el resto de tus archivos
// (que esperan $conn), definimos $conn automáticamente al incluir este archivo.
try {
    $conn = Database::getConnection();
} catch (Throwable $e) {
    // Evita exponer detalles sensibles en producción.
    // Puedes mostrar un mensaje amigable o redirigir a una página de mantenimiento.
    http_response_code(500);
    echo "Error en la conexión. Intenta más tarde.";
    // También puedes hacer: die("Error en la conexión: " . $e->getMessage());
    exit;
}
