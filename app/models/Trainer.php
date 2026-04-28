<?php
class Trainer {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Total count (for pagination)
    public function getTrainersCount() {
        $this->db->query('SELECT COUNT(*) as total FROM trainers');
        $row = $this->db->single();
        return $row->total;
    }

    // Paginated trainers
    public function getTrainersPaginated($limit, $offset) {
        $this->db->query('SELECT * FROM trainers ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $this->db->bind(':limit',  $limit,  PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // All trainers (used in dropdowns etc.)
    public function getTrainers() {
        $this->db->query('SELECT * FROM trainers ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function addTrainer($data) {
        $this->db->query('INSERT INTO trainers (name, email, phone, specialty, experience_years, bio) VALUES (:name, :email, :phone, :specialty, :experience_years, :bio)');
        $this->db->bind(':name',             $data['name']);
        $this->db->bind(':email',            $data['email']);
        $this->db->bind(':phone',            $data['phone']);
        $this->db->bind(':specialty',        $data['specialty']);
        $this->db->bind(':experience_years', $data['experience_years']);
        $this->db->bind(':bio',              $data['bio']);
        return $this->db->execute();
    }

    public function getTrainerById($id) {
        $this->db->query('SELECT * FROM trainers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateTrainer($data) {
        $this->db->query('UPDATE trainers SET name = :name, email = :email, phone = :phone, specialty = :specialty, experience_years = :experience_years, bio = :bio WHERE id = :id');
        $this->db->bind(':id',               $data['id']);
        $this->db->bind(':name',             $data['name']);
        $this->db->bind(':email',            $data['email']);
        $this->db->bind(':phone',            $data['phone']);
        $this->db->bind(':specialty',        $data['specialty']);
        $this->db->bind(':experience_years', $data['experience_years']);
        $this->db->bind(':bio',              $data['bio']);
        return $this->db->execute();
    }

    public function deleteTrainer($id) {
        $this->db->query('DELETE FROM trainers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
