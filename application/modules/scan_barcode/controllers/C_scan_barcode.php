<?php

defined('BASEPATH') OR exit('No direct script access allowed');

use GuzzleHttp\HandlerStack;
use GuzzleHttp\Client;
use GuzzleXml\XmlMiddleware;

class C_scan_barcode extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // if ($this->session->userdata('t_logged') <> 1) {            
        //     redirect(site_url('login'));
        // }
    }
    
    public function index(){



        $jmlscan = $this->db->get_where('tbl_scan_barcode',array('date_format(created_on,"%Y-%m-%d")' => date_ymd()))->num_rows();
        
        $comp = array(
            'content' => 'view',
            'jmlscan' => $jmlscan,
        );

        $this->load->view('dashboard/index', $comp);
    }
    
    function c_qrscan() {

        $http_scan = $this->input->post('http_scan');


        $cek = $this->db->get_where('tbl_scan_barcode',array('http_scan' => $http_scan,'flag_data' => 0));

        if($cek->num_rows() > 0){
            $comp = array(
                'msg' => 'Tidak',
                'http_scan' => $http_scan,
                'pesan' => 'Faktur Pajak Sudah Pernah di Scan..!!'
            );
            echo json_encode($comp); die;
        }

        $arraydata = array(
            'http_scan' => $http_scan,
            'created_on' => tanggal_sekarang(),
            'created_by' => 'user'
        );

        

        $client = new Client([
            'headers' => [ 'Content-Type' => 'application/json'], 
            'verify' => false,
            'http_errors' => false,
        ]);

        try {

            $response = $client->request('GET', $http_scan);

            $xmlBody = $response->getBody()->getContents();

            $xmlObject = simplexml_load_string($xmlBody); 
            $json = json_encode($xmlObject); 
            $xmlArr = json_decode($json, true); 

            $CekalamatLawanTransaksi = isset($xmlArr['alamatLawanTransaksi']) ? $xmlArr['alamatLawanTransaksi'] : "" ;
            $CeknomorFaktur = isset($xmlArr['nomorFaktur']) ? $xmlArr['nomorFaktur'] : "" ;

            if($CekalamatLawanTransaksi == "" && $CeknomorFaktur==""){
                $comp = array(
                    'msg' => 'Tidak',
                    'pesan' => 'Barcode QrCode Tidak Valid..!!',
                    'xmlArr' => $xmlArr,
                );
                echo json_encode($comp);die;
            }  

            $cek = $this->db->get_where('tbl_master_company',array('npwpLawanTransaksi' => trim($xmlArr['npwpLawanTransaksi']),'flag_data' => 0));
            
            if($cek->num_rows() == 0){
                $comp = array(
                    'msg' => 'Tidak',
                    'pesan' => 'NPWP Tidak Sesuai dengan Yang di Daftarkan..!!',
                    'xmlArr' => $xmlArr,
                );
                echo json_encode($comp);die;
            }
            

            $arrydet = $xmlArr['detailTransaksi'] ;

            $hasil = $this->m_function->save_data('tbl_scan_barcode', $arraydata);

            $jmlscan = $this->db->get_where('tbl_scan_barcode',array('date_format(created_on,"%Y-%m-%d")' => date_ymd()))->num_rows();

            $result = removeKeysFromArray($xmlArr, array('detailTransaksi'));

            $result['tanggalFaktur'] = date_db1($result['tanggalFaktur']) ;

            $this->db->select('IFNULL(MAX(id), 0) + 1 as id');
            $id = $this->db->get('tbl_faktur_respon')->row()->id; 

            $result['id'] = $id ;
            $result['created_on'] = tanggal_sekarang() ;
            $result['created_by'] = 'user' ;
            $hasil = $this->m_function->save_data('tbl_faktur_respon', $result);


            $nama = isset($arrydet[0]['nama']) ? $arrydet[0]['nama'] : "" ;
            if($nama == ""){
                $arrydet = $xmlArr['detailTransaksi'] ;
                $arrydet['id'] = $id ;
                $arrydet['created_on'] = tanggal_sekarang() ;
                $arrydet['created_by'] = 'user' ;

                $hasil = $this->m_function->save_data('tbl_faktur_respon_detail', $arrydet);

            }else{
                for($a=0; $a < count($arrydet); $a++){
                    $arrydet[$a]['id'] = $id ;
                    $arrydet[$a]['created_on'] = tanggal_sekarang() ;
                    $arrydet[$a]['created_by'] = 'user' ;

                }

                $hasil = $this->db->insert_batch('tbl_faktur_respon_detail', $arrydet);
            }


            $comp = array(
                'msg' => 'Ya',
                'http_scan' => $http_scan,
                'xmlArr' => $xmlArr,
                'arrydet' => $arrydet,
                'jmlscan' => $jmlscan,
            );


            echo json_encode($comp);

        } catch (Exception $e) {
            // Menangani error
            $comp = array(
                'msg' => 'Tidak',
                'pesan' => $e->getMessage() 
            );

        }
    }


    // function c_qrscan(){

    //     $http_scan = $this->input->post('http_scan');

    //     // $arraydata = array(
    //     //     'http_scan' => $http_scan,
    //     // );

    //     //$hasil = $this->m_function->save_data('tbl_scan_barcode',$arraydata);

    //     $client = new Client([
    //         'headers' => [ 'Content-Type' => 'application/json'],
    //         'verify' => false,
    //         'http_errors' => false,
    //     ]);

    //     $response = $client->request('GET', $http_scan,['body' => json_encode($data)]);
    //     //$xmlArr = json_decode($response->getBody(), true);

    //     $comp = array(
    //         'http_scan' => $http_scan,
    //         'response' => $response,
    //     );

    //     echo json_encode($comp);

    // }

}
