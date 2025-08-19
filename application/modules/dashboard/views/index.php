<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?= site_url('assets/tinydash/assets/'); ?>images/logofaktur1.png">
    <title>Faktur Scanner</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/simplebar.css">
    <!-- Fonts CSS -->
    <link href="<?= site_url('assets/tinydash/'); ?>css/css2.css" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/feather.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/select2.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/dropzone.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/uppy.min.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/jquery.steps.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/jquery.timepicker.css">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/quill.snow.css">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/daterangepicker.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/app-light.css" id="lightTheme">
    <link rel="stylesheet" href="<?= site_url('assets/tinydash/'); ?>css/app-dark.css" id="darkTheme" disabled>
  </head>
  <body class="horizontal light  ">
    <div class="wrapper">
      <nav class="navbar navbar-expand-lg navbar-light bg-white flex-row border-bottom shadow">
        <div class="container-fluid">
          <a class="navbar-brand mx-lg-1 mr-0" href="<?=site_url();?>">
            <img style="width:120px !important;height:45px !important" id="logo" class="navbar-brand-img brand-sm" src="<?= site_url('assets/tinydash/assets/'); ?>images/logofaktur3.png" alt="Logo">
          </a>
          <!-- <a class="navbar-brand mx-lg-1 mr-0" href="<?=site_url();?>">
            <img id="logo" class="navbar-brand-img brand-sm" src="<?= site_url('assets/tinydash/assets/'); ?>images/logofaktur.png" alt="Logo">
            <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
              <g>
                <polygon class="st0" points="78,105 15,105 24,87 87,87  " />
                <polygon class="st0" points="96,69 33,69 42,51 105,51   " />
                <polygon class="st0" points="78,33 15,33 24,15 87,15  " />
              </g>
            </svg>
          </a> -->
          <button class="navbar-toggler mt-2 mr-auto toggle-sidebar text-muted">
            <i class="fe fe-menu navbar-toggler-icon"></i>
          </button>
          <div class="navbar-slide bg-white ml-lg-4" id="navbarSupportedContent">
            <a href="#" class="btn toggle-sidebar d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
              <i class="fe fe-x"><span class="sr-only"></span></i>
            </a>
            <ul class="navbar-nav mr-auto">
              <li class="nav-item">
                <a class="nav-link" href="<?=site_url('scan_barcode');?>">
                  <span class="ml-lg-2">Scan QR</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?=site_url('efaktur_export');?>">
                  <span class="ml-lg-2">Efaktur Export</span>
                </a>
              </li>
            </ul>
          </div>
          <div class="form-inline ml-md-auto d-none d-lg-flex text-muted"></div>

          <ul class="navbar-nav d-flex flex-row">

            <li class="nav-item dropdown ml-lg-0">
              <a class="nav-link dropdown-toggle text-muted" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="avatar avatar-sm mt-2">
                  <img src="<?= site_url('assets/tinydash/'); ?>assets/avatars/face-1.jpg" alt="..." class="avatar-img rounded-circle">
                </span>
              </a>
<!--               <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <li class="nav-item">
                  <a class="nav-link pl-3" href="#">Settings</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link pl-3" href="#">Profile</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link pl-3" href="#">Activities</a>
                </li>
              </ul> -->
            </li>
          </ul>

        </div>
      </nav>
      
      <main role="main" class="main-content">
        <?php $this->load->view($content); ?>
      </main> <!-- main -->
    </div> <!-- .wrapper -->
    <script src="<?= site_url('assets/tinydash/'); ?>js/jquery.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/popper.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/moment.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/bootstrap.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/simplebar.min.js"></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/daterangepicker.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/jquery.stickOnScroll.js'></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/tinycolor-min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/config.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/d3.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/topojson.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/datamaps.all.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/datamaps-zoomto.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/datamaps.custom.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/Chart.min.js"></script>
<!--     <script>
      Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
      Chart.defaults.global.defaultFontColor = colors.mutedColor;
    </script> -->
    <script src="<?= site_url('assets/tinydash/'); ?>js/gauge.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/jquery.sparkline.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/apexcharts.min.js"></script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/apexcharts.custom.js"></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/jquery.mask.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/select2.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/jquery.steps.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/jquery.validate.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/jquery.timepicker.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/dropzone.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/uppy.min.js'></script>
    <script src='<?= site_url("assets/tinydash/"); ?>js/quill.min.js'></script>
    <script>

        

      function ajax_proses_loading(url, data, pesan) {
        return new Promise(function (resolve, reject) {
            $.ajax({
                url: url,
                type: "POST",
                data: data,
                dataType: "JSON",
                success: function (data) {
                    resolve(data);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    var dataError = {
                        pesan: pesan
                    };
                    reject(dataError);
                }
            });
        });
      }

      function createmodal(url,data,divform,idmodal){
        $.post(url,data,
        function (xx) {
            $(divform).html(xx);
            $(idmodal).modal({show: true, backdrop: 'static'});
        }); 
      }


      $('.select2').select2(
      {
        theme: 'bootstrap4',
      });
      $('.select2-multi').select2(
      {
        multiple: true,
        theme: 'bootstrap4',
      });
      // $('.drgpicker').daterangepicker(
      // {
      //   singleDatePicker: true,
      //   timePicker: false,
      //   showDropdowns: true,
      //   locale:
      //   {
      //     format: 'MM/DD/YYYY'
      //   }
      // });
      $('.time-input').timepicker(
      {
        'scrollDefault': 'now',
        'zindex': '9999'
      });
      if ($('.datetimes').length)
      {
        $('.datetimes').daterangepicker(
        {
          timePicker: true,
          startDate: moment().startOf('hour'),
          endDate: moment().startOf('hour').add(32, 'hour'),
          locale:
          {
            format: 'M/DD hh:mm A'
          }
        });
      }
      var start = moment().subtract(29, 'days');
      var end = moment();

      function cb(start, end)
      {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
      }
      $('#reportrange').daterangepicker(
      {
        startDate: start,
        endDate: end,
        ranges:
        {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
      }, cb);
      cb(start, end);
      $('.input-placeholder').mask("00/00/0000",
      {
        placeholder: "__/__/____"
      });
      $('.input-zip').mask('00000-000',
      {
        placeholder: "____-___"
      });
      $('.input-money').mask("#.##0,00",
      {
        reverse: true
      });
      $('.input-phoneus').mask('(000) 000-0000');
      $('.input-mixed').mask('AAA 000-S0S');
      $('.input-ip').mask('0ZZ.0ZZ.0ZZ.0ZZ',
      {
        translation:
        {
          'Z':
          {
            pattern: /[0-9]/,
            optional: true
          }
        },
        placeholder: "___.___.___.___"
      });

      var editor = document.getElementById('editor');
      if (editor)
      {
        var toolbarOptions = [
          [
          {
            'font': []
          }],
          [
          {
            'header': [1, 2, 3, 4, 5, 6, false]
          }],
          ['bold', 'italic', 'underline', 'strike'],
          ['blockquote', 'code-block'],
          [
          {
            'header': 1
          },
          {
            'header': 2
          }],
          [
          {
            'list': 'ordered'
          },
          {
            'list': 'bullet'
          }],
          [
          {
            'script': 'sub'
          },
          {
            'script': 'super'
          }],
          [
          {
            'indent': '-1'
          },
          {
            'indent': '+1'
          }], 
          [
          {
            'direction': 'rtl'
          }],
          [
          {
            'color': []
          },
          {
            'background': []
          }], 
          [
          {
            'align': []
          }],
          ['clean'] 
        ];
        var quill = new Quill(editor,
        {
          modules:
          {
            toolbar: toolbarOptions
          },
          theme: 'snow'
        });
      }

      (function()
      {
        'use strict';
        window.addEventListener('load', function()
        {

          var forms = document.getElementsByClassName('needs-validation');

          var validation = Array.prototype.filter.call(forms, function(form)
          {
            form.addEventListener('submit', function(event)
            {
              if (form.checkValidity() === false)
              {
                event.preventDefault();
                event.stopPropagation();
              }
              form.classList.add('was-validated');
            }, false);
          });
        }, false);
      })();
    </script>
    <script>
      var uptarg = document.getElementById('drag-drop-area');
      if (uptarg)
      {
        var uppy = Uppy.Core().use(Uppy.Dashboard,
        {
          inline: true,
          target: uptarg,
          proudlyDisplayPoweredByUppy: false,
          theme: 'dark',
          width: 770,
          height: 210,
          plugins: ['Webcam']
        }).use(Uppy.Tus,
        {
          endpoint: 'https://master.tus.io/files/'
        });
        uppy.on('complete', (result) =>
        {
          console.log('Upload complete! We’ve uploaded these files:', result.successful)
        });
      }
    </script>
    <script src="<?= site_url('assets/tinydash/'); ?>js/apps.js"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];

      function gtag()
      {
        dataLayer.push(arguments);
      }
      gtag('<?= site_url("assets/tinydash/"); ?>js', new Date());
      gtag('config', 'UA-56159088-1');
    </script>
  </body>
</html>