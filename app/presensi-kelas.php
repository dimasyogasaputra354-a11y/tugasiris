<?php  
session_start();
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Login Terlebih Dahulu!'); window.location.href="login.php";</script><?php
}else{
include "../asset/excel_reader/excel_reader.php";

$cekkelas = mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'");
$jumlahkelas = mysqli_num_rows($cekkelas);
$datakelas = mysqli_fetch_array($cekkelas);

?>
		



		<?php if(empty($_GET['filter'])){ ?>
		<section class="content-header">
          <h1>
            Absensi Kelas <?php echo $datakelas['nama_kelas'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Absensi Kelas</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
        	<div class="row">
        		<div class="col-md-12">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Anggota Kelas</h3>
                      <div class="box-tools pull-right">
                      </div>
                    </div><!-- /.box-header -->
                    <form method="POST">
                    <div class="box-body  table-responsive">
                    	<p>
                    		<button type="submit" name="simpanabsensi" class="btn btn-primary btn-sm">Simpan Presensi</button>
                    	</p>
                      	<table class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Nama Siswa</th>
                      				<?php  
                      				$absensi = mysqli_query($mysqli,"SELECT * FROM absen ORDER BY id_absen ASC");
                      				while ($rabsensi = mysqli_fetch_array($absensi)) {
                      				?>
                      				<th><?php echo $rabsensi['absen'] ?></th>
                      				<?php } ?>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                      			JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY nama_siswa ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rkelas['nama_siswa'] ?></td>
                      				<?php  
                      				$absensi = mysqli_query($mysqli,"SELECT * FROM absen ORDER BY id_absen ASC");
                      				while ($rabsensi = mysqli_fetch_array($absensi)) {
                      					$presensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_absen='$rabsensi[id_absen]' AND id_siswa='$rkelas[id_siswa]'"));
                      				?>
                      				<td>
                      					<input type="number" name="jumlah[]" class="form-control input-sm" value="<?php echo $presensi['jumlah'] ?>">
                      					<input type="hidden" name="siswa[]" value="<?php echo $rkelas['id_siswa'] ?>">
                      					<input type="hidden" name="absen[]" value="<?php echo $rabsensi['id_absen'] ?>">
                      				</td>
                      				<?php } ?>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                    </form>

                    <?php  
                    if (isset($_POST['simpanabsensi'])) {
                    	$siswa = $_POST['siswa'];
                    	$jumlah = $_POST['jumlah'];
                    	$absen = $_POST['absen'];

                    	$jumlahsiswa = count($siswa);

                    	for ($i=0; $i <$jumlahsiswa ; $i++) { 
                    		$cekdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$siswa[$i]' AND id_absen='$absen[$i]'"));
                    		
                        if ($cekdata == 0) {
                    			$simpan = mysqli_query($mysqli,"INSERT INTO presensi SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$datakelas[id_kelas]', id_siswa='$siswa[$i]', id_absen='$absen[$i]', jumlah='$jumlah[$i]'");
                    		
                        }else{
                    			$simpan = mysqli_query($mysqli,"UPDATE presensi SET jumlah='$jumlah[$i]'WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$siswa[$i]' AND id_absen='$absen[$i]' ");
                    	}

                    	mysqli_query($mysqli,"DELETE FROM presensi WHERE jumlah='0'");
                    		
                        if ($simpan) {
                    			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
                    		}
                    	}
                    }
                    ?>


                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->



    	<?php } ?>
        	


<?php } ?>