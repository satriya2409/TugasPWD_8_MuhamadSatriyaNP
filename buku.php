<?php
require_once "config.php";

class Buku extends Database {

    public function getBuku() {
        $sql = "SELECT * FROM buku";
        $result = $this->conn->query($sql);
        return $result;
    }
}
?>
