
<div class="modal fade" id="modalmasapajak" tabindex="-1" role="dialog" aria-labelledby="verticalModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="verticalModalTitle">Edit Masa Pajak</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Masa Pajak:</label>
            <?=$masa_pajak_edit;?>
          </div>
          <!-- <div class="form-group">
            <label for="recipient-name" class="col-form-label">Recipient:</label>
            <input type="text" class="form-control" id="recipient-name">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Message:</label>
            <textarea class="form-control" id="message-text"></textarea>
          </div> -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn mb-2 btn-primary" id="btnUpdate">Save changes</button>
      </div>
    </div>
  </div>
</div>

<div id="alertContainer"></div>

<script type="text/javascript">
  var IdDataE = "<?=$IdData;?>";

  $('.select2_modal').select2(
  {
    theme: 'bootstrap4',
  });



  $('#btnUpdate').click(function() {

    // console.log($('#masa_pajak_edit').val());
    // return ;

    // alert($('#masa_pajak_edit').val()) ;

    if($('#masa_pajak_edit').val() == "" || $('#masa_pajak_edit').val() == "all"){
      alert("Masa Pajak Tidak Boleh Kosong..!!", {
        type: "primary",
        title: "Notifications"
      });
      $('#masa_pajak_edit').focus();
      return;
    }

    var url = '<?php echo site_url('efaktur_export/update_masafaktur') ?>';
    var data = {
      IdDataE:IdDataE,
      masa_pajak_edit:$('#masa_pajak_edit').val()
    } ;
    var pesan = 'update_masafaktur Error...';

    //$(".loading_proses_ajax_modal").show();

    ajax_proses_loading(url, data, pesan)
    .then(function (dataok) {

      console.log(dataok);
      if(dataok.msg != "Ya"){
        alert(dataok.pesan);
        return;
      }
      
      alert(dataok.pesan);
      $('#modalmasapajak').modal('hide');
      tblDataFaktur.ajax.reload();

    }).catch(function (error) {
        //$(".loading_proses_ajax_modal").hide();
        console.log(error);
        alert(pesan) ;

    });

  });


</script>

