<?php  
session_start();
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Login Terlebih Dahulu!'); window.location.href="login.php";</script><?php
}else{
include "../asset/excel_reader/excel_reader.php";
?>
		
		<?php if(empty($_GET['filter'])){ ?>
		<section class="content-header">
          <h1>
            Grafik Pembelajaran Kelas
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Garfik Pembelajaran Kelas</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">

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
              </div><!-- /.row -->

        </section><!-- /.content -->


    	<?php } ?>
        	


<?php } ?>