<?php
// app/Core/Database.php

class Database {
    private static $instance = null;
    private $connection;
    private $config;

    // Constructor privado para asegurar que solo haya una instancia (Singleton Pattern)
    private function __construct() {
        // Cargar la configuración de la base de datos
        $this->config = require __DIR__ . '/../../config/config.php';

        try {
            $this->connection = new mysqli(
                $this->config['host'],
                $this->config['username'],
                $this->config['password'],
                $this->config['database']
            );

            // Verificar la conexión
            if ($this->connection->connect_error) {
                throw new Exception("Error de conexión a la base de datos: " . $this->connection->connect_error);
            }

            // Establecer el charset
            if (!$this->connection->set_charset($this->config['charset'])) {
                throw new Exception("Error al establecer el charset: " . $this->connection->error);
            }

        } catch (Exception $e) {
            die("Error crítico de la base de datos: " . $e->getMessage());
        }
    }

    // Método para obtener la única instancia de la clase Database
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Método para obtener la conexión mysqli
    public function getConnection() {
        return $this->connection;
    }

    // Método para cerrar la conexión
    public function closeConnection() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    // Evitar la clonación de la instancia
    private function __clone() {}
    // Evitar la deserialización de la instancia
    public function __wakeup() {}
}

?>