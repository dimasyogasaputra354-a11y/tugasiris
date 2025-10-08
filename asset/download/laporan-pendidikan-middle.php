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

$lokasi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM lokasi_ttd WHERE id_sekolah='$penugasan[id_sekolah]' "));

if(empty($_GET['kelasID'])){
$cekkelas = mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'");
}else{
$cekkelas = mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_kelas='$_GET[kelasID]'");	
}

$jumlahkelas = mysqli_num_rows($cekkelas);
$datakelas = mysqli_fetch_array($cekkelas);

?>
<?php if($jumlahkelas==0){ ?>
<?php }else{ 


$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[dataID]'"));

$kelasterima = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_sekolah='$sekolah[id_sekolah]' AND id_siswa='$_GET[dataID]' AND id_kelas='$siswa[terima_kelas]'"));

$tahun = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran WHERE id_tahun_pelajaran='$sekolah[tahun]'"));
$tanggal = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tgl_raport WHERE id_tgl_raport='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'");

?>
<!DOCTYPE html>
<html>
<head>
	<title>Rapor Mid Semester</title>
</head>
<body>
	<table style="width: 100%; margin-top: 5px; border-collapse: collapse;" align="center">
		<tr>
			<td style="width: 100%; text-align: center; font-size: 20px;">
				<?php if($sekolah['kop']==""){ ?>
				<?php }else{ ?>
				<img src="../dist/img/<?php echo $sekolah['kop'] ?>" style="width: 100%;">
				<?php } ?>
			</td>
		</tr>
	</table>

	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" align="center">
		<tr>
			<td style="width: 15%;">Nama Sekolah</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $sekolah['nama'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;">Kelas</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php echo $datakelas['nama_kelas'] ?></td>
		</tr>
		<tr>
			<td style="width: 15%;">Alamat</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $sekolah['alamat'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;">Semester</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php if($sekolah['semester']==1){ echo "Ganjil";}else{ echo "Genap";} ?></td>
		</tr>

		<tr>
			<td style="width: 15%;">Nama Siswa</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $siswa['nama_siswa'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;">Tahun</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php echo $tahun['tahun_pelajaran'] ?></td>
		</tr>
		<tr>
			<td style="width: 15%;">NIS / NISN</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $siswa['nis']." / ".$siswa['nisn'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;"></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 15%;"></td>
		</tr>
	</table>
	<hr>
	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" border="1">
		<tr>
			<td style="width: 3%; text-align: center;" rowspan="2">No</td>
			<td style="width: 25%; text-align: center;" rowspan="2">Mata Pelajaran</td>
			<td style="width: 25%; text-align: center;" colspan="5">Formatif</td>
			<td style=" text-align: center; width: 10%;" rowspan="2">Sumatif Mid</td>
			<td style=" text-align: center; width: 10%;" rowspan="2">Nilai Akhir</td>
		</tr>
		<tr>
			<?php for ($i=1; $i <=5 ; $i++) { ?>
			<td style=" text-align: center; width: 7%;"><?php echo "TP. ".$i ?></td>
			<?php } ?>
		</tr>

		<!-- mapel wajib -->
		<?php  
		$nomor=1;
		$nilaimapel = mysqli_query($mysqli,"SELECT * FROM nilai_mapel 
		JOIN mapel ON nilai_mapel.id_mapel = mapel.id_mapel
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_kelompok='1'");
		while ($rnilaimapel = mysqli_fetch_array($nilaimapel)) {
			$nilaimid = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_mid WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_mapel='$rnilaimapel[id_mapel]'"));
		?>
		<tr>
			<td style="text-align: center;"><?php echo $nomor++ ?></td>
			<td style="padding: 3px;"><?php echo $rnilaimapel['nama_mapel'] ?></td>
			<?php for ($i=1; $i <=5 ; $i++) { 

			$tujuan = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND urutan='$i' AND mid='1'"));

			$nilaifor = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_tujuan='$tujuan[id_tujuan]' AND id_siswa='$_GET[dataID]' AND middle='1'"));

			?>
			<td style=" text-align: center; "><?php echo $nilaifor['nilai'] ?></td>
			<?php } ?>
			<td style="text-align: center;"><?php echo $nilaimid['nilai'] ?></td>
			<td style="text-align: center;">
				<?php  
				$nilaiakhirfor = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS nilai_for FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_siswa='$_GET[dataID]' AND middle='1'"));

				$nilaiakhirformatif = round($nilaiakhirfor['nilai_for']/5);
				echo $nilaiakhirmid = round(($nilaiakhirformatif+$nilaimid['nilai']));

				?>
			</td>
		</tr>
		<?php } ?>


		<?php  
		$nilaimapel = mysqli_query($mysqli,"SELECT * FROM nilai_mapel 
		JOIN mapel ON nilai_mapel.id_mapel = mapel.id_mapel
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_kelompok='2'");
		while ($rnilaimapel = mysqli_fetch_array($nilaimapel)) {
			$nilaimid = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_mid WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_mapel='$rnilaimapel[id_mapel]'"));
		?>
		<tr>
			<td style="text-align: center;"><?php echo $nomor++ ?></td>
			<td style="padding: 3px;"><?php echo $rnilaimapel['nama_mapel'] ?></td>
			<?php for ($i=1; $i <=5 ; $i++) { 

			$tujuan = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND urutan='$i' AND mid='1'"));

			$nilaifor = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_tujuan='$tujuan[id_tujuan]' AND id_siswa='$_GET[dataID]' AND middle='1'"));

			?>
			<td style=" text-align: center; "><?php echo $nilaifor['nilai'] ?></td>
			<?php } ?>
			<td style="text-align: center;"><?php echo $nilaimid['nilai'] ?></td>
			<td style="text-align: center;">
				<?php  
				$nilaiakhirfor = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS nilai_for FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_siswa='$_GET[dataID]' AND middle='1'"));

				$nilaiakhirformatif = round($nilaiakhirfor['nilai_for']/5);
				echo $nilaiakhirmid = round(($nilaiakhirformatif+$nilaimid['nilai']));

				?>
			</td>
		</tr>
		<?php } ?>
	</table>

	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" >
		<tr>
			<td style="width: 100%;">Ekstrakurikuler</td>
		</tr>
	</table>

	<table style="width: 100%; margin-top: 4px; border-collapse: collapse;" border="1">
		<tr>
			<td style="width: 7%; text-align: center; height: 25px;">No</td>
			<td style="width: 20%; text-align: center; height: 25px;">Ekstrakurikuler</td>
			<td style="width: 10%; text-align: center; height: 25px;">Nilai</td>
			<td style="width: 30%; text-align: center; height: 25px;">Keterangan</td>
		</tr>
		<?php  
		$nomor=1;
		$siswaeskul = mysqli_query($mysqli,"SELECT * FROM siswa_eskul WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' ORDER BY id_eskul ASC");
		while ($rsiswaeskul = mysqli_fetch_array($siswaeskul)) {
			$dataeskul = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM eskul WHERE id_eskul='$rsiswaeskul[id_eskul]'"));
		?>
		<tr>
			<td style="width: 7%; text-align: center; "><?php echo $nomor++ ?></td>
			<td style="width: 20%; padding:5px; "><?php echo $dataeskul['nama_eskul'] ?></td>
			<td style="width: 10%; text-align: center; "><?php echo $rsiswaeskul['nilai'] ?></td>
			<td style="width: 30%; padding:5px; "><?php echo $rsiswaeskul['keterangan'] ?></td>
		</tr>
	<?php } ?>
	</table>


	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" >
		<tr>
			<td style="width: 100%;">Ketidakhadiran</td>
		</tr>
	</table>

	<table style="width: 50%; margin-top: 4px; border-collapse: collapse;" border="1">
		
		<?php  
		$siswaeskul = mysqli_query($mysqli,"SELECT * FROM absen  ORDER BY id_absen ASC");
		while ($rsiswaeskul = mysqli_fetch_array($siswaeskul)) {
			$presensi  = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_absen='$rsiswaeskul[id_absen]'"));
		?>
		<tr>
			<td style="width: 20%; padding:5px; "><?php echo $rsiswaeskul['absen'] ?></td>
			<td style="width: 30%; padding:5px; "><?php echo $presensi['jumlah'] ?> Hari</td>
		</tr>
	<?php } ?>
	</table>



	<table style="width: 100%; margin-top: 30px; border-collapse: collapse;" >
		<tr>
			<td style="width: 30%; text-align: center;" >Mengetahui,</td>
			<td style="width: 40%; text-align: center;"></td>
			<td style="width: 30%; text-align: center;">BEKASI, <?php echo $tanggal['tgl_semester'] ?></td>
		</tr>
		<tr>
			<td style="width: 30%; text-align: center;" >Orang Tua Wali</td>
			<td style="width: 40%; text-align: center;">Wali Kelas,</td>
			<td style="width: 30%; text-align: center;">
				Kepala Sekolah,
			</td>
		</tr>

		<tr>
			<td style="width: 30%; height: 70px;" ></td>
			<td style="width: 40%; height: 70px;"></td>
			<td style="width: 30%; text-align: center; height: 70px;"></td>
		</tr>
		<tr>
			<td style="width: 30%; text-align: center;" ><b><u>(............................................)</u></b></td>
			<td style="width: 40%; text-align: center;"><b><u><?php echo $user['nama'] ?></u></b></td>
			<td style="width: 30%; text-align: center;">
				<b><u><?php echo $kepala['nama'] ?></u></b>
			</td>
		</tr>
		<tr>
			<td style="width: 30%; text-align: center;" ></td>
			<td style="width: 40%; text-align: center;">NIP. <?php echo $user['nip'] ?></td>
			<td style="width: 30%; text-align: center;">
			NIP. <?php echo $kepala['nip'] ?>
			</td>
		</tr>
	</table>
	
</body>
</html>
<script type="text/javascript">
	window.print();
</script>
<?php } ?>

<?php } ?>