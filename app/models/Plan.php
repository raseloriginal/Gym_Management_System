<?php
class Plan {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPlans() {
        $this->db->query('SELECT * FROM membership_plans ORDER BY amount ASC');
        return $this->db->resultSet();
    }

    public function addPlan($data) {
        $this->db->query('INSERT INTO membership_plans (name, description, duration_months, amount) VALUES (:name, :description, :duration_months, :amount)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':duration_months', $data['duration_months']);
        $this->db->bind(':amount', $data['amount']);
        return $this->db->execute();
    }

    public function getPlanById($id) {
        $this->db->query('SELECT * FROM membership_plans WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updatePlan($data) {
        $this->db->query('UPDATE membership_plans SET name = :name, description = :description, duration_months = :duration_months, amount = :amount WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':duration_months', $data['duration_months']);
        $this->db->bind(':amount', $data['amount']);
        return $this->db->execute();
    }

    public function deletePlan($id) {
        $this->db->query('DELETE FROM membership_plans WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
