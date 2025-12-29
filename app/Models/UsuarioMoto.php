<?php
// App/models/usuariomoto.php.
require_once __DIR__ . '/Model.php';

class UsuarioMoto extends Model {
    protected $table = 'favoritos_motos';
    // Esta tabla tiene una clave primaria compuesta, por lo que findbyid() no será útil.
    // Necesitaremos métodos específicos para buscar por usuario y moto.
    // No definimos $primarykey aquí porque la base model asume una pk simple.
    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
        // No llamamos a setprimarykey aquí para evitar confusiones, ya que es compuesta.
    }

    /* *
     * obtiene los ids de las motos favoritas para un usuario.
     * (este método ya debería existir o ser parte de la lógica previa si lo usaste para mis_motos.php)
     * @param int $userid
     * @return array ids de las motos. */
    public function getFavoriteMotoIds($userId)
    {
        $sql = "SELECT id_moto FROM {$this->table} WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing getFavoriteMotoIds statement: " . $this->db->error);
            return [];
        }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $motoIds = [];
        while ($row = $result->fetch_assoc()) {
            $motoIds[] = $row['id_moto'];
        }
        $stmt->close();
        return $motoIds;
    }

    /* *
     * obtiene los detalles completos de las motos favoritas de un usuario.
     * @param int $userid id del usuario.
     * @return array un array de objetos moto.. */
    public function getFavoriteMotosDetailsByUserId($userId)
    {
        $sql = "SELECT m.*
                FROM motocicletas m
                JOIN {$this->table} um ON m.id_moto = um.id_moto
                WHERE um.id_usuario = ?";

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing getFavoriteMotosDetailsByUserId statement: " . $this->db->error);
            return [];
        }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $motos = [];
        if ($result) {
            while ($row = $result->fetch_object()) {
                $motos[] = $row;
            }
            $result->free();
        }
        $stmt->close();
        return $motos;
    }

    // Método para verificar si un usuario ha "likeado" una moto.
    public function hasLiked($userId, $motoId) {
        $query = "SELECT COUNT(*) AS count FROM " . $this->table . " WHERE id_usuario = ? AND id_moto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $userId, $motoId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_object();
        return $result->count > 0;
    }

    // Método para agregar un "like".
    public function addLike($userId, $motoId) {
        // Primero, verificar si ya existe para evitar duplicados.
        if ($this->hasLiked($userId, $motoId)) {
            return false; // Ya le dio like.
        }

        $data = [
            'id_usuario' => $userId,
            'id_moto' => $motoId
        ];
        return $this->save($data); // Usa el método save de la clase base.
    }

    // Método para quitar un "like".
    public function removeLike($userId, $motoId) {
        $query = "DELETE FROM " . $this->table . " WHERE id_usuario = ? AND id_moto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $userId, $motoId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    // Contar likes para una moto específica.
    public function countLikesByMoto($motoId) {
        $query = "SELECT COUNT(*) AS total_likes FROM " . $this->table . " WHERE id_moto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $motoId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_object();
        return $result->total_likes;
    }
}
?>