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
            Daftar Kelas
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Daftar Kelas</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'tambah' ?>" class="btn btn-primary btn-sm">Tambah Data</a>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example1" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Nama Kelas</th>
                      				<th>Tingkat</th>
                      				<th>Fase</th>
                      				<th>Wali Kelas</th>
                      				<th>Jumlah Siswa</th>
                      				<th>Jumlah Mapel</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' ORDER BY id_tingkat, id_kelas ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      				$tingkat = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tingkat WHERE id_tingkat='$rkelas[id_tingkat]'"));
                      				
                      				$guru = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$rkelas[id_user]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rkelas['nama_kelas'] ?></td>
                      				<td><?php echo $tingkat['tingkat'] ?></td>
                      				<td><?php echo $tingkat['fase'] ?></td>
                      				<td><?php echo $guru['nama'] ?></td>
                      				<td>
                      					<?php  
                      					echo
                      					$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rkelas[id_kelas]'"));
                      					?>
                      					Siswa
                      				</td>
                      				<td>
                      					<?php  
                      					echo
                      					$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rkelas[id_kelas]'"));
                      					?>
                      					Mata Pelajaran
                      				</td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'edit' ?>&dataID=<?php echo $rkelas['id_kelas'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      		
                      				</td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->

    	<?php }elseif($_GET['filter']=="edit"){ 

    	$datakelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]'"));

    	$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]'"));
    	?>
    	<section class="content-header">
          <h1>
            Laporan Pendidikan
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">laporan Pendidikan</li>
          </ol>
        </section>


        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Nilai Kelas <?php echo $datakelas['nama_kelas'] ?></h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                    	<p>
                    		<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&action=<?php echo 'daftar-nilai' ?>&dataID=<?php echo $_GET['dataID'] ?>" class="btn btn-primary btn-sm">Daftar Nilai</a>
                    		<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&action=<?php echo 'dokumen-rapor' ?>&dataID=<?php echo $_GET['dataID'] ?>" class="btn btn-primary btn-sm">Dokumen Raport</a>
                    	</p>

                    	<?php if(empty($_GET['action']) or $_GET['action']=="daftar-nilai"){  

                    	mysqli_query($mysqli,"DELETE FROM nilai_mapel WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'");

                    	mysqli_query($mysqli,"DELETE FROM nilai_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'");


                    	$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]'");
                    	while ($rsiswa = mysqli_fetch_array($siswa)) {

                    		$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
	                      	JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
	                      	WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut ASC");
	                      	while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {

	                      		$jumlahtp = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]'"));

	                      		$jumlahnilaiformatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS jumlah_nilai_formatif FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]'"));

	                      		$nilaiformatif = round($jumlahnilaiformatif['jumlah_nilai_formatif']/$jumlahtp);

	                      		$datanilaisumatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_as WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]'"));

	                      		$nilaias = $datanilaisumatif['nilai'];

	                      		$nilaimapel = round(($nilaias));

	                      		mysqli_query($mysqli,"INSERT INTO nilai_mapel SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$datakelas[id_kelas]', id_mapel='$rmapelkelas[id_mapel]', id_siswa='$rsiswa[id_siswa]', nilai='$nilaimapel'");

	                      	}

	                      	$jumlahnilaimapel = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS jumlah_nilai_mapel FROM nilai_mapel WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_siswa='$rsiswa[id_siswa]'"));
	                      	$datajumlah = $jumlahnilaimapel['jumlah_nilai_mapel'];

	                      	$nilaikelas = round(($datajumlah/$jumlahmapel));

	                      	mysqli_query($mysqli,"INSERT INTO nilai_kelas SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$datakelas[id_kelas]', id_siswa='$rsiswa[id_siswa]', nilai='$nilaikelas'");


                    		
                    	}

                    	mysqli_query($mysqli,"DELETE FROM nilai_mapel WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND nilai='0'");

                    	mysqli_query($mysqli,"DELETE FROM nilai_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND nilai='0'");

                    	?>


                      	<table id="example2" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th rowspan="2" style="text-align: center; vertical-align: middle;">No</th>
                      				<th rowspan="2" style="text-align: center; vertical-align: middle;">Nama Siswa</th>
                      				<th colspan="<?php echo $jumlahmapel ?>" style="text-align: center;">Mata Pelajaran</th>
                      				<th rowspan="2" style="text-align: center; vertical-align: middle;">Nilai Akhir</th>
                      			</tr>
                      			<tr>
                      				<?php  
                      				$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
                      				JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
                      				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut ASC");
                      				while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {
                      				?>
                      				<th style="text-align: center;"><?php echo $rmapelkelas['s_mapel'] ?></th>
                      				<?php } ?>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                      			JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY nama_siswa ASC");
                      			while($rsiswa = mysqli_fetch_array($siswa)){
                      				$nilaikelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_siswa='$rsiswa[id_siswa]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rsiswa['nama_siswa'] ?></td>
                      				<?php  
                      				$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
                      				JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
                      				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut ASC");
                      				while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {
                      					$nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_mapel WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' AND id_mapel='$rmapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]'"));
                      				?>
                      				<td style="text-align: center;"><?php echo $nilai['nilai'] ?></td>
                      				<?php } ?>
                      				<td style="text-align: center;"><?php echo $nilaikelas['nilai'] ?></td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>




                      	<?php }elseif($_GET['action']=="dokumen-rapor"){  ?>


                      	<table id="example2" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th style="text-align: center; vertical-align: middle;">No</th>
                      				<th style="text-align: center; vertical-align: middle;">Nama Siswa</th>
                      				<th style="text-align: center; vertical-align: middle;">Cover</th>
                      				<th style="text-align: center; vertical-align: middle;">Identitas</th>
                      				<th style="text-align: center; vertical-align: middle;">Nilai MID</th>
                      				<th style="text-align: center; vertical-align: middle;">Nilai Semester</th>
                      				<th style="text-align: center; vertical-align: middle;">Nilai Proyek</th>
                      			</tr>
                      			
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                      			JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY nama_siswa ASC");
                      			while($rsiswa = mysqli_fetch_array($siswa)){
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rsiswa['nama_siswa'] ?></td>
                      				<td style="text-align: center;"><a href="../asset/download/laporan-pendidikan-cover.php?dataID=<?php echo $rsiswa['id_siswa'] ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</a></td>

                      				<td style="text-align: center;"><a href="../asset/download/laporan-pendidikan-identitas.php?dataID=<?php echo $rsiswa['id_siswa'] ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</a></td>

                      				<td style="text-align: center;"><a href="../asset/download/laporan-pendidikan-middle.php?dataID=<?php echo $rsiswa['id_siswa'] ?>&kelasID=<?php echo $rsiswa['id_kelas'] ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</a></td>

                      				<td style="text-align: center;"><a href="../asset/download/laporan-pendidikan-intra.php?dataID=<?php echo $rsiswa['id_siswa'] ?>&kelasID=<?php echo $rsiswa['id_kelas'] ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</a></td>

                      				<td style="text-align: center;"><a href="../asset/download/laporan-pendidikan-p5ppra.php?dataID=<?php echo $rsiswa['id_siswa'] ?>&kelasID=<?php echo $rsiswa['id_kelas'] ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</a></td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>

                      	
                      	<?php } ?>









                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->
    	<?php } ?>
        	


<?php } ?>