<?php
class Product extends Model {

    public function getProducts($filter = [], $limit = 8, $offset = 0, $count = false) {
        $params = [];
        $where = " WHERE 1 ";

        // ===== FILTER SEARCH =====
        if (!empty($filter['search'])) {
            $where .= " AND ten_san_pham LIKE :search";
            $params['search'] = "%" . $filter['search'] . "%";
        }

        // ===== FILTER BRAND =====
        if (!empty($filter['brand'])) {
            $where .= " AND id_nhan_hang = :brand";
            $params['brand'] = $filter['brand'];
        }

        // ===== COUNT MODE =====
        if ($count) {
            $sql = "SELECT COUNT(*) as total FROM products" . $where;
            $result = $this->fetchOne($sql, $params);
            return $result['total'];
        }

        // ===== GET DATA MODE =====
        $sql = "SELECT * FROM products"
            . $where .
            " ORDER BY id DESC
                LIMIT $limit OFFSET $offset";

        return $this->fetchAll($sql, $params);
    }

    public function getProducts_admin() {
        $sql = "SELECT p.*, b.ten_nhan_hang
                FROM products p
                LEFT JOIN brands b 
                ON p.id_nhan_hang = b.id
                ORDER BY p.id DESC";

        return $this->fetchAll($sql,[]);
    }
    
    public function getProductsById($id) {
        $sql = "SELECT * FROM products WHERE id = :id LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    public function createProduct($ten_san_pham, $id_nhan_hang, $mua, $gia, $mo_ta, $hinh_anh, $so_luong_con_lai) {
        $sql = "INSERT INTO products
        (ten_san_pham,id_nhan_hang,mua,gia,mo_ta,hinh_anh,so_luong_con_lai)
        VALUES
        (:ten_san_pham,:id_nhan_hang,:mua,:gia,:mo_ta,:hinh_anh,:so_luong_con_lai)";

        return $this->query($sql, [
            'ten_san_pham' => $ten_san_pham,
            'id_nhan_hang' => $id_nhan_hang,
            'mua' => $mua,
            'gia' => $gia,
            'mo_ta' => $mo_ta,
            'hinh_anh' => $hinh_anh,
            'so_luong_con_lai' => $so_luong_con_lai
        ]);
    }

    public function updateProduct($id, $ten_san_pham, $id_nhan_hang, $mua, $gia, $mo_ta, $hinh_anh, $so_luong_con_lai) {
        $sql = "UPDATE products SET
            ten_san_pham=:ten_san_pham,
            id_nhan_hang=:id_nhan_hang,
            mua=:mua,
            gia=:gia,
            mo_ta=:mo_ta,
            hinh_anh=:hinh_anh,
            so_luong_con_lai=:so_luong_con_lai
            WHERE id=:id";

        return $this->query($sql,[
            'id' => $id,
            'ten_san_pham' => $ten_san_pham,
            'id_nhan_hang' => $id_nhan_hang,
            'mua' => $mua,
            'gia' => $gia,
            'mo_ta' => $mo_ta,
            'hinh_anh' => $hinh_anh,
            'so_luong_con_lai' => $so_luong_con_lai
        ]);
    }

    public function updateProductNoImage($id, $ten_san_pham, $id_nhan_hang, $mua, $gia, $mo_ta, $so_luong_con_lai) {
        $sql = "UPDATE products SET
            ten_san_pham = :ten_san_pham,
            id_nhan_hang = :id_nhan_hang,
            mua = :mua,
            gia = :gia,
            mo_ta = :mo_ta,
            so_luong_con_lai = :so_luong_con_lai
            WHERE id = :id";

        return $this->query($sql, [
            'id' => $id,
            'ten_san_pham' => $ten_san_pham,
            'id_nhan_hang' => $id_nhan_hang,
            'mua' => $mua,
            'gia' => $gia,
            'mo_ta' => $mo_ta,
            'so_luong_con_lai' => $so_luong_con_lai
        ]);
    }

    public function deleteProduct($id){
        $sql="DELETE FROM products WHERE id=:id";
        return $this->query($sql,['id'=>$id]);
    }

    public function layCungMua($mua, $id_hien_tai) {
        $sql = "SELECT * FROM products 
                WHERE mua = :mua AND id != :id
                LIMIT 8"; 
        return $this->fetchAll($sql, [
            'mua' => $mua,
            'id' => $id_hien_tai
        ]);
    }

    public function laySP_BC() {
        $sql = 'SELECT * FROM vw_prod_dsb ORDER BY total_sold DESC LIMIT 6';
        return $this->fetchAll($sql);
    }

    public function laySP_YT() {
        $sql = 'SELECT * FROM products  WHERE STATUS = 1 ORDER by average_rating DESC LIMIT 6';
        return $this->fetchAll($sql);
    }










}