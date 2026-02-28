<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once('database.php');

class RugType
{
    public $rug_type_id;
    public $rug_type_code;
    public $rug_type_name;
    public $rug_type_aisle_number;

    function __construct($rug_type_id, $rug_type_code, $rug_type_name, $rug_type_aisle_number)
    {
        $this->rug_type_id = $rug_type_id;
        $this->rug_type_code = $rug_type_code;
        $this->rug_type_name = $rug_type_name;
        $this->rug_type_aisle_number = $rug_type_aisle_number;
    }

    function save()
    {
        $db = getDB();
        $query = "INSERT INTO rugs_types 
                  (rug_type_id, rug_type_code, rug_type_name, rug_type_aisle_number)
                  VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->bind_param("issi", 
            $this->rug_type_id, 
            $this->rug_type_code, 
            $this->rug_type_name, 
            $this->rug_type_aisle_number
        );
        $result = $stmt->execute();
        $db->close();
        return $result;
    }

    static function getAll()
    {
        $db = getDB();
        $query = "SELECT * FROM rugs_types";
        $result = $db->query($query);
        $db->close();
        return $result;
    }

    function update()
    {
        $db = getDB();
        $query = "UPDATE rugs_types
                  SET rug_type_code = ?, rug_type_name = ?, rug_type_aisle_number = ?
                  WHERE rug_type_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ssii", 
            $this->rug_type_code, 
            $this->rug_type_name, 
            $this->rug_type_aisle_number, 
            $this->rug_type_id
        );
        $result = $stmt->execute();
        $db->close();
        return $result;
    }

    static function removeById($rug_type_id)
    {
        $db = getDB();
        $query = "DELETE FROM rugs_types WHERE rug_type_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $rug_type_id);
        $result = $stmt->execute();
        $db->close();
        return $result;
    }
}
?>