<?php
class Customer extends Model {
    public function createCustomers($full_name, $email, $phone, $city, $district, $street_address, $id_bill) {
        $sql = 'INSERT INTO customers (full_name, email, phone, city, district, street_address, id_bill)
                VALUES (:full_name, :email, :phone, :city, :district, :street_address, :id_bill)';

        return $this->query($sql, [
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'city' => $city,
            'district' => $district,
            'street_address' => $street_address,
            'id_bill' => $id_bill
        ]);
    }

    public function getCustomer($id_bill) {
        $sql = 'SELECT * FROM customers WHERE id_bill = :id_bill;';
        return $this->fetchOne($sql, ['id_bill' => $id_bill]);
    }
}