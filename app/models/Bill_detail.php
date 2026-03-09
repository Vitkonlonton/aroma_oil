<?php
class Bill_detail extends Model {
    public function createBillDetail($id_bill, $id_prod, $quantity, $price) {
        $sql = 'INSERT INTO bill_details (id_bill, id_prod, quantity, price) VALUES (:id_bill, :id_prod, :quantity, :price)';
        
        return $this->query($sql, [
            'id_bill' => $id_bill, 
            'id_prod' => $id_prod, 
            'quantity' => $quantity, 
            'price' => $price, 
        ]);
    }

    public function getBillDetails($id_bill) {
        $sql = 'SELECT * FROM vw_bill_details WHERE id_bill = :id_bill;';
        return $this->fetchAll($sql, ['id_bill' => $id_bill]);
    }


}