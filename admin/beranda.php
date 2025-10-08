<?php  
session_start();
if (empty($_SESSION['id_user']) or empty($_SESSION['jabatan'])) {
	?><script type="text/javascript">alert('Sesi Anda Telah Habis, Silahkan Login Kembali.'); window.location.href="../pages/";</script><?php
}else{



?>
		<section class="content-header">
          <h1>
            Beranda Aplikasi
            <small>Control panel</small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Beranda Aplikasi</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-blue">
                <div class="inner">
                  <h3>
                  	<?php 
                  	echo 
                  	$jumlahsekolah = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM sekolah "));
                  	?>
                  </h3>
                  <p>Daftar Lembaga</p>
                </div>
                <div class="icon">
                  <i class="fa fa-university"></i>
                </div>
                <a href="?pages=daftar-sekolah" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            
            
          <!-- Main row -->
        </section><!-- /.content -->


<?php } ?>