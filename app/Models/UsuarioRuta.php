<?php
// App/models/usuarioruta.php.
require_once __DIR__ . '/Model.php';

class UsuarioRuta extends Model
{
    protected $table = 'favoritos_rutas'; // Asegúrate de que este sea el nombre correcto de tu tabla de unión.
    protected $primaryKey = ['id_usuario', 'id_ruta']; // Clave primaria compuesta.
    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }

     /* *
     * obtiene los detalles completos de las rutas favoritas de un usuario.
     * @param int $userid id del usuario.
     * @return array un array de objetos ruta.. */
    public function getFavoriteRutasDetailsByUserId($userId)
    {
        $sql = "SELECT r.*
                FROM rutas r
                JOIN {$this->table} ur ON r.id_ruta = ur.id_ruta
                WHERE ur.id_usuario = ?";

        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing getFavoriteRutasDetailsByUserId statement: " . $this->db->error);
            return [];
        }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $rutas = [];
        if ($result) {
            while ($row = $result->fetch_object()) {
                $rutas[] = $row;
            }
            $result->free();
        }
        $stmt->close();
        return $rutas;
    }

    /* *
     * verifica si una ruta es favorita para un usuario.
     * @param int $userid id del usuario.
     * @param int $rutaid id de la ruta.
     * @return bool true si es favorita, false en caso contrario.. */
    public function isFavorite($userId, $rutaId)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_usuario = ? AND id_ruta = ?";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing isFavorite statement: " . $this->db->error);
            return false;
        }
        $stmt->bind_param("ii", $userId, $rutaId);
        $stmt->execute();
        
        $count = 0;
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        return $count > 0;
    }

    /* *
     * añade una ruta a favoritos para un usuario.
     * @param int $userid id del usuario.
     * @param int $rutaid id de la ruta.
     * @return bool true si se añadió con éxito, false en caso contrario.. */
    public function addFavorite($userId, $rutaId)
    {
        // Opcional: verificar si ya existe para evitar duplicados, aunque la db debería manejarlo.
        if ($this->isFavorite($userId, $rutaId)) {
            return true; // Ya es favorita, no hay que hacer nada.
        }

        $sql = "INSERT INTO {$this->table} (id_usuario, id_ruta) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing addFavorite statement: " . $this->db->error);
            return false;
        }
        $stmt->bind_param("ii", $userId, $rutaId);
        return $stmt->execute();
    }

    /* *
     * elimina una ruta de favoritos para un usuario.
     * @param int $userid id del usuario.
     * @param int $rutaid id de la ruta.
     * @return bool true si se eliminó con éxito, false en caso contrario.. */
    public function removeFavorite($userId, $rutaId)
    {
        $sql = "DELETE FROM {$this->table} WHERE id_usuario = ? AND id_ruta = ?";
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            error_log("Error preparing removeFavorite statement: " . $this->db->error);
            return false;
        }
        $stmt->bind_param("ii", $userId, $rutaId);
        return $stmt->execute();
    }
}