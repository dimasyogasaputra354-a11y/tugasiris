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

        <?php if($_SESSION['jabatan']==4){ ?>
        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-blue">
                <div class="inner">
                  <h3><?php echo $sekolah['npsn'] ?></h3>
                  <p>Data Lembaga</p>
                </div>
                <div class="icon">
                  <i class="fa fa-university"></i>
                </div>
                <a href="?pages=data-pokok" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3>
                      <?php
                      echo $jumlahguru = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$user[id_sekolah]'"));
                      ?>
                  </h3>
                  <p>GURU</p>
                </div>
                <div class="icon">
                  <i class="fa fa-users"></i>
                </div>
                <a href="?pages=ketenagaan" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3>
                      <?php
                      echo $jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_sekolah='$user[id_sekolah]'"));
                      ?>
                  </h3>
                  <p>Kesiswaan</p>
                </div>
                <div class="icon">
                  <i class="fa fa-graduation-cap"></i>
                </div>
                <a href="?pages=kesiswaan" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3>
                      <?php
                      echo $jumlahkelas = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_sekolah='$user[id_sekolah]'"));
                      ?>
                  </h3>
                  <p>R. Belajar</p>
                </div>
                <div class="icon">
                  <i class="fa fa-cube"></i>
                </div>
                <a href="?pages=rombongan-belajar" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
          </div><!-- /.row -->
          <!-- Main row -->
        </section><!-- /.content -->


    	<?php }elseif($_SESSION['jabatan']==3 and $jumlahwali == 0){ ?>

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
	                  	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));
	                  	?>
	                  </h3>
	                  <p>Kelas Ampuh</p>
	                </div>
	                <div class="icon">
	                  <i class="fa fa-calendar"></i>
	                </div>
	                <a href="?pages=kelas-ampuh" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
	              </div>
	            </div><!-- ./col -->
	          </div>
	    	</section>

    	<?php }elseif($_SESSION['jabatan']==3 and $jumlahwali > 0){ 
    	
    	$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));

    	?>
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
	                  	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));
	                  	?>
	                  </h3>
	                  <p>Kelas Ampuh</p>
	                </div>
	                <div class="icon">
	                  <i class="fa fa-calendar"></i>
	                </div>
	                <a href="?pages=kelas-ampuh" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
	              </div>
	            </div><!-- ./col -->


	            <div class="col-lg-3 col-xs-6">
	              <!-- small box -->
	              <div class="small-box bg-red">
	                <div class="inner">
	                  <h3>
	                  	<?php  
	                  	echo
	                  	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]'"));
	                  	?>
	                  </h3>
	                  <p>Pembelajaran <?php echo $kelas['nama_kelas'] ?></p>
	                </div>
	                <div class="icon">
	                  <i class="fa fa-book"></i>
	                </div>
	                <a href="?pages=pembelajaran-kelas" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
	              </div>
	            </div><!-- ./col -->


	            <div class="col-lg-3 col-xs-6">
	              <!-- small box -->
	              <div class="small-box bg-orange">
	                <div class="inner">
	                  <h3>
	                  	<?php  
	                  	echo
	                  	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]'"));
	                  	?>
	                  </h3>
	                  <p>Absensi <?php echo $kelas['nama_kelas'] ?></p>
	                </div>
	                <div class="icon">
	                  <i class="fa fa-calendar"></i>
	                </div>
	                <a href="?pages=presensi-kelas" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
	              </div>
	            </div><!-- ./col -->


	            <div class="col-lg-3 col-xs-6">
	              <!-- small box -->
	              <div class="small-box bg-green">
	                <div class="inner">
	                  <h3>
	                  	<?php  
	                  	echo
	                  	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]'"));
	                  	?>
	                  </h3>
	                  <p>Proyek  <?php echo $kelas['nama_kelas'] ?></p>
	                </div>
	                <div class="icon">
	                  <i class="fa fa-cube"></i>
	                </div>
	                <a href="?pages=proyek-kelas" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
	              </div>
	            </div><!-- ./col -->

	          </div>

	          <div class="row">
	          <div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Progress Input Nilai Kelas</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<div id="verticalBarChart" style="min-height: 600px;" class="echart"></div>

                      	<?php  
                      	$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
                      	JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
                      	WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut DESC");
                      	while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {
                      		
                      		$namakelas = $datakelas['nama_kelas'];
                      		$namamapel = $rmapelkelas['s_mapel'];

                      		$namatampil = $namamapel."-".$namakelas;
                      		$namakelastampil .= "'$namatampil'". ", ";
                      		

                      		//dataformatif

                      		$jumlahtp = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));

                      		if($rmapelkelas['id_kelompok']==1){
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'"));
                      		}else{
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));
                      		}

                      		$jumlahdataseharusnya = $jumlahsiswa*$jumlahtp;

                      		$jumlahinput = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));

                      		$perseninput = (($jumlahinput/$jumlahdataseharusnya)*100);
                      		$perseninputtampilformatif .= "'$perseninput'". ", ";

                      		//mid 

                      		if($rmapelkelas['id_kelompok']==1){
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'"));
                      		}else{
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));
                      		}

                      		$jumlahinputmid = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_mid WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));

                      		$perseninputmid = (($jumlahinputmid/$jumlahsiswa)*100);
                      		$perseninputtampilmid .= "'$perseninputmid'". ", ";


                      		//as


                      		if($rmapelkelas['id_kelompok']==1){
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'"));
                      		}else{
                      			$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));
                      		}

                      		$jumlahinputas = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_as WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));

                      		$perseninputas = (($jumlahinputas/$jumlahsiswa)*100);
                      		$perseninputtampilas .= "'$perseninputas'". ", ";


                      	}
                      	?>


                      	<script>
		                document.addEventListener("DOMContentLoaded", () => {
		                  echarts.init(document.querySelector("#verticalBarChart")).setOption({
		                    title: {
		                      text: 'Assesmen Population'
		                    },
		                    tooltip: {
		                      trigger: 'axis',
		                      axisPointer: {
		                        type: 'shadow'
		                      }
		                    },
		                    legend: {},
		                    grid: {
		                      left: '3%',
		                      right: '4%',
		                      bottom: '3%',
		                      containLabel: true
		                    },
		                    xAxis: {
		                      type: 'value',
		                      boundaryGap: [0, 0.01]
		                    },
		                    yAxis: {
		                      type: 'category',
		                      data: [<?php echo $namakelastampil; ?>]
		                    },
		                    series: [{
		                        name: 'Formatif',
		                        type: 'bar',
		                        data: [<?php echo $perseninputtampilformatif; ?>]
		                      },
		                      {
		                        name: 'Sumaitf MID',
		                        type: 'bar',
		                        data: [<?php echo $perseninputtampilmid; ?>]
		                      },
		                      {
		                        name: 'Sumaitf AS',
		                        type: 'bar',
		                        data: [<?php echo $perseninputtampilas; ?>]
		                      }
		                    ]
		                  });
		                });
		              </script>


                    </div>


                    </div>



	    	</section>


	    



    	<?php } ?>

<?php } ?>