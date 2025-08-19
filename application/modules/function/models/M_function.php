<?php

defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class M_function extends CI_Model {

    function __construct() { 
        parent::__construct();

    }

    function save_data($table, $data) {
        $data = $this->db->insert($table, $data);
        return $data;
    }

    function update_data($table, $data, $where) {
        $res = $this->db->update($table, $data, $where);
        return $res;
    }

          

}
