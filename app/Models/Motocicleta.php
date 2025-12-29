<?php
// app/Models/Motocicleta.php

require_once __DIR__ . '/Model.php';

class Motocicleta extends Model {
    protected $table = 'motocicletas';
    protected $primaryKey = 'id_moto';

    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
        $this->setPrimaryKey($this->primaryKey);
    }

    //Método para buscar motocicletas por término
    public function searchMotocicletas($termino) {
        $termino = '%' . strtolower(trim($termino)) . '%';
        $query = "SELECT * FROM " . $this->table . " WHERE LOWER(marca) LIKE ? OR LOWER(modelo) LIKE ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ss", $termino, $termino);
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

}
?>