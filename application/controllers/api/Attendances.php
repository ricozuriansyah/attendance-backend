<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendances extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Attendance_model','att');
        $this->load->model('Attendance_history_model','hist');
        $this->load->model('Employee_model','emp');
    }

    public function clock_in() {
        if ($this->input->method() !== 'post') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $in = $this->get_json_input() ?: $this->input->post(null,true);
        if (empty($in['employee_id'])) 
            return $this->json(['error'=>'employee_id wajib'],422);

        $emp = $this->emp->find_by_empid($in['employee_id']);
        if (!$emp) return $this->json(['error'=>'Employee tidak ditemukan'],404);

        $now = date('Y-m-d H:i:s');
        $attendance_id = 'ATT-'.date('YmdHis').'-'.bin2hex(random_bytes(3));

        $res = $this->att->create_clock_in($in['employee_id'], $attendance_id, $now);
        if (isset($res['error'])) return $this->json($res,409);

        $this->hist->add([
            'employee_id'=>$in['employee_id'],
            'attendance_id'=>$attendance_id,
            'date_attendance'=>$now,
            'attendance_type'=>1,
            'description'=>'Clock In'
        ]);
        return $this->json(['data'=>$res]);
    }

    public function clock_out() {
        if ($this->input->method() !== 'put') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $in = $this->get_json_input();
        if (empty($in['employee_id']) || empty($in['attendance_id'])) 
            return $this->json(['error'=>'employee_id & attendance_id wajib'],422);

        $emp = $this->emp->find_by_empid($in['employee_id']);
        if (!$emp) return $this->json(['error'=>'Employee tidak ditemukan'],404);

        $now = date('Y-m-d H:i:s');
        $res = $this->att->clock_out($in['employee_id'], $in['attendance_id'], $now);
        if (isset($res['error'])) return $this->json($res,409);

        $this->hist->add([
            'employee_id'=>$in['employee_id'],
            'attendance_id'=>$in['attendance_id'],
            'date_attendance'=>$now,
            'attendance_type'=>2,
            'description'=>'Clock Out'
        ]);
        return $this->json(['data'=>$res]);
    }

    public function logs() {
        if ($this->input->method() !== 'get') 
            return $this->json(['error'=>'Method Not Allowed'],405);

        $rows = $this->att->logs($this->input->get());
        return $this->json(['data'=>$rows]);
    }
}
