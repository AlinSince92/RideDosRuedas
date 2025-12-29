<?php
// app/Models/Usuario.php

require_once __DIR__ . '/Model.php';

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';

    public function __construct()
    {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }

    // Metodo para buscar por nombre de usuario o correo
    public function findByUsername($username)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE usuario = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_object();
    }

    public function findByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE correo = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_object();
    }

    // Método para registrar un nuevo usuario con hash de contraseña
    public function register($nombre_completo, $correo, $usuario, $contrasena_plana)
    {
        $hashed_password = password_hash($contrasena_plana, PASSWORD_DEFAULT);
        $data = [
            'nombre_completo' => $nombre_completo,
            'correo' => $correo,
            'usuario' => $usuario,
            'contrasena' => $hashed_password
        ];
        return $this->save($data);
    }

    // Método para crear nuevo usuario
    public function crearUsuario($nombre_completo, $correo, $usuario, $contrasena_hash)
    {
        $query = "INSERT INTO " . $this->table . " (nombre_completo, correo, usuario, contrasena)
              VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssss", $nombre_completo, $correo, $usuario, $contrasena_hash);

        if ($stmt->execute()) {
            return $stmt->insert_id;
        } else {
            return false;
        }
    }

    // Método para obtener todo los usuarios
    public function obtenerTodos() {
        $sql = "SELECT id_usuario, nombre_completo, correo, rol FROM usuarios";
        $stmt = $this->db->query($sql);
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

}
