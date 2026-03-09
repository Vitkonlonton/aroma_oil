<?php
class Cart extends Model {
    public function getCartById_user($id_user) {
        $sql = 'SELECT * FROM vw_carts where id_user = :id_user';
        return $this->fetchAll($sql, ['id_user' => $id_user]);
    }

    public function getCartById($id) {
        $sql = 'SELECT * FROM vw_carts where id = :id';
        return $this->fetchOne($sql, ['id' => $id]);
    }

    public function checkCart($id_user, $id_prod) {
        $sql = 'SELECT * FROM vw_carts where id_user = :id_user AND id_prod = :id_prod';
        return $this->fetchOne($sql, [
            'id_user' => $id_user,
            'id_prod' => $id_prod
        ]);
    }

    public function createCart($id_user, $id_prod, $quantity) {
        $sql = 'INSERT INTO carts (id_user, id_prod, quantity) VALUES (:id_user, :id_prod, :quantity)';
        return $this->query($sql, ['id_user' => $id_user, 'id_prod' => $id_prod, 'quantity' => $quantity]);
    }

    public function update_cart_quantity($id, $quantity) {
        $sql = 'UPDATE carts SET quantity = quantity + :quantity WHERE id = :id';
        return $this->query($sql, ['id' => $id, 'quantity' => $quantity]);
    }

    public function delete_cart_once($id) {
        $sql = 'DELETE FROM carts WHERE id = :id';
        return $this->query($sql, ['id' => $id]);
    }

    public function delete_cart_all($id_user) {
        $sql = 'DELETE FROM carts WHERE id_user = :id_user';
        return $this->query($sql, ['id_user' => $id_user]);
    }

}