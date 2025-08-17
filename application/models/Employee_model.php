<?php
class Employee_model extends CI_Model {
    protected $table = 'employee';

    public function all($filters=[]) {
        $this->db->select('e.*, d.departement_name')
                 ->from('employee e')
                 ->join('departement d', 'd.id=e.departement_id');
        if (!empty($filters['departement_id'])) {
            $this->db->where('e.departement_id', (int)$filters['departement_id']);
        }
        if (!empty($filters['q'])) {
            $this->db->group_start()
                     ->like('e.name', $filters['q'])
                     ->or_like('e.employee_id', $filters['q'])
                     ->group_end();
        }
        return $this->db->get()->result_array();
    }

    public function find_by_empid($empid) {
        return $this->db->get_where($this->table, ['employee_id'=>$empid])->row_array();
    }

    public function find($id) {
        return $this->db->get_where($this->table, ['id'=>$id])->row_array();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->find($this->db->insert_id());
    }

    public function update_by_id($id,$data) {
        $this->db->where('id',$id)->update($this->table,$data);
        return $this->find($id);
    }

    public function delete($id) {
        return $this->db->delete($this->table,['id'=>$id]);
    }
}
