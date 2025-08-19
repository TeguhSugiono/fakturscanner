<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class C_dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // if ($this->session->userdata('t_logged') <> 1) {            
        //     redirect(site_url('login'));
        // }
    }
    
    public function index(){

        redirect(site_url("scan_barcode"));
        
        // $comp = array(
        //     'content' => 'view',
        // );

        // $this->load->view('dashboard/index', $comp);
    }
    
    
}
