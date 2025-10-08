<?php  
session_start();
error_reporting(0);
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">window.location.href="../";</script><?php
}else{

include "../../config/function_antiinjection.php";
include "../../config/koneksi.php";
include "../../config/kode.php";

$sekolah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$_SESSION[id_sekolah]'"));
$user = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));

$bulan = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM bulanan WHERE  id_bulan='$_GET[bulanID]'"));
$tahun = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran WHERE  id_tahun_pelajaran='$sekolah[tahun]'"));
$jumlahhari = $bulan['jumlah_hari'];

$jumlahdatawali = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));

if ($jumlahdatawali==1) {
	$tugastambahan = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));
}




?>

<!DOCTYPE html>
<html>
<head>
	<title><?php if($jumlahdatawali==1){ ?><?php echo "Presensi Kelas ".$tugastambahan['nama_kelas']." - ".$bulan['nama_bulan'] ?><?php }else{ ?><?php echo "Presensi Siswa - ".$bulan['nama_bulan'] ?><?php } ?></title>
</head>
<body>
	<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
		<tr>
			<td style="width: 10%; text-align: center;" rowspan="4">
				<img src="../dist/img/<?php echo $sekolah['logo'] ?>" style="width: 50%;">
			</td>
			<td style="width: 90%"><b>PEMERINTAH <?php echo strtoupper($sekolah['provinsi']) ?></b></td>
		</tr>
		<tr>
			<td style="width: 90%"><b><?php echo strtoupper($sekolah['kedinasan']) ?></b></td>
		</tr>
		<tr>
			<td style="width: 90%"><b style="font-size: 14px;"><?php echo strtoupper($sekolah['nama_sekolah']) ?></b></td>
		</tr>
		<tr>
			<td style="width: 90%"><i style="font-size: 11px;">Alamat : <?php echo $sekolah['alamat'] ?>, Desa : <?php echo $sekolah['desa'] ?>, Kec : <?php echo $sekolah['kecamatan'] ?>, Kontak : <?php echo $sekolah['kontak'] ?> <br> Email : <?php echo $sekolah['email'] ?>, Website : <?php echo $sekolah['website'] ?></i></td>
		</tr>
	</table>
	<table style="width: 100%; border-collapse: collapse; margin-top: 20px;" border="1">
		<tr>
			<td style="width: 100%; padding: 10px;">
				<table style="width: 100%; border-collapse: collapse; ">
					<tr>
						<td style="width: 100%; font-size: 16px;"><b>REKAP PRESENSI KELAS <?php echo strtoupper($tugastambahan['nama_kelas']) ?></b></td>
					</tr>
					<tr>
						<td style="width: 100%; font-size: 13px;"><b>BULAN : <?php echo strtoupper($bulan['nama_bulan']) ?></b></td>
					</tr>
					<tr>
						<td style="width: 100%; font-size: 13px;"><b>TAHUN / SEMESTER : <?php echo strtoupper($tahun['tahun_pelajaran'])." / " ?><?php if($sekolah['semester']==1){ echo "GANJIL";}else{ echo "GENAP";} ?></b></td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
	<table style="width: 100%; border-collapse: collapse; margin-top: 20px;" border="1">
		<tr>
			<td style="width: 3%; text-align: center; height: 25px;" rowspan="2">No</td>
			<td style="width: 17%; text-align: center; height: 25px;" rowspan="2">Nama Siswa</td>
			<td style="width: 10%; text-align: center; height: 25px;" rowspan="2">Kelas</td>
			<td style="text-align: center; height: 25px;" colspan="<?php echo $jumlahhari ?>">Tanggal Dalam Bulan <?php echo $bulan['nama_bulan'] ?></td>
			
		</tr>
		<tr>
			<?php  
			for ($i=1; $i <=$jumlahhari ; $i++) { 
			?>
			<td style="width: 2.2%; text-align: center; height: 25px;"><?php echo $i ?></td>
			<?php } ?>
		</tr>
		<?php 
		$nomor=1; 
		if ($jumlahdatawali==0) {
		$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
		JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' ORDER BY id_kelas, nama_siswa ASC");
		}else{
		$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
		JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' ORDER BY nama_siswa ASC");
		}
		
		while ($rsiswa = mysqli_fetch_array($siswa)) {
			$datakelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_kelas='$rsiswa[id_kelas]'"));
		?>
		<tr>
			<td style="width: 3%; text-align: center; " ><?php echo $nomor++ ?></td>
			<td style="width: 17%; " ><?php echo $rsiswa['nama_siswa'] ?></td>
			<td style="width: 10%; text-align: center;" ><?php echo $datakelas['nama_kelas'] ?></td>
			<?php  
			for ($t=1; $t <=$jumlahhari ; $t++) { 
			if ($jumlahdatawali==0) {
			$presensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_bulan='$_GET[bulanID]' AND tanggal='$t' AND id_siswa='$rsiswa[id_siswa]'"));
			}else{
			$presensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$t' AND id_siswa='$rsiswa[id_siswa]'"));
			}
			if (empty($presensi['id_absen']) and empty($presensi['jumlah'])) {
                $warna = "style='background-color:white; text-align:center; color:white; width: 2.2%;'";
                $kehadiran = "";
            }elseif($presensi['id_absen']==5 and $presensi['jumlah']==1){
            	$warna = "style='background-color:aqua; text-align:center; color:black; width: 2.2%;'";
            	$kehadiran = "H";
            }elseif($presensi['id_absen']==1 and $presensi['jumlah']==1){
            	$warna = "style='background-color:orange; text-align:center; width: 2.2%; color:white;'";
            	$kehadiran = "S";
            }elseif($presensi['id_absen']==2 and $presensi['jumlah']==1){
            	$warna = "style='background-color:green; text-align:center; width: 2.2%; color:white;'";
            	$kehadiran = "I";
            }elseif($presensi['id_absen']==3 and $presensi['jumlah']==1){
            	$warna = "style='background-color:red; text-align:center; width: 2.2%; color:white;'";
            	$kehadiran = "TB";
            }else{
            	$warna = "style='background-color:white; text-align:center; color:white; width: 2.2%;'";
            	$kehadiran = "";
            }

			?>
			<td <?php echo $warna ?>><?php echo $kehadiran ?></td>
			<?php } ?>
		</tr>
		<?php } ?>
		<tr>
			<td colspan="3" style="text-align: right; padding-right: 5px; background-color: aqua; ">Jumlah Hadir :</td>
			<?php  
			for ($j=1; $j <=$jumlahhari ; $j++) { 
			if ($jumlahdatawali==0) {
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='5'"));
			}else{
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='5'"));
			}
			
			$total = $jumlah['jumlah_absensi'];
			?>
			<td style="text-align: center; background-color: aqua;"><?php echo $total ?></td>
			<?php } ?>
		</tr>
		<tr>
			<td colspan="3" style="text-align: right; padding-right: 5px; background-color: orange; color: white;">Jumlah Sakit :</td>
			<?php  
			for ($j=1; $j <=$jumlahhari ; $j++) { 
			if ($jumlahdatawali==0) {
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='1'"));
			}else{
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='1'"));
			}
			$totalsakit = $jumlah['jumlah_absensi'];
			?>
			<td style="text-align: center; background-color: orange; color: white;"><?php echo $totalsakit ?></td>
			<?php } ?>
		</tr>
		<tr>
			<td colspan="3" style="text-align: right; padding-right: 5px; background-color: green; color: white;">Jumlah Izin :</td>
			<?php  
			for ($j=1; $j <=$jumlahhari ; $j++) { 
			if ($jumlahdatawali==0) {
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='2'"));
			}else{
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='2'"));
			}
			$totalizin = $jumlah['jumlah_absensi'];
			?>
			<td style="text-align: center; background-color: green; color: white;"><?php echo $totalizin ?></td>
			<?php } ?>
		</tr>
		<tr>
			<td colspan="3" style="text-align: right; padding-right: 5px; background-color: red; color: white;">Jumlah T. Berita :</td>
			<?php  
			for ($j=1; $j <=$jumlahhari ; $j++) { 
			if ($jumlahdatawali==0) {
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='3'"));
			}else{
			$jumlah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) jumlah_absensi FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$tugastambahan[id_kelas]' AND id_bulan='$_GET[bulanID]' AND tanggal='$j'  AND id_absen='3'"));
			}
			$totaltberita = $jumlah['jumlah_absensi'];
			?>
			<td style="text-align: center; background-color: red; color: white;"><?php echo $totaltberita ?></td>
			<?php } ?>
		</tr>

	</table>
</body>
</html>
<script type="text/javascript">window.print();</script>
<?php } ?>