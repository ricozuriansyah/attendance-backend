<?php
class Attendance_model extends CI_Model {
    protected $table = 'attendance';

    public function create_clock_in($employee_id, $attendance_id, $now) {
        // Cegah double open clock-in di hari yang sama
        $start = date('Y-m-d 00:00:00', strtotime($now));
        $end   = date('Y-m-d 23:59:59', strtotime($now));
        $open = $this->db->where('employee_id',$employee_id)
                         ->where('clock_in >=', $start)
                         ->where('clock_in <=', $end)
                         ->where('clock_out IS NULL', null, false)
                         ->get($this->table)->row_array();
        if ($open) return ['error'=>'Masih ada attendance open untuk hari ini','data'=>$open];

        $data = [
            'employee_id'=>$employee_id,
            'attendance_id'=>$attendance_id,
            'clock_in'=>$now
        ];
        $this->db->insert($this->table, $data);
        return $this->get_by_attid($attendance_id);
    }

    public function clock_out($employee_id, $attendance_id, $now) {
        $row = $this->db->get_where($this->table, [
            'employee_id'=>$employee_id,
            'attendance_id'=>$attendance_id
        ])->row_array();
        if (!$row) return ['error'=>'Attendance tidak ditemukan'];
        if (!empty($row['clock_out'])) return ['error'=>'Sudah clock-out'];

        $this->db->where('attendance_id',$attendance_id)
                 ->update($this->table, ['clock_out'=>$now]);
        return $this->get_by_attid($attendance_id);
    }

    public function get_by_attid($attendance_id) {
        return $this->db->get_where($this->table, ['attendance_id'=>$attendance_id])->row_array();
    }

    public function logs($filters=[]) {
        $this->db->select('a.*, e.name, e.departement_id, d.departement_name, d.max_clock_in_time, d.max_clock_out_time')
                 ->from('attendance a')
                 ->join('employee e', 'e.employee_id=a.employee_id')
                 ->join('departement d', 'd.id=e.departement_id');

        if (!empty($filters['departement_id'])) {
            $this->db->where('e.departement_id', (int)$filters['departement_id']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('DATE(a.clock_in)=', $filters['date']);
        } else {
            if (!empty($filters['date_from'])) $this->db->where('DATE(a.clock_in) >=', $filters['date_from']);
            if (!empty($filters['date_to']))   $this->db->where('DATE(a.clock_in) <=', $filters['date_to']);
        }

        $this->db->order_by('a.clock_in','DESC');
        $rows = $this->db->get()->result_array();

        // Hitung status ketepatan waktu IN/OUT
        foreach ($rows as &$r) {
            $in_time  = $r['clock_in']  ? date('H:i:s', strtotime($r['clock_in'])) : null;
            $out_time = $r['clock_out'] ? date('H:i:s', strtotime($r['clock_out'])) : null;

            $r['status_in']  = ($in_time && $in_time <= $r['max_clock_in_time']) ? 'On time' : 'Late';
            // OUT: jika belum clock_out -> Open; jika out_time < max -> Early; jika >= max -> On time
            if (!$out_time) {
                $r['status_out'] = 'Open';
            } else {
                $r['status_out'] = ($out_time < $r['max_clock_out_time']) ? 'Early' : 'On time';
            }
        }
        return $rows;
    }
}
