<?php
class Member {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Total count (for pagination)
    public function getMembersCount() {
        $this->db->query('SELECT COUNT(*) as total FROM members');
        $row = $this->db->single();
        return $row->total;
    }

    // Paginated members
    public function getMembersPaginated($limit, $offset) {
        $this->db->query('SELECT * FROM members ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $this->db->bind(':limit',  $limit,  PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // All members (used by dashboard recent members)
    public function getMembers() {
        $this->db->query('SELECT * FROM members ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function addMember($data) {
        $this->db->query('INSERT INTO members (member_id, name, email, phone, dob, address, health_notes, status) VALUES (:member_id, :name, :email, :phone, :dob, :address, :health_notes, :status)');
        $this->db->bind(':member_id',    $data['member_id']);
        $this->db->bind(':name',         $data['name']);
        $this->db->bind(':email',        $data['email']);
        $this->db->bind(':phone',        $data['phone']);
        $this->db->bind(':dob',          $data['dob']);
        $this->db->bind(':address',      $data['address']);
        $this->db->bind(':health_notes', $data['health_notes']);
        $this->db->bind(':status',       $data['status']);
        return $this->db->execute() ? true : false;
    }

    public function getMemberById($id) {
        $this->db->query('SELECT * FROM members WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateMember($data) {
        $this->db->query('UPDATE members SET name = :name, email = :email, phone = :phone, dob = :dob, address = :address, health_notes = :health_notes, status = :status WHERE id = :id');
        $this->db->bind(':id',           $data['id']);
        $this->db->bind(':name',         $data['name']);
        $this->db->bind(':email',        $data['email']);
        $this->db->bind(':phone',        $data['phone']);
        $this->db->bind(':dob',          $data['dob']);
        $this->db->bind(':address',      $data['address']);
        $this->db->bind(':health_notes', $data['health_notes']);
        $this->db->bind(':status',       $data['status']);
        return $this->db->execute() ? true : false;
    }

    public function deleteMember($id) {
        $this->db->query('DELETE FROM members WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute() ? true : false;
    }
}
