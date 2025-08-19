<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-12">

      <div class="row">

        <div class="col-md-12 col-lg-12">
          <div class="card shadow">

            <div class="card-header">
              <strong class="card-title">Scan QR Barcode</strong>
            </div>

            <div class="card-body my-n2">
              <div class="card-body">
                <div class="row">

                  <div class="col-md-12">
                    <div class="form-group mb-3">
                      <label for="http_scan">Scan Disini</label>
                      <input type="text" id="http_scan" class="form-control" placeholder="Scan QR Barcode" autofocus onkeypress="KeyPressEnter(event,this.id)">
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="alert alert-success" role="alert"><label id="hasilscan">Jumlah Data Yang Berhasil Dikreditkan Hari ini = 0</label></div>
                  </div>

<!--                     <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label for="example-helping">Helping text</label>
                      <input type="text" id="example-helping" class="form-control" placeholder="Input with helping text">
                      <span class="help-block"><small>A block of help text that breaks onto a new line.</small></span>
                    </div>
                    <div class="form-group mb-3">
                      <label for="example-readonly">Readonly</label>
                      <input type="text" id="example-readonly" class="form-control" readonly="" value="Readonly value">
                    </div>
                    <div class="form-group mb-3">
                      <label for="example-disable">Disabled</label>
                      <input type="text" class="form-control" id="example-disable" disabled="" value="Disabled value">
                    </div>
                    <div class="form-group mb-3">
                      <label for="example-static">Static control</label>
                      <input type="text" readonly="" class="form-control-plaintext" id="example-static" value="j@example.com">
                    </div>
                  </div> -->

                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<script src='<?= site_url("assets/tinydash/"); ?>js/jquery.min.js'></script>

<script type="text/javascript">

  var hasilscan = "<?=$jmlscan;?>" ;
  $('#hasilscan').text('Jumlah Data Yang Berhasil Dikreditkan Hari ini = '+hasilscan);


  function KeyPressEnter(event, IdElement) {

    if (event.keyCode == 13) {

      var text;

      if (IdElement == "http_scan") {

        text = $('#' + IdElement).val();
        var url = '<?php echo site_url('scan_barcode/qrscan') ?>';
        var data = {http_scan:text} ;
        var pesan = 'Barcode QrCode Tidak Valid..!!';

        //$(".loading_proses_ajax_modal").show();

        ajax_proses_loading(url, data, pesan)
        .then(function (dataok) {

          console.log(dataok);

          if(dataok.msg != "Ya"){
            alert(dataok.pesan) ;
            $('#http_scan').val("");
            return;
          }

          
          $('#http_scan').val("");
          $('#hasilscan').text('Jumlah Data Yang Berhasil Dikreditkan Hari ini = '+dataok.jmlscan);

        }).catch(function (error) {
            //$(".loading_proses_ajax_modal").hide();
            console.log(error);
            $('#http_scan').val("");
            alert(pesan) ;

        });

      }
      
      // Lakukan sesuatu dengan variabel 'text' di sini jika diperlukan
    }
  }






</script>