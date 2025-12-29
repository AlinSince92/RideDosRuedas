<?php
// app/Models/ComentarioMoto.php

require_once __DIR__ . '/Model.php';

class ComentarioMoto extends Model
{
    protected $table = 'comentarios_motos';
    protected $primaryKey = 'id_comentario';

    public function __construct()
    {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }

    // Obtener comentarios para una moto específica con el nombre de usuario
    public function getCommentsByMotoId($motoId)
    {
        $query = "SELECT cm.*, u.nombre_completo AS nombre_usuario, u.usuario AS nombre_usuario_login
                  FROM " . $this->table . " cm
                  JOIN usuarios u ON cm.id_usuario = u.id_usuario
                  WHERE cm.id_moto = ?
                  ORDER BY cm.fecha_creacion DESC"; // Ordenar para mostrar los más recientes primero
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $motoId);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_object()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function guardarComentario($usuarioId, $motoId, $comentario)
    {
        $sql = "INSERT INTO comentarios_motos (id_usuario, id_moto, comentario, fecha_creacion) VALUES (?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$usuarioId, $motoId, $comentario]);
    }
    
}
