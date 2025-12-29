<?php
// App/models/carrera.php.
require_once __DIR__ . '/Model.php';

class Carrera extends Model {
    protected $table = 'carreras';
    protected $primaryKey = 'id_carrera';

    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }
    public function obtenerTodas() {
        $sql = "SELECT id_carrera, nombre, ganador, vuelta_rapida FROM carreras";
        $stmt = $this->db->query($sql);
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

    public function actualizarResultado($id, $ganador, $vuelta_rapida) {
        $sql = "UPDATE carreras SET ganador = ?, vuelta_rapida = ? WHERE id_carrera = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssi", $ganador, $vuelta_rapida, $id);
        $stmt->execute();
    }
}
?>