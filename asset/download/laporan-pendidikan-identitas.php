<?php  
session_start();
error_reporting(0);

if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Harap Login Terlebih Dahulu'); window.location.href="../../pages/";</script><?php
}else{

include "../../config/koneksi.php";
include "../../config/function_date.php";

$user = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));

$sekolah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$user[id_sekolah]'"));

$kepala = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kepala_sekolah WHERE id_sekolah='$user[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));

$lokasi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM lokasi_ttd WHERE id_sekolah='$user[id_sekolah]' "));


$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[dataID]'"));

if ($siswa['kelamin']==1) {
	$jengkel = "Laki-laki";
}else{
	$jengkel = "Perempuan";
}


if ($siswa['agama']==1) {
	$agais = "Islam";
}elseif($siswa['agama']==2){
	$agais = "Katholik";
}elseif($siswa['agama']==3){
	$agais = "Kristen";
}elseif($siswa['agama']==4){
	$agais = "Hindu";
}elseif($siswa['agama']==5){
	$agais = "Budha";
}elseif($siswa['agama']==6){
	$agais = "Kong Hu Chu";
}


if ($siswa['hub_keluarga']==1) {
	$hub = "Anak Kandung";
}elseif($siswa['hub_keluarga']==2){
	$hub = "Anak Tiri";
}elseif($siswa['hub_keluarga']==3){
	$hub = "Anak Angkat";
}elseif($siswa['hub_keluarga']==4){
	$hub = "Anak Piara";
}



$kelasterima = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_sekolah='$sekolah[id_sekolah]' AND id_siswa='$_GET[dataID]' AND id_kelas='$siswa[terima_kelas]'"));

?>
<!DOCTYPE html>
<html>
<head>
	<title>Rapor Identitas Peserta Didik</title>
</head>
<body>
	<table style="width: 100%; margin-top: 25px; border-collapse: collapse;" align="center">
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<b>IDENTITAS PESERTA DIDIK</b>
			</td>
		</tr>
	</table>

	<table style="width: 100%; margin-top: 25px; border-collapse: collapse;" align="center">
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">1. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NAMA PESERTA DIDIK</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['nama_siswa']); ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">2. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NIS / NISN</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['nis']." / ". $siswa['nisn']); ?></td>
		</tr>

		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">3. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">TEMPAT, TANGGAL LAHIR</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['tempat_lahir']." / ". tgl_indonesia($siswa['tanggal_lahir'])); ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">4. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">JENIS KELAMIN</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($jengkel) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">5. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">AGAMA</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($agais) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">6. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">ALAMAT</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['alamat']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">7. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NO. TELEPON</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['kontak_siswa']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">8. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">JUMLAH SAUDARA</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['jumlah_saudara']." BERSAUDARA") ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">9. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">ANAK KE</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['anak_ke']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">10. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">HUBUNGAN DENGAN KELUARGA</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($hub) ?></td>
		</tr>

		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">11. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">SEKOLAH ASAL</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['sekolah_asal']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">12. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">DITERIMA PADA SEKOLAH INI</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;"></td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">A. TANGGAL</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper(tgl_indonesia($siswa['terima_tanggal'])) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;"></td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">B. KELAS</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;">X B</td>
		</tr>


		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">13. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NAMA AYAH</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['nama_ayah']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">14. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NAMA IBU</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['nama_ibu']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">15. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">PEKERJAAN AYAH</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['pekerjaan_ayah']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">16. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">PEKERJAAN IBU</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['pekerjaan_ibu']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">17. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">ALAMAT ORANG TUA</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['alamat_ortu']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">18. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NO. TELEPON ORANG TUA</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['kontak_ortu']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">19. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NAMA WALI</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['nama_wali']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">20. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">PEKERJAAN AYAH</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['pekerjaan_wali']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">21. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">ALAMAT WALI</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['alamat_wali']) ?></td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: center; font-size: 14px; height: 25px;">22. </td>
			<td style="width: 20%; padding-left:5px; font-size: 14px;">NO. TELEPON WALI</td>
			<td style="width: 5%; text-align: center; font-size: 14px;">:</td>
			<td style="width: 35%; padding-left:5px; font-size: 14px;"><?php echo strtoupper($siswa['kontak_wali']) ?></td>
		</tr>
	</table>
	<table style="width: 100%; margin-top: 30px; border-collapse: collapse;" >
		<tr>
			<td style="width: 30%;" rowspan="6"></td>
			<td style="width: 20%;" rowspan="6"></td>
			<td style="width: 50%; text-align: center;">Bekasi, 01 Juli 2022</td>
		</tr>
		<tr>
			<td style="width: 50%; text-align: center;">Kepala Sekolah,</td>
		</tr>
		<tr>
			<td style="width: 30%; text-align: center; height: 80px;">
			</td>
		</tr>
		<tr>
			<td style="width: 50%; text-align: center;"></td>
		</tr>
		<tr>
			<td style="width: 50%; text-align: center;">Rudy Fatchurrochman, ST, M.Pd</td>
		</tr>
		<tr>
			<td style="width: 50%; text-align: center;">NIP. _______________</td>
		</tr>
	</table>
	
</body>
</html>
<script type="text/javascript">
	window.print();
</script>

<?php } ?>