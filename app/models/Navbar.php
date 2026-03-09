<?php
class Navbar extends Model {
    public function layNavbar($idcha = 0) {
        $sql = 'SELECT * FROM navbar WHERE idCha = :idcha';
        return $this->fetchAll($sql, ['idcha' => $idcha]);
    }
}