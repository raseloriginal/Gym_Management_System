<?php
class Dashboard {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getStats() {
        // Total Members
        $this->db->query('SELECT COUNT(*) as count FROM members');
        $totalMembers = $this->db->single()->count;

        // Active Memberships
        $this->db->query("SELECT COUNT(*) as count FROM memberships WHERE status = 'Active'");
        $activeMemberships = $this->db->single()->count;

        // Today's Attendance
        $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE date = CURDATE()");
        $todayAttendance = $this->db->single()->count;

        // Monthly Revenue
        $this->db->query("SELECT SUM(amount) as revenue FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())");
        $monthlyRevenue = $this->db->single()->revenue ?? 0;

        return (object)[
            'total_members' => $totalMembers,
            'active_memberships' => $activeMemberships,
            'today_attendance' => $todayAttendance,
            'monthly_revenue' => $monthlyRevenue
        ];
    }

    public function getRecentMembers($limit = 5) {
        $this->db->query('SELECT * FROM members ORDER BY created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }
}
