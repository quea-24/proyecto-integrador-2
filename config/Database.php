<?php
// config/Database.php
// Clase de conexión a la base de datos usando PDO (Singleton)
// MEJORA: Soporte para variables de entorno (.env / getenv)

class Database {
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct() {
        // MEJORA: Leer credenciales desde variables de entorno si están disponibles
        // Esto permite configurar sin modificar código (para producción)
        $host    = getenv('DB_HOST')    ?: 'localhost';
        $dbname  = getenv('DB_NAME')    ?: 'sistema_qdiaz';
        $user    = getenv('DB_USER')    ?: 'root';
        $pass    = getenv('DB_PASS')    ?: '';
        $charset = getenv('DB_CHARSET') ?: 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->connection = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // MEJORA: No exponer detalles del error en producción
            error_log('DB Connection error: ' . $e->getMessage());
            http_response_code(500);
            die(json_encode(['error' => 'Error de conexión a la base de datos.']));
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    private function __clone() {}
    public function __wakeup() {}
}
