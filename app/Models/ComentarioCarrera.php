<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// App/models/comentariocarrera.php.
require_once __DIR__ . '/Model.php';

class ComentarioCarrera extends Model
{
    protected $table = 'comentarios_carreras';
    protected $primaryKey = 'id_comentario';

    /* *
     * obtener comentarios para una carrera específica, incluyendo el nombre del usuario.. */
    public function getCommentsByCarreraId($carreraId)
    {
        $sql = "SELECT c.*, u.nombre_completo, u.usuario AS nombre_usuario_login 
                FROM {$this->table} c 
                JOIN usuarios u ON c.id_usuario = u.id_usuario 
                WHERE c.id_carrera = ? 
                ORDER BY c.fecha DESC";

        $stmt = $this->db->prepare($sql);

        if ($stmt === false) {
            error_log("Error preparing statement: " . $this->db->error);
            return [];
        }

        $stmt->bind_param("i", $carreraId);

        if (!$stmt->execute()) {
            error_log("Error executing statement: " . $stmt->error);
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();
        $comentarios = [];

        if ($result) {
            while ($row = $result->fetch_object()) {
                $comentarios[] = $row;
            }
            $result->free();
        }

        $stmt->close();
        return $comentarios;
    }

    /* *
     * guardar un nuevo comentario en la base de datos.. */
    public function save($data)
    {
        $fields = ['id_carrera', 'id_usuario', 'comentario'];
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $columns = implode(', ', $fields);

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);

        if ($stmt === false) {
            error_log("Error preparing save statement: " . $this->db->error);
            return false;
        }

        $types = 'iis'; // Id_carrera (int), id_usuario (int), comentario (string).
        $values = [];
        foreach ($fields as $field) {
            $values[] = $data[$field] ?? null;
        }

        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            $insertId = $stmt->insert_id;
            $stmt->close();
            return $insertId;
        } else {
            error_log("Error executing save statement: " . $stmt->error);
            $stmt->close();
            return false;
        }
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM comentarios_carreras";
        $stmt = $this->db->query($sql);
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM comentarios_carreras WHERE id_carrera = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    public function insertarComentario($id_usuario, $id_carrera, $comentario) {
    $sql = "INSERT INTO comentarios_carreras (id_usuario, id_carrera, comentario, fecha) VALUES (?, ?, ?, NOW())";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$id_usuario, $id_carrera, $comentario]);
    }

}

