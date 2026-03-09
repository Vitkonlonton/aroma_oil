<?php
class Dashboard extends Model {
    public function getTodayRevenue() {
        $sql = "SELECT 
                    COUNT(*) as count,
                    COALESCE(SUM(total),0) as total
                FROM bills
                WHERE DATE(created_at) = CURDATE()
                AND status = 3";

        return $this->fetchOne($sql);
    }

    public function getWeekRevenue() {
        $sql = "SELECT 
                    COUNT(*) as count,
                    COALESCE(SUM(total),0) as total
                FROM bills
                WHERE YEARWEEK(created_at,1)=YEARWEEK(CURDATE(),1)
                AND status = 3";

        return $this->fetchOne($sql);
    }

    public function getMonthRevenue() {
        $sql = "SELECT 
                    COUNT(*) as count,
                    COALESCE(SUM(total),0) as total
                FROM bills
                WHERE MONTH(created_at)=MONTH(CURDATE())
                AND YEAR(created_at)=YEAR(CURDATE())
                AND status = 3";

        return $this->fetchOne($sql);
    }

    public function getProcessingOrders() {
        $sql = "SELECT
                    COUNT(*) as count,
                    COALESCE(SUM(total),0) as total
                FROM bills
                WHERE status NOT IN (3,4)";

        return $this->fetchOne($sql);
    }

    public function getBestSellingProducts($limit = 5) {
        $sql = "SELECT p.id as id,
                    p.ten_san_pham as name,
                    SUM(bd.quantity) as total_sold
                FROM bill_details bd
                JOIN products p ON p.id = bd.id_prod
                GROUP BY bd.id_prod
                ORDER BY total_sold DESC
                LIMIT $limit";

        return $this->fetchAll($sql);
    }

}