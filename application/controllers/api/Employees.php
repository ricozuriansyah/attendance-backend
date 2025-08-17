<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Employee_model','emp');
        $this->form_validation->set_error_delimiters('', '');
    }

    public function index() {
        if ($this->input->method() === 'get') {
            $data = $this->emp->all($this->input->get());
            return $this->json(['data'=>$data]);
        }

        if ($this->input->method() === 'post') {
            $in = $this->get_json_input() ?: $this->input->post(null,true);
            $this->form_validation->set_data($in);

            $this->form_validation->set_rules('employee_id','Employee ID','required|max_length[50]');
            $this->form_validation->set_rules('departement_id','Departement','required|integer');
            $this->form_validation->set_rules('name','Name','required|max_length[255]');

            if (!$this->form_validation->run()) 
                return $this->json(['error'=>validation_errors()],422);

            if ($this->emp->find_by_empid($in['employee_id'])) {
                return $this->json(['error'=>'employee_id sudah ada'],409);
            }

            $row = $this->emp->create([
                'employee_id'=>$in['employee_id'],
                'departement_id'=>(int)$in['departement_id'],
                'name'=>$in['name'],
                'address'=>isset($in['address']) ? $in['address'] : null
            ]);
            return $this->json(['data'=>$row],201);
        }

        return $this->json(['error'=>'Method Not Allowed'],405);
    }

    public function show($id) {
        $row = $this->emp->find($id);
        if (!$row) return $this->json(['error'=>'Not Found'],404);
        return $this->json(['data'=>$row]);
    }

    public function update($id) {
        if ($this->input->method() !== 'put') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $in = $this->get_json_input();
        $this->form_validation->set_data($in);

        $this->form_validation->set_rules('departement_id','Departement','required|integer');
        $this->form_validation->set_rules('name','Name','required|max_length[255]');

        if (!$this->form_validation->run()) 
            return $this->json(['error'=>validation_errors()],422);

        $row = $this->emp->update_by_id($id, [
            'departement_id'=>(int)$in['departement_id'],
            'name'=>$in['name'],
            'address'=>isset($in['address']) ? $in['address'] : null
        ]);
        return $this->json(['data'=>$row]);
    }

    public function delete($id) {
        if ($this->input->method() !== 'delete') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $this->emp->delete($id);
        return $this->json(['message'=>'Deleted']);
    }
}
