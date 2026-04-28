<?php
class Schedule {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSchedules() {
        $this->db->query('SELECT schedules.*, trainers.name as trainer_name 
                          FROM schedules 
                          JOIN trainers ON schedules.trainer_id = trainers.id 
                          ORDER BY FIELD(day, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"), start_time');
        return $this->db->resultSet();
    }

    public function addSchedule($data) {
        $this->db->query('INSERT INTO schedules (name, trainer_id, day, start_time, end_time, capacity) VALUES (:name, :trainer_id, :day, :start_time, :end_time, :capacity)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':trainer_id', $data['trainer_id']);
        $this->db->bind(':day', $data['day']);
        $this->db->bind(':start_time', $data['start_time']);
        $this->db->bind(':end_time', $data['end_time']);
        $this->db->bind(':capacity', $data['capacity']);
        return $this->db->execute();
    }

    public function deleteSchedule($id) {
        $this->db->query('DELETE FROM schedules WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
