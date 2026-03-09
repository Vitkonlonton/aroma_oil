<?php
class Bill extends Model {
    public function createBill($id_user, $subtotal, $shipping_fee, $note) {
        $sql = 'INSERT INTO bills (id_user, subtotal, shipping_fee, note) 
                VALUES (:id_user, :subtotal, :shipping_fee, :note)';
        
        return $this->queryReturnId($sql, [
            'id_user' => $id_user, 
            'subtotal' => $subtotal, 
            'shipping_fee' => $shipping_fee, 
            'note' => $note
        ]);
    }


    public function getAllBillsByUserId($id_user) {
        $sql = 'SELECT * FROM bills WHERE id_user = :id_user';
        return $this->fetchAll($sql, ['id_user' => $id_user]);
    }

    public function getBillsById($id) {
        $sql = 'SELECT * FROM bills WHERE id = :id';
        return $this->fetchOne($sql, ['id' => $id]);
    }

    public function getAllBills() {
        $sql = 'SELECT * FROM bills ORDER BY id ASC';
        return $this->fetchAll($sql, []);
    }

    public function getProcessingOrders() {
        $sql = "SELECT b.*, c.full_name, c.email, c.phone
                FROM bills b
                LEFT JOIN customers c ON b.id = c.id_bill
                WHERE b.status NOT IN (3,4)
                ORDER BY b.created_at DESC";

        return $this->fetchAll($sql);
    }

    public function updateStatus($id,$status) {
        $sql="UPDATE bills 
              SET status=:status
              WHERE id=:id";

        return $this->query($sql,[
            'id'=>$id,
            'status'=>$status
        ]);
    }

    public function getTotalSold($id) {
        $sql = 'SELECT SUM(b.total) AS total_sold 
                FROM bills b 
                JOIN users u ON b.id_user = u.id 
                WHERE b.id_user = :idUser';
        $kq = $this->fetchOne($sql, ['idUser' => $id]);
        return $kq['total_sold'] ?? 0;
    }

    

}