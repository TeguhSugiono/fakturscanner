<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class C_efaktur_export extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    function generateDateArray() {
        $result = [];
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        $endYear = $currentYear - 2;
        $endMonth = 1;

        while ($currentYear > $endYear || ($currentYear == $endYear && $currentMonth >= $endMonth)) {
            $monthName = getIndonesianMonthName(str_pad($currentMonth, 2, '0', STR_PAD_LEFT));
            
            $monthYear = $monthName . ' ' . $currentYear;

            $result[$monthYear] = $monthYear;

            $currentMonth--;

            if ($currentMonth == 0) {
                $currentMonth = 12;
                $currentYear--;
            }
        }

        return $result;
    }

    function convertIndonesianMonthToDate($monthYear) {
        $monthsIndo = getIndonesianMonths();

        $parts = explode(' ', $monthYear);
        if(count($parts) !== 2) {
            return 'Format tidak valid';
        }

        $monthName = $parts[0];
        $year = $parts[1];

        if (!isset($monthsIndo[$monthName])) {
            return 'Nama bulan tidak valid';
        }

        return $year . '-' . $monthsIndo[$monthName];
    }


    public function index(){

        // print_r($_FILES);
        // die;
        // $where = array(
        //     'flag_data' => 0,
        //     'id' => 2
        // );
        // $masa_pajak_aktif = $this->db->get_where('tbl_faktur_respon',$where);

        // if($masa_pajak_aktif->num_rows() == 0){
        //     $masa_pajak_aktif = "" ;
        // }else{

        //     $masa_pajak_aktif = $masa_pajak_aktif->row()->masa_pajak ;
        //     $parts = explode('-', $masa_pajak_aktif);
        //     $MonthName = getIndonesianMonthName($parts[1]);
        //     $masa_pajak_aktif = $MonthName." ".$parts[0];
        //     print_r($masa_pajak_aktif);
        //     die;

        //     $masa_pajak_aktif = $this->convertIndonesianMonthToDate($masa_pajak_aktif) ;
        // }

        // print_r($masa_pajak_aktif);
        // die;

        $arraydata = $this->db->query("SELECT npwpLawanTransaksi,concat(npwpLawanTransaksi,' - ',namaLawanTransaksi) 'namaLawanTransaksi' 
            FROM tbl_master_company where flag_data=0")->result_array();
        $createcombo = array(
            'data' => $arraydata,
            'set_data' => array('set_id' => ''),
            'attribute' => array('idname' => 'npwpLawanTransaksi', 'class' => 'select2'),
        );
        $npwpLawanTransaksi = ComboDb($createcombo);


        $query = "  SELECT masa_pajak FROM tbl_faktur_respon
                    where flag_data=0
                    GROUP BY masa_pajak
                    ORDER BY masa_pajak desc " ;

        $masafaktur = $this->db->query($query);

        if($masafaktur->num_rows() > 0){
            $arraydata = array();
            $a = 0 ;
            foreach($masafaktur->result_array() as $resmasafaktur){
                if($resmasafaktur['masa_pajak'] != ""){
                    $arrayd = explode('-', $resmasafaktur['masa_pajak']);
                    $arraytemp = array();

                    // print("<pre>".print_r($resmasafaktur['masa_pajak'],true)."</pre>"); die;

                    // $masa_pajak = $resmasafaktur['masa_pajak'] ;
                    // if($masa_pajak == ""){

                    // }

                    $arraytemp = array(
                        'masa_pajak' => $resmasafaktur['masa_pajak'],
                        'masa_faktur' => getIndonesianMonthName($arrayd[1])." ".$arrayd[0],
                    );


                    
                    $arraydata[$a] = $arraytemp ;
                    $a++;
                }
            }

            array_push($arraydata, array('masa_pajak' => '' , 'masa_faktur' => 'Belum Diinput'));
            array_push($arraydata, array('masa_pajak' => 'all' , 'masa_faktur' => 'Semua Masa Pajak'));
            $arraydata = array_reverse($arraydata,true) ;
            //print("<pre>".print_r($arraydata,true)."</pre>"); die;

        }else{
            $arraydata = array();
            $arraydata[0] = array(
                'masa_pajak' => '',
                'masa_faktur' => 'Belum Ada Masa Pajak'
            );

        }

        $createcombo = array(
            'data' => $arraydata,true,
            'set_data' => array('set_id' => 'all'),
            'attribute' => array('idname' => 'masa_pajak', 'class' => 'select2'),
        );
        $masa_pajak = ComboDb($createcombo);
        
        $comp = array(
            'content' => 'view',
            'npwpLawanTransaksi' => $npwpLawanTransaksi,
            'masa_pajak' => $masa_pajak,
        );

        $this->load->view('dashboard/index', $comp);
    }

    function c_fetch_table(){

        $npwpLawanTransaksi = $this->input->post('npwpLawanTransaksi');
        $tglscan1 = $this->input->post('tglscan1');
        $tglscan2 = $this->input->post('tglscan2');
        $masa_pajak = $this->input->post('masa_pajak');

        $query = " SELECT a.*, " ;
        $query.= " concat(a.kdJenisTransaksi,a.fgPengganti,'.',SUBSTR(a.nomorFaktur,1,3),'-',SUBSTR(a.nomorFaktur,4,2),'.',SUBSTR(a.nomorFaktur,5,20)) 'serifakturpajak' " ;
        $query.= " ,DATE_FORMAT(tanggalFaktur,'%d %b %Y') 'tglfaktur',DATE_FORMAT(a.created_on,'%d-%m-%Y %H:%i:%s') 'tglscan',  " ;
        $query.= " DATE_FORMAT(STR_TO_DATE(CONCAT(a.masa_pajak, '-01'), '%Y-%m-%d'), '%b %Y') AS masa_pajak_format " ;
        $query.= " FROM tbl_faktur_respon a " ;
        $query.= " INNER JOIN tbl_faktur_respon_detail b on a.id=b.id " ;
        $query.= " where a.flag_data=0 and b.flag_data=0  " ;

        if($npwpLawanTransaksi != ""){
            $query.= " and a.npwpLawanTransaksi = '".$npwpLawanTransaksi."' " ;
        }
        
        if($tglscan1 != ""){
            $query.= " and DATE_FORMAT(a.created_on,'%Y-%m-%d') >= '".date_db($tglscan1)."' " ;
        }

        if($tglscan2 != ""){
            $query.= " and DATE_FORMAT(a.created_on,'%Y-%m-%d') <= '".date_db($tglscan2)."' " ;
        }

        if($masa_pajak == ""){
            $query.= " and (a.masa_pajak = '".$masa_pajak."' or a.masa_pajak is null)" ;
        }else if($masa_pajak != "all"){
            $query.= " and a.masa_pajak = '".$masa_pajak."' " ;
        }

        $query.= " group by a.id order by a.id desc" ;
        echo json_encode($this->db->query($query)->result_array());
    }

    function c_edit_masafaktur(){

        $IdData = $this->input->post('IdData');

        $where = array(
            'flag_data' => 0,
            'id' => $IdData
        );
        $masa_pajak_aktif = $this->db->get_where('tbl_faktur_respon',$where);

        if($masa_pajak_aktif->num_rows() == 0){
            $masa_pajak_aktif = "" ;
        }else{

            $masa_pajak_aktif = $masa_pajak_aktif->row()->masa_pajak ;
            if($masa_pajak_aktif != ""){
                $parts = explode('-', $masa_pajak_aktif);
                $MonthName = getIndonesianMonthName($parts[1]);
                $masa_pajak_aktif = $MonthName." ".$parts[0];
            }
            
        }


        $arr1 = array('' => 'Pilih Masa Pajak') ;
        $arr2 = $this->generateDateArray() ;
        $arry_masa_pajak = array_merge($arr1,$arr2);

        $masa_pajak = ComboNonDb($arry_masa_pajak, 'masa_pajak_edit', $masa_pajak_aktif, 'select2_modal');

        $comp = array(
            'masa_pajak_edit' => $masa_pajak,
            'IdData' => $IdData,
            'masa_pajak_aktif' => $masa_pajak_aktif,
        );

        $this->load->view('edit_tglfaktur',$comp);
    }

    function c_update_masafaktur(){
        $IdDataE = $this->input->post('IdDataE');
        $masa_pajak_edit = $this->input->post('masa_pajak_edit');

        $formattedDate = $this->convertIndonesianMonthToDate($masa_pajak_edit);

        // $comp = array(
        //     'msg' => 'Tidak',
        //     'pesan' => 'Update Masa Pajak Gagal..!!',
        //     'formattedDate' => $formattedDate,
        //     'masa_pajak_edit' => $masa_pajak_edit,
        // );
        // echo json_encode($comp); die;

        $data = array(
            'masa_pajak' => $formattedDate,
            'edited_on' => tanggal_sekarang(),
            'edited_by' => 'user',
        );

        $where = array(
            'id' => $IdDataE
        );

        $exequery = $this->m_function->update_data('tbl_faktur_respon',$data,$where);

        if(!$exequery >= 1){
            $comp = array(
                'msg' => 'Tidak',
                'pesan' => 'Update Masa Pajak Gagal..!!',
            );
            echo json_encode($comp); die;
        }


        $comp = array(
            'msg' => 'Ya',
            'IdDataE' => $IdDataE,
            'masa_pajak' => $masa_pajak_edit,
            'formattedDate' => $formattedDate,
            'pesan' => 'Update Masa Pajak Berhasil..',
        );

        echo json_encode($comp);
    }

    // function export() {
    //     // Ambil data dari database
    //     $this->db->select('id, nama, email'); // Sesuaikan field sesuai kebutuhan
    //     $query = $this->db->get('users'); // Ganti dengan tabel yang ingin diexport

    //     $delimiter = ",";
    //     $newline = "\r\n";
    //     $enclosure = '"';

    //     // Load DB utility untuk export ke CSV
    //     $this->load->dbutil();
    //     $csv_data = $this->dbutil->csv_from_result($query, $delimiter, $newline, $enclosure);

    //     // Buat nama file CSV
    //     $filename = 'export_' . date('YmdHis') . '.csv';

    //     // Kirim file CSV ke browser untuk di-download
    //     force_download($filename, $csv_data);
    // }


    function c_exportcsvX()
     {
        $file_name = 'student_details_on_'.date('Ymd').'.csv'; 
         header("Content-Description: File Transfer"); 
         header("Content-Disposition: attachment; filename=$file_name"); 
         header("Content-Type: application/csv;");
       
         // get data 
         $this->db->select('"kdJenisTransaksi"', '"fgPengganti"'); // Sesuaikan field sesuai kebutuhan
        $query = $this->db->get('tbl_faktur_respon'); // Ganti dengan tabel yang ingin diexport

         // file creation 
         $file = fopen('php://output', 'w');
     
         $header = array("''kdJenisTransaksi''","''fgPengganti''"); 
         fputcsv($file, $header);
         foreach ($query->result_array() as $key => $value)
         { 
           fputcsv($file, $value); 
         }
         fclose($file); 
         exit; 
     }

    function c_exportcsv() {
        // Ambil data dari database
        // $this->db->select('kdJenisTransaksi, fgPengganti'); // Sesuaikan field sesuai kebutuhan
        // $query = $this->db->get('tbl_faktur_respon'); // Ganti dengan tabel yang ingin diexport

        $data = base64_decode($_GET['data']);
        $data = explode(',', $data);

        $insql = ArrayToInSql($data);

        $query = " SELECT 'FM' as 'FM',kdJenisTransaksi 'KD_JENIS_TRANSAKSI',fgPengganti 'FG_PENGGANTI',nomorFaktur 'NOMOR_FAKTUR', " ;
        $query.= " MONTH(CONCAT(masa_pajak, '-01')) 'MASA_PAJAK',substr(masa_pajak,1,4) 'TAHUN_PAJAK', " ;
        $query.= " date_format(tanggalFaktur,'%d/%m/%Y') 'TANGGAL_FAKTUR',npwpPenjual 'NPWP', " ;
        $query.= " namaPenjual 'NAMA',alamatPenjual 'ALAMAT_LENGKAP',jumlahDpp 'JUMLAH_DPP',jumlahPpn 'JUMLAH_PPN', " ;
        $query.= " jumlahPpnBm 'JUMLAH_PPNBM', " ;
        $query.= " 1 'IS_CREDITABLE' " ;
        $query.= " from tbl_faktur_respon a  " ;
        $query.= " INNER JOIN tbl_faktur_respon_detail b on a.id=b.id " ;
        $query.= " where a.flag_data=0 and b.flag_data=0 " ;

        $query.= " and a.id in ".$insql." " ;

        $query.= " GROUP BY a.id  " ;
        $query.= " ORDER BY a.id " ;


        $dataEx = $this->db->query($query);




        $delimiter = ",";
        $newline = "\r\n";
        $enclosure = '"';

        // Load DB utility untuk export ke CSV
        $this->load->dbutil();
        $csv_data = $this->dbutil->csv_from_result($dataEx, $delimiter, $newline, $enclosure);

        // print_r($csv_data);
        // die;

        // Buat nama file CSV
        $filename = 'export_' . date('YmdHis') . '.csv';

        // Kirim file CSV ke browser untuk di-download
        force_download($filename, $csv_data);
    }

    function c_exportcsvXs(){

        $data = base64_decode($_GET['data']);
        $data = explode(',', $data);

        $insql = ArrayToInSql($data);

        $query = " SELECT 'FM' as 'FM',kdJenisTransaksi 'KD_JENIS_TRANSAKSI',fgPengganti 'FG_PENGGANTI',nomorFaktur 'NOMOR_FAKTUR', " ;
        $query.= " masa_pajak 'MASA_PAJAK',masa_pajak 'TAHUN_PAJAK',tanggalFaktur 'TANGGAL_FAKTUR',npwpPenjual 'NPWP', " ;
        $query.= " namaPenjual 'NAMA',alamatPenjual 'ALAMAT_LENGKAP',jumlahDpp 'JUMLAH_DPP',jumlahPpn 'JUMLAH_PPN', " ;
        $query.= " jumlahPpnBm 'JUMLAH_PPNBM', " ;
        $query.= " 1 'IS_CREDITABLE' " ;
        $query.= " from tbl_faktur_respon a  " ;
        $query.= " INNER JOIN tbl_faktur_respon_detail b on a.id=b.id " ;
        $query.= " where a.flag_data=0 and b.flag_data=0 " ;

        $query.= " and a.id in ".$insql." " ;

        $query.= " GROUP BY a.id  " ;
        $query.= " ORDER BY a.id " ;


        $dataEx = $this->db->query($query);

        $ArrayTagFieldName = $this->db->query($query)->list_fields();

        $quotedHeaders = array_map(function($header) {
            return '' . $header . '';
        }, $ArrayTagFieldName);


        // Set header untuk file CSV
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="export_' . date('YmdHis') . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Buat file pointer
        $fp = fopen('php://output', 'w');

        fputcsv($fp, array('"ID"', '"Nama"', '"Email"'));

        fclose($fp);
        exit; // Pastikan untuk menghentikan script agar tidak ada output tambahan


        
    }

}

// //print("<pre>".print_r($quotedHeaders,true)."</pre>"); die;


        // // Set header untuk file CSV
        // header('Content-Type: text/csv');
        // header('Content-Disposition: attachment; filename="export_' . date('YmdHis') . '.csv"');
        // header('Pragma: no-cache');
        // header('Expires: 0');

        // // Buat file pointer
        // $fp = fopen('php://output', 'w');

        // // Tambahkan header kolom
        // fputcsv($fp, $ArrayTagFieldName); // Ganti sesuai dengan kolom yang diinginkan


        // foreach ($dataEx->result() as $row) {
        //     $quotedData = array_map(function($value) {
        //         return '"' . $value . '"'; // Mengapit setiap nilai dengan petik dua
        //     }, (array) $row);
        //     fputcsv($fp, $quotedData); // Menulis data ke file CSV
        // }

        // //print("<pre>".print_r($quotedData,true)."</pre>"); die;

        // // Tutup file pointer
        // fclose($fp);
        // exit; // Pastikan untuk menghentikan script agar tidak ada output tambahan