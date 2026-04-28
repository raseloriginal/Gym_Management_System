<?php
class AttendanceModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Total count (for pagination)
    public function getAttendanceCount() {
        $this->db->query('SELECT COUNT(*) as total FROM attendance');
        $row = $this->db->single();
        return $row->total;
    }

    // Today's count
    public function getTodayCount() {
        $this->db->query('SELECT COUNT(*) as total FROM attendance WHERE date = CURDATE()');
        $row = $this->db->single();
        return $row->total;
    }

    // Paginated attendance log
    public function getAttendancePaginated($limit, $offset) {
        $this->db->query(
            'SELECT attendance.*, members.name, members.member_id
             FROM attendance
             JOIN members ON attendance.member_id = members.id
             ORDER BY attendance.date DESC, attendance.time_in DESC
             LIMIT :limit OFFSET :offset'
        );
        $this->db->bind(':limit',  $limit,  PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // All (kept for legacy use)
    public function getAttendance() {
        $this->db->query(
            'SELECT attendance.*, members.name, members.member_id
             FROM attendance
             JOIN members ON attendance.member_id = members.id
             ORDER BY attendance.date DESC, attendance.time_in DESC'
        );
        return $this->db->resultSet();
    }

    public function markAttendance($member_id_str) {
        // Find member by their public ID (PG-XXXX)
        $this->db->query('SELECT id FROM members WHERE member_id = :member_id');
        $this->db->bind(':member_id', $member_id_str);
        $member = $this->db->single();

        if(!$member) {
            return ['status' => 'error', 'message' => 'Member not found'];
        }

        // Check if already marked for today
        $this->db->query('SELECT id FROM attendance WHERE member_id = :member_id AND date = CURDATE()');
        $this->db->bind(':member_id', $member->id);
        $this->db->single();

        if($this->db->rowCount() > 0) {
            return ['status' => 'error', 'message' => 'Attendance already marked for today'];
        }

        // Mark attendance
        $this->db->query('INSERT INTO attendance (member_id, date, time_in) VALUES (:member_id, CURDATE(), CURTIME())');
        $this->db->bind(':member_id', $member->id);

        if($this->db->execute()) {
            return ['status' => 'success', 'message' => 'Attendance marked successfully'];
        } else {
            return ['status' => 'error', 'message' => 'Something went wrong'];
        }
    }
}
