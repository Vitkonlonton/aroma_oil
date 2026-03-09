<?php
class User extends Model {

    public function getUserByPhone($phone) {
        $sql = 'SELECT * FROM users WHERE phone = :phone';
        return $this->fetchOne($sql, ['phone' => $phone]);
    }

    public function getUserbyEmail($email) {
        $sql = 'SELECT * FROM users WHERE email = :email';
        return $this->fetchOne($sql, ['email' => $email]);
    }

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        return $this->fetchOne($sql, [
            'id' => $id
        ]);
    }

    public function getAllUsers() {
        $sql = "SELECT id, full_name, email, phone, role, created_at, updated_at
                FROM users
                ORDER BY id DESC";
        return $this->fetchAll($sql);
    }
    
    public function createUser($full_name, $email, $phone, $password, $role = 'user') {
        $sql = "INSERT INTO users(full_name,email,phone,password,role)
                VALUES(:full_name,:email,:phone,:password,:role)";      
        return $this->query($sql, [
            'full_name' => $full_name,
            'phone' => $phone,
            'email' => $email,
            'password' => $password,
            'role'      => $role
        ]);
    }


    public function updateUser($id, $full_name, $email, $phone, $role = 'user') {
        $sql = "UPDATE users 
                SET full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    role = :role
                WHERE id = :id";

        return $this->query($sql, [
            'id' => $id,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'role' => $role
        ]);
    }

    public function updatePassword($id, $password) {
        $sql = "UPDATE users SET password = :password WHERE id = :id";

        return $this->query($sql, [
            'password' => $password,
            'id' => $id
        ]);
    }
    public function updatePasswordByEmail($email, $password) {
        $sql = "UPDATE users SET password = :password WHERE email = :email";

        return $this->query($sql, [
            'password' => $password,
            'email' => $email
        ]);
    }

    public function deleteUser($id){
        $sql="DELETE FROM users WHERE id=:id";
        return $this->query($sql,['id'=>$id]);
    }

}