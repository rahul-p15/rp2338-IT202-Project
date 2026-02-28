<?php
// Rahul Patel
// IT202 Section 002
// Phase 2 Assignment
// 02/26/2026
// rp2338@njit.edu

require_once('database.php');

class Rug
{
    public $rug_id;
    public $rug_code;
    public $rug_name;
    public $rug_description;
    public $rug_material;
    public $rug_size;
    public $rug_type_id;
    public $rug_buy_price;
    public $rug_sell_price;

    function __construct($rug_id, $rug_code, $rug_name, $rug_description, $rug_material, $rug_size, $rug_type_id, $rug_buy_price, $rug_sell_price)
    {
        $this->rug_id = $rug_id;
        $this->rug_code = $rug_code;
        $this->rug_name = $rug_name;
        $this->rug_description = $rug_description;
        $this->rug_material = $rug_material;
        $this->rug_size = $rug_size;
        $this->rug_type_id = $rug_type_id;
        $this->rug_buy_price = $rug_buy_price;
        $this->rug_sell_price = $rug_sell_price;
    }

    function save()
    {
        $db = getDB();
        $query = "INSERT INTO rugs
                  (rug_id, rug_code, rug_name, rug_description, rug_material, rug_size,
                   rug_type_id, rug_buy_price, rug_sell_price)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->bind_param("isssssidd",
            $this->rug_id,
            $this->rug_code,
            $this->rug_name,
            $this->rug_description,
            $this->rug_material,
            $this->rug_size,
            $this->rug_type_id,
            $this->rug_buy_price,
            $this->rug_sell_price
        );
        $result = $stmt->execute();
        $db->close();
        return $result;
    }

    static function getAll()
    {
        $db = getDB();
        $query = "SELECT * FROM rugs";
        $result = $db->query($query);
        $db->close();
        return $result;
    }

    function update()
    {
        $db = getDB();
        $query = "UPDATE rugs
                  SET rug_code=?, rug_name=?, rug_description=?, rug_material=?, rug_size=?,
                      rug_type_id=?, rug_buy_price=?, rug_sell_price=?
                  WHERE rug_id=?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("sssssiddi",
            $this->rug_code,
            $this->rug_name,
            $this->rug_description,
            $this->rug_material,
            $this->rug_size,
            $this->rug_type_id,
            $this->rug_buy_price,
            $this->rug_sell_price,
            $this->rug_id
        );
        $result = $stmt->execute();
        $db->close();
        return $result;
    }

    static function removeById($rug_id)
    {
        $db = getDB();
        $query = "DELETE FROM rugs WHERE rug_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $rug_id);
        $result = $stmt->execute();
        $db->close();
        return $result;
    }
}
?>