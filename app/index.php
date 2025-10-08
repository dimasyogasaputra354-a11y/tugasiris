<?php
session_start();
ob_start();
error_reporting(0);

if (empty($_SESSION['id_user']) or empty($_SESSION['jabatan'])) {
?><script type="text/javascript">
    alert('Sesi anda Telah Habis, Harap Login Kembali.');
    window.location.href = "../pages/";
  </script><?php
          } else {

            include "../config/function_antiinjection.php";
            include "../config/koneksi.php";
            include "../config/kode.php";


            if ($_SESSION['jabatan'] == 9) {
            ?><script type="text/javascript">
      window.location.href = "../admin/";
    </script><?php
            } else {


              $user = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));
              $sekolah = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM sekolah WHERE id_sekolah='$user[id_sekolah]'"));
              $level = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM level WHERE id_level='$_SESSION[jabatan]'"));
              $kepala = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM kepala_sekolah WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));


              $jumlahwali = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));

              if ($jumlahwali > 0) {
                $datakelas = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));
              }
            }
              ?>



  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="UTF-8">
    <title>SISKOM</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.4 -->
    <link href="../asset/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Ionicons 2.0.0 -->
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="../asset/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link href="../asset/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="../asset/plugins/iCheck/flat/blue.css" rel="stylesheet" type="text/css" />
    <!-- Morris chart -->
    <link href="../asset/plugins/morris/morris.css" rel="stylesheet" type="text/css" />
    <!-- jvectormap -->
    <link href="../asset/plugins/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <!-- Date Picker -->
    <link href="../asset/plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />
    <!-- Daterange picker -->
    <link href="../asset/plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- bootstrap wysihtml5 - text editor -->
    <link href="../asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
    <link href="../asset/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>

  <body class="skin-yellow sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b>A</b>MA</span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>AKADEMIK PONPES</b></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!-- Messages: style can be found in dropdown.less-->

              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="../asset/dist/img/<?php if (empty($sekolah['logo'])) {
                                                  echo "logo.png";
                                                } else {
                                                  echo $sekolah['logo'];
                                                } ?>" class="user-image" alt="User Image" />
                  <span class="xs"><?php echo $user['nama'] ?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="../asset/dist/img/<?php if (empty($sekolah['logo'])) {
                                                    echo "logo.png";
                                                  } else {
                                                    echo $sekolah['logo'];
                                                  } ?>" class="img-circle" alt="User Image" />
                    <p>
                      <?php echo $user['nama'] ?> - Web Developer
                      <small>Member since Nov. 2012</small>
                    </p>
                  </li>
                  <!-- Menu Body -->

                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="#" class="btn btn-default btn-flat">Profile</a>
                    </div>
                    <div class="pull-right">
                      <a href="?pages=sign-out" class="btn btn-default btn-flat">Sign out</a>
                    </div>
                  </li>
                </ul>
              </li>

            </ul>
          </div>
        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="text-center">
              <img src="../asset/dist/img/<?php if (empty($sekolah['logo'])) {
                                              echo "logo.png";
                                            } else {
                                              echo $sekolah['logo'];
                                            } ?>" alt="User Image" style="width: 50%;" />
            </div>
            <br>
            <div class="text-center">
              <p style="color: white;"><?php echo $user['nama'] ?></p>
            </div>
          </div>
          <!-- search form -->

          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>
            <li class="active treeview">
              <a href="../app/">
                <i class="fa fa-home"></i> <span>Beranda</span>
              </a>
            </li>

            <?php if ($_SESSION['jabatan'] == 4) { ?>

              <li class="treeview">
                <a href="#">
                  <i class="fa fa-university"></i>
                  <span>Lembaga</span>
                </a>
                <ul class="treeview-menu">
                  <li><a href="?pages=data-pokok"><i class="fa fa-circle-o"></i> Data Pokok Lembaga</a></li>
                  <li><a href="?pages=ketenagaan"><i class="fa fa-circle-o"></i> Ketenagaan</a></li>
                  <li><a href="?pages=kesiswaan"><i class="fa fa-circle-o"></i> Kesiswaan</a></li>
                  <li><a href="?pages=mata-pelajaran"><i class="fa fa-circle-o"></i> Mata Pelajaran</a></li>
                  <li><a href="?pages=rombongan-belajar"><i class="fa fa-circle-o"></i> Rombongan Belajar</a></li>
                  <li><a href="?pages=ekstrakurikuler"><i class="fa fa-circle-o"></i> Ekstrakurikuler</a></li>

                </ul>
              </li>
              <li>
                <a href="?pages=mapel-siswa">
                  <i class="fa fa-cube"></i> <span>Mata Pelajaran Pilihan Siswa</span>
                </a>
              </li>

              <li>
                <a href="?pages=laporan-pendidikan">
                  <i class="fa fa-graduation-cap"></i> <span>Laporan Pendidikan</span>
                </a>
              </li>


            <?php } elseif ($_SESSION['jabatan'] == 3 and $jumlahwali == 0) { ?>
              <li>
                <a href="?pages=kelas-ampuh">
                  <i class="fa fa-calendar"></i> <span>Kelas Ampuh</span>
                </a>
              </li>
            <?php } elseif ($_SESSION['jabatan'] == 3 and $jumlahwali > 0) { ?>
              <li>
                <a href="?pages=kelas-ampuh">
                  <i class="fa fa-calendar"></i> <span>Kelas Ampuh</span>
                </a>
              </li>

              <li>
                <a href="?pages=pembelajaran-kelas">
                  <i class="fa fa-cube"></i> <span>Pembelajaran Kelas</span>
                </a>
              </li>

              <li>
                <a href="?pages=proyek-kelas">
                  <i class="fa fa-cube"></i> <span>Proyek Kelas</span>
                </a>
              </li>

              <li>
                <a href="?pages=presensi-kelas">
                  <i class="fa fa-calendar"></i> <span>Presensi Kelas</span>
                </a>
              </li>

              <li>
                <a href="?pages=laporan">
                  <i class="fa fa-graduation-cap"></i> <span>Laporan Pendidikan</span>
                </a>
              </li>

            <?php } ?>
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->

        <?php
            $pages = $_GET['pages'];

            if ($pages == "") {
              include "beranda.php";
            }
            if ($pages == "data-pokok") {
              include "lembaga.php";
            }
            if ($pages == "ketenagaan") {
              include "ketenagaan.php";
            }
            if ($pages == "kesiswaan") {
              include "kesiswaan.php";
            }
            if ($pages == "rombongan-belajar") {
              include "rombongan-belajar.php";
            }
            if ($pages == "mata-pelajaran") {
              include "mata-pelajaran.php";
            }
            if ($pages == "ekstrakurikuler") {
              include "ekstrakurikuler.php";
            }
            if ($pages == "nilai-ppra") {
              include "nilai-ppra.php";
            }
            if ($pages == "mapel-siswa") {
              include "mapel-siswa.php";
            }
            if ($pages == "laporan-pendidikan") {
              include "laporan-pendidikan.php";
            }




            if ($pages == "kelas-ampuh") {
              include "kelas-ampuh.php";
            }
            if ($pages == "presensi-kelas") {
              include "presensi-kelas.php";
            }
            if ($pages == "proyek-kelas") {
              include "proyek-kelas.php";
            }
            if ($pages == "laporan") {
              include "laporan.php";
            }

            if ($pages == "pembelajaran-kelas") {
              include "pembelajaran-kelas.php";
            }






            if ($pages == "sign-out") {
              include "logout.php";
            }

        ?>


      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 1.1.0
        </div>
        <strong>Copyright &copy; 2024 <a href="">Jokam Tech | Universitas Bina Sarana Informatika</a>.</strong> All rights reserved.
      </footer>

      <!-- Control Sidebar -->

    </div><!-- ./wrapper -->

    <!-- jQuery 2.1.4 -->
    <script src="../asset/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script type="text/javascript">
      $.widget.bridge('uibutton', $.ui.button);
    </script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="../asset/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

    <script src="../asset/echarts/echarts.min.js"></script>
    <!-- Morris.js charts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="../asset/plugins/morris/morris.min.js" type="text/javascript"></script>
    <!-- Sparkline -->
    <script src="../asset/plugins/sparkline/jquery.sparkline.min.js" type="text/javascript"></script>
    <!-- jvectormap -->
    <script src="../asset/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
    <script src="../asset/plugins/jvectormap/jquery-jvectormap-world-mill-en.js" type="text/javascript"></script>
    <!-- jQuery Knob Chart -->
    <script src="../asset/plugins/knob/jquery.knob.js" type="text/javascript"></script>
    <!-- daterangepicker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js" type="text/javascript"></script>
    <script src="../asset/plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- datepicker -->
    <script src="../asset/plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
    <!-- Bootstrap WYSIHTML5 -->
    <script src="../asset/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js" type="text/javascript"></script>
    <!-- Slimscroll -->
    <script src="../asset/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- FastClick -->
    <script src="../asset/plugins/fastclick/fastclick.min.js" type="text/javascript"></script>
    <!-- AdminLTE App -->
    <script src="../asset/dist/js/app.min.js" type="text/javascript"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="../asset/dist/js/pages/dashboard.js" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="../asset/dist/js/demo.js" type="text/javascript"></script>
    <script src="../asset/plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="../asset/plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script type="text/javascript">
      $(function() {

        $("#example1").DataTable();
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": false,
          "ordering": true,
          "info": true,
          "autoWidth": false
        });

      });
    </script>
  </body>

  </html>




<?php } ?>