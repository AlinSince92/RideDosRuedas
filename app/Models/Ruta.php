<?php
// App/models/ruta.php.
require_once __DIR__ . '/Model.php';

class Ruta extends Model {
    protected $table = 'rutas';
    protected $primaryKey = 'id_ruta';

    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }

    /* *
     * obtiene todas las rutas, incluyendo si son favoritas para un usuario específico.
     * @param int|null $userid el id del usuario logueado, o null si no hay ninguno.
     * @return array array de objetos de rutas.. */
    public function findAllWithFavoriteStatus($userId = null) {
        $sql = "SELECT r.*, ";
        if ($userId !== null) {
            $sql .= "EXISTS (SELECT 1 FROM favoritos_rutas ur WHERE ur.id_usuario = ? AND ur.id_ruta = r.id_ruta) AS es_favorita ";
        } else {
            $sql .= "0 AS es_favorita "; // Si no hay usuario, ninguna es favorita.
        }
        $sql .= "FROM {$this->table} r";

        $stmt = $this->db->prepare($sql);

        if ($stmt === false) {
            error_log("Error preparing findAllWithFavoriteStatus statement: " . $this->db->error);
            return [];
        }

        if ($userId !== null) {
            $stmt->bind_param("i", $userId);
        }

        if (!$stmt->execute()) {
            error_log("Error executing findAllWithFavoriteStatus statement: " . $stmt->error);
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();
        $rutas = [];
        if ($result) {
            while ($row = $result->fetch_object()) { // Fetch_object para que los datos sean objetos como en carrera.
                $rutas[] = $row;
            }
            $result->free();
        }
        $stmt->close();
        return $rutas;
    }
}