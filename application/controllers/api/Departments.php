<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Departments extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Department_model','dept');
        $this->form_validation->set_error_delimiters('', '');
    }

    public function index() {
        if ($this->input->method() === 'get') {
            $data = $this->dept->all($this->input->get());
            return $this->json(['data'=>$data]);
        }

        if ($this->input->method() === 'post') {
            $in = $this->get_json_input() ?: $this->input->post(null,true);
            $this->form_validation->set_data($in);

            $this->form_validation->set_rules('departement_name','Name','required|max_length[255]');
            $this->form_validation->set_rules('max_clock_in_time','Max In','required');
            $this->form_validation->set_rules('max_clock_out_time','Max Out','required');

            if (!$this->form_validation->run()) 
                return $this->json(['error'=>validation_errors()],422);

            $row = $this->dept->create([
                'departement_name'=>$in['departement_name'],
                'max_clock_in_time'=>$in['max_clock_in_time'],
                'max_clock_out_time'=>$in['max_clock_out_time']
            ]);
            return $this->json(['data'=>$row],201);
        }

        return $this->json(['error'=>'Method Not Allowed'],405);
    }

    public function show($id) {
        $row = $this->dept->find($id);
        if (!$row) return $this->json(['error'=>'Not Found'],404);
        return $this->json(['data'=>$row]);
    }

    public function update($id) {
        if ($this->input->method() !== 'put') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $in = $this->get_json_input();
        $this->form_validation->set_data($in);

        $this->form_validation->set_rules('departement_name','Name','required|max_length[255]');
        $this->form_validation->set_rules('max_clock_in_time','Max In','required');
        $this->form_validation->set_rules('max_clock_out_time','Max Out','required');

        if (!$this->form_validation->run()) 
            return $this->json(['error'=>validation_errors()],422);

        $row = $this->dept->update_by_id($id, [
            'departement_name'=>$in['departement_name'],
            'max_clock_in_time'=>$in['max_clock_in_time'],
            'max_clock_out_time'=>$in['max_clock_out_time']
        ]);
        return $this->json(['data'=>$row]);
    }

    public function delete($id) {
        if ($this->input->method() !== 'delete') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $this->dept->delete($id);
        return $this->json(['message'=>'Deleted']);
    }
}
