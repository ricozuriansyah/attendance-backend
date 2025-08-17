<?php
class Department_model extends CI_Model {
    protected $table = 'departement';

    public function all($filters=[]) {
        if (!empty($filters['q'])) {
            $this->db->like('departement_name', $filters['q']);
        }
        return $this->db->get($this->table)->result_array();
    }

    public function find($id) {
        return $this->db->get_where($this->table, ['id'=>$id])->row_array();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->find($this->db->insert_id());
    }

    public function update_by_id($id, $data) {
        $this->db->where('id',$id)->update($this->table,$data);
        return $this->find($id);
    }

    public function delete($id) {
        return $this->db->delete($this->table,['id'=>$id]);
    }
}
