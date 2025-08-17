<?php
class Attendance_history_model extends CI_Model {
    protected $table = 'attendance_history';

    public function add($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}
