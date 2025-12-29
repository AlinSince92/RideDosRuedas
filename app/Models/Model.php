<?php
// App/models/model.php.
require_once __DIR__ . '/../Core/Database.php'; // Asegúrate de que la ruta sea correcta.
abstract class Model {
    protected $db;
    protected $table; // Nombre de la tabla de la base de datos.
    protected $primaryKey = 'id'; // Nombre de la clave primaria, por defecto 'id'.
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Establece el nombre de la tabla.
    protected function setTable($table) {
        $this->table = $table;
    }

    // Establece el nombre de la clave primaria.
    protected function setPrimaryKey($key) {
        $this->primaryKey = $key;
    }

    /* *
     * busca todos los registros de la tabla.
     * @return array un array de objetos del modelo.. */
    public function findAll() {
        $query = "SELECT * FROM " . $this->table;
        $result = $this->db->query($query);

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_object()) {
                $data[] = $row; // Devuelve como objeto genérico por ahora.
            }
        }
        return $data;
    }

    /* *
     * busca un registro por su clave primaria.
     * @param int $id el valor de la clave primaria.
     * @return object|null el objeto del registro o null si no se encuentra.. */
    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE " . $this->primaryKey . " = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id); // Asume que la pk es int.
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            return $result->fetch_object();
        }
        return null;
    }

    /* *
     * guarda un nuevo registro en la base de datos.
     * @param array $data un array asociativo con los datos del registro.
     * @return int|bool el id del nuevo registro insertado o false en caso de error.. */
    public function save($data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $types = str_repeat("s", count($data)); // Por defecto, todos los tipos son strings, se puede mejorar.
        $query = "INSERT INTO " . $this->table . " (" . $columns . ") VALUES (" . $placeholders . ")";
        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            error_log("Error en la preparación de la consulta SAVE para " . $this->table . ": " . $this->db->error);
            return false;
        }

        $values = array_values($data);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return $this->db->insert_id;
        } else {
            error_log("Error al ejecutar SAVE para " . $this->table . ": " . $stmt->error);
            return false;
        }
    }

    /* *
     * actualiza un registro existente por su clave primaria.
     * @param int $id el id del registro a actualizar.
     * @param array $data un array asociativo con los datos a actualizar.
     * @return bool true si la actualización fue exitosa, false en caso contrario.. */
    public function update($id, $data) {
        $setClauses = [];
        $values = [];
        $types = "";

        foreach ($data as $column => $value) {
            $setClauses[] = "$column = ?";
            $values[] = $value;
            $types .= "s"; // Por defecto, todos los tipos son strings, se puede mejorar.
        }

        $query = "UPDATE " . $this->table . " SET " . implode(", ", $setClauses) . " WHERE " . $this->primaryKey . " = ?";
        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            error_log("Error en la preparación de la consulta UPDATE para " . $this->table . ": " . $this->db->error);
            return false;
        }

        // Añadir el id a los valores y su tipo.
        $values[] = $id;
        $types .= "i"; // Asume que la pk es int.
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return $stmt->affected_rows > 0;
        } else {
            error_log("Error al ejecutar UPDATE para " . $this->table . ": " . $stmt->error);
            return false;
        }
    }

    /* *
     * elimina un registro por su clave primaria.
     * @param int $id el id del registro a eliminar.
     * @return bool true si la eliminación fue exitosa, false en caso contrario.. */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE " . $this->primaryKey . " = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id); // Asume que la pk es int.
        if ($stmt->execute()) {
            return $stmt->affected_rows > 0;
        }
        return false;
    }
    /* *
     * retorna el nombre de la tabla asociada a este modelo.
     * @return string. */
    public function getTable()
    {
        return $this->table;
    }

    /* Nos conectamos con la base de datos para empezar a trabajar. */
    public function getDb()
    {
        return $this->db;
    }

    // Puedes añadir más métodos comunes aquí, como findbycolumn, count, etc..
}

?>