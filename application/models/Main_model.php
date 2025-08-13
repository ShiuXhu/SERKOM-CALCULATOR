<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Main_model extends CI_Model {


    //getdaata
    public function getData(){
        $q = $this->db->query('select * from hasil order by id ');
        return $q->result();
    }

    //masuk data
    public function insert($data)
    {
        $q = $this->db->insert('hasil', $data);
        return $q;
    }

}

/* End of file Main_model.php */
