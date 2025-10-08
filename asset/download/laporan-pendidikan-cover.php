<?php  
session_start();

if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Harap Login Terlebih Dahulu'); window.location.href="../../pages/";</script><?php
}else{

include "../../config/koneksi.php";
include "../../config/function_date.php";

$user = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));
$sekolah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$user[id_sekolah]'"));
$kepala = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kepala_sekolah WHERE id_sekolah='$user[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));



$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[dataID]'"));

?>
<!DOCTYPE html>
<html>
<head>
	<title>Rapor Cover</title>
</head>
<body>
	<table style="width: 100%; margin-top: 70px; border-collapse: collapse;" align="center">
		<tr>
			<td style="text-align: center; width: 100%;">
				<img src="../../asset/dist/img/<?php echo $sekolah['logo'] ?>" style="width: 30%;">
			</td>
		</tr>
	</table>
	<table style="width: 100%; margin-top: 80px; border-collapse: collapse;" align="center">
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<b>LAPORAN</b>
			</td>
		</tr>
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<b>PENCAPAIAN KOMPETENSI PESERTA DIDIK</b>
			</td>
		</tr>
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<b><?php echo strtoupper($sekolah['nama']) ?></b>
			</td>
		</tr>
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<b>(SMA)</b>
			</td>
		</tr>
	</table>

	<table style="width: 75%; margin-top: 70px; border-collapse: collapse;" align="center">
		<tr>
			<td style="text-align: center; width: 100%; font-size: 20px;">
				<b>NAMA PESERTA DIDIK</b>
			</td>
		</tr>
	</table>
	<table style="width: 75%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<tr>
			<td style="text-align: center; width: 100%; height: 60px; font-size: 20px;">
				<b><?php echo strtoupper($siswa['nama_siswa']) ?></b>
			</td>
		</tr>
	</table>
	<table style="width: 75%; margin-top: 30px; border-collapse: collapse;" align="center">
		<tr>
			<td style="text-align: center; width: 100%; font-size: 20px;">
				<b>NIS / NISN</b>
			</td>
		</tr>
	</table>
	<table style="width: 75%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<tr>
			<td style="text-align: center; width: 100%; height: 60px; font-size: 20px;">
				<b><?php echo strtoupper($siswa['nis']." / ".$siswa['nisn']) ?></b>
			</td>
		</tr>
	</table>

</body>
</html>
<script type="text/javascript">
	window.print();
</script>

<?php } ?>