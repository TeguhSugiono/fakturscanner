<link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/dataTables.bootstrap4.css">

<div class="container-fluid">
<style type="text/css">
  #tblDataFaktur th, #tblDataFaktur td {
      /*padding: 0.20rem;*/
  }
</style>

  <div class="row justify-content-center">
    <div class="col-12">

      <div class="row">

        <div class="col-md-12 col-lg-12">
          <div class="card shadow">

            <div class="card-header">
              <strong class="card-title">Export Efaktur</strong>
            </div>

            <div class="card-body my-n2" style="margin-top:-2% !important">
              <div class="card-body">

                <div class="row">

                  <div class="col-md-4">
                    <div class="form-group mb-3">
                      <label for="npwpLawanTransaksi">NPWP</label>
                      <?=$npwpLawanTransaksi;?>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label for="npwpLawanTransaksi">Masa Pajak</label>
                      <?=$masa_pajak;?>
                    </div>
                  </div>

                </div>

                <div class="row">

                  <div class="col-md-2">
                    <div class="form-group mb-3">
                      <label for="npwpLawanTransaksi">Tgl Scan</label>
                      <input class="form-control" id="tglscan1" type="date" name="date">
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group mb-3">
                      <label for="npwpLawanTransaksi">s/d</label>
                      <input class="form-control" id="tglscan2" type="date" name="date">
                    </div>
                  </div>

                </div>
                



              </div>
            </div>

          </div>
        </div>

        <div class="col-md-12 col-lg-12" style="margin-top: 1%;">
          <div class="card shadow">

            <div class="card-body my-n2">  
              <div class="d-flex justify-content-end">
                <button type="button" id="btnExportCsv" class="btn mb-2 btn-primary"><span class="fe fe-16 fe-download mr-2"></span>Export</button>
              </div>
              

              <table class="table datatables display nowrap table-bordered" id="tblDataFaktur" style="width: 100%;">
                <thead class="thead-dark">
                  <tr>
                    <th>No</th>
                    <th>#</th>
                    <th>Masa Pajak</th>
                    <th>Kode Seri Faktur</th>
                    <th>Tanggal Faktur</th>
                    <th>Tanggal Scan</th>
                    <th>Jumlah DPP</th>
                    <th>Jumlah PPN</th>
                    <th>Pengganti</th>
                    <th>Lawan Transaksi</th>
                    <th>Status Faktur</th>
                    <th>Info</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<div id="div_modal"></div>

<script src='<?= site_url("assets/tinydash/"); ?>js/jquery.min.js'></script>
<script src='<?= site_url("assets/tinydash/"); ?>js/jquery.dataTables.min.js'></script>
<script src='<?= site_url("assets/tinydash/"); ?>js/dataTables.bootstrap4.min.js'></script>

<script type="text/javascript">
  var tblDataFaktur ;
  $(document).ready(function() {
    $("#npwpLawanTransaksi").change(function () {
      tblDataFaktur.ajax.reload();
    });

    $("#tglscan1").change(function () {
      tblDataFaktur.ajax.reload();
    });

    $("#tglscan2").change(function () {
      tblDataFaktur.ajax.reload();
    });
    $("#masa_pajak").change(function () {
      tblDataFaktur.ajax.reload();
    });
  });

  tblDataFaktur = $('#tblDataFaktur').DataTable({
    "ajax": {
        "url": "<?php echo site_url('efaktur_export/fetch_table'); ?>",
        "type": "POST",
        "cache": false,
        "beforeSend": function() {
            //$("#loading_proses_ajax").show();
        },
        "data": function(data) {

          console.log('tgl '+$('#tglscan1').val());

          data.npwpLawanTransaksi = $('#npwpLawanTransaksi').val();
          data.tglscan1 = $('#tglscan1').val();
          data.tglscan2 = $('#tglscan2').val();
          data.masa_pajak = $('#masa_pajak').val();
        },  
        "complete": function(){
            //$("#loading_proses_ajax").hide();
        },
        "dataSrc": ""
      },
      "columns": [
          { "data": null, 
              "render": function (data, type, row, meta) {
              return meta.row + 1;
              } 
          },
          { "data": "id",
            "render": function (data, type, row, meta) {
              return `
                <div class="custom-control custom-checkbox d-flex justify-content-between">
                  <input type="checkbox" class="custom-control-input checkbox-item" id="checkbox_${data}" value="${data}">
                  <label class="custom-control-label" for="checkbox_${data}"></label>
                </div>
              `;
            }
          },
          { 
            "data": "masa_pajak_format",
            "render": function (data, type, row, meta) {

              //console.log(data);

              value_id = row['id'] ;  

              var value_data = '' ;
              if(data == "null" || data == null){
                value_data = '-' ;
              }else{
                value_data = data ;
              }

              return `
                  <div class="d-flex justify-content-between">
                    <label id="${value_id}" style="width: 70px;margin-top:5px !important;text-align:center">${value_data}</label>
                    <span class="btn fe fe-24 fe-edit-2" style="margin-left: 10px !important;height: 10px !important; line-height: 8px !important; font-size: 10px !important; position: relative; top: -5px;margin-top:5px !important" id="btnMasaPajak_${value_id}"></span>
                  </div>
                `;
            }
          },
          { "data": "serifakturpajak","className": "text-center"},
          { "data": "tglfaktur"},
          { "data": "tglscan","className": "text-center",},
          { "data": "jumlahDpp","className": "text-right",
            "render": function (data, type, row, meta) {
              return convertToRupiah(data);
            }
          },
          { "data": "jumlahPpn","className": "text-right",
            "render": function (data, type, row, meta) {
              return convertToRupiah(data);
            }
          },
          { "data": "fgPengganti"},
          { "data": "namaPenjual"},
          { "data": "statusFaktur"},
          { "data": "statusFaktur"},

      ],
      "pageLength": 250,
      "order": [],
      "ordering": false,
      "scrollX": true,
      "scrollY": "300px",
      "scrollCollapse": true,
      "searching"     : false,
      "bLengthChange" : false,
  });

  $('#tblDataFaktur').on('click', '[id^=btnMasaPajak_]', function() {
      let buttonWithId = $(this).attr('id');
      
      var IdData = buttonWithId.split('_')[1];

      url = '<?php echo site_url('efaktur_export/edit_masafaktur') ?>';
      data = {IdData:IdData} ;
      divform = "#div_modal" ;
      idmodal = "#modalmasapajak" ;        
      createmodal(url,data,divform,idmodal); 

  });

  function convertToRupiah (angka) { 
    var rupiah = '';        
    var angkarev = angka.toString().split('').reverse().join('');
    for(var i = 0; i < angkarev.length; i++) if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.';
    return rupiah.split('',rupiah.length-1).reverse().join('');
  }

  
  $('#btnExportCsv').click(function() {

    let selectedItems = getCheckedData();
    
    if(selectedItems.length == 0){
      alert("Belum Ada Data Yang Dipilih di Table..!!", {
        type: "primary",
        title: "Notifications"
      });
      return ;
    }

    var page = "<?php echo base_url(); ?>efaktur_export/exportcsv?data="+btoa(selectedItems) ;
    window.open(page);

  });

  function getCheckedData() {
    let checkedData = [];
    
    $('.checkbox-item:checked').each(function() {
      checkedData.push($(this).val());
    });

    return checkedData;
  }

  // function KeyPressEnter(event, IdElement) {

  //   if (event.keyCode == 13) {

  //     var text;

  //     if (IdElement == "http_scan") {

  //       text = $('#' + IdElement).val();
  //       var url = '<?php echo site_url('scan_barcode/qrscan') ?>';
  //       var data = {http_scan:text} ;
  //       var pesan = 'qrscan Error...';

  //       //$(".loading_proses_ajax_modal").show();

  //       ajax_proses_loading(url, data, pesan)
  //       .then(function (dataok) {

  //         console.log(dataok);
  //         $('#http_scan').val("");

  //       }).catch(function (error) {
  //           //$(".loading_proses_ajax_modal").hide();
  //           console.log(error);
  //           alert(pesan) ;

  //       });

  //     }
      
  //     // Lakukan sesuatu dengan variabel 'text' di sini jika diperlukan
  //   }
  // }






</script>