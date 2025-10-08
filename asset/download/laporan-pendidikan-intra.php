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


if(empty($_GET['kelasID'])){
$cekkelas = mysqli_query($mysqli,"SELECT * FROM kelas 
JOIN tingkat ON kelas.id_tingkat = tingkat.id_tingkat
WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'");
}else{
$cekkelas = mysqli_query($mysqli,"SELECT * FROM kelas 
JOIN tingkat ON kelas.id_tingkat = tingkat.id_tingkat
WHERE id_kelas='$_GET[kelasID]'");	
}


$jumlahkelas = mysqli_num_rows($cekkelas);

$datakelas = mysqli_fetch_array($cekkelas);

?>
<?php if($jumlahkelas==0){ ?>
<?php }else{ 


$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[dataID]'"));

$kelasterima = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas 
	WHERE id_sekolah='$sekolah[id_sekolah]' AND id_siswa='$_GET[dataID]' AND id_kelas='$siswa[terima_kelas]'"));

$tahun = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran WHERE id_tahun_pelajaran='$sekolah[tahun]'"));
$tanggal = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tgl_raport WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));
?>
<!DOCTYPE html>
<html>
<head>
	<title>raport SABS</title>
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
			<td style="width: 10%;">Fase</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php echo $datakelas['fase'] ?></td>
		</tr>

		<tr>
			<td style="width: 15%;">Nama Siswa</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $siswa['nama_siswa'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;">Semester</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php if($sekolah['semester']==1){ echo "Ganjil";}else{ echo "Genap";} ?></td>
		</tr>
		<tr>
			<td style="width: 15%;">NIS / NISN</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 35%;"><?php echo $siswa['nis']." / ".$siswa['nisn'] ?></td>
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 10%;">Tahun</td>
			<td style="width: 3%; text-align: center;">:</td>
			<td style="width: 15%;"><?php echo $tahun['tahun_pelajaran'] ?></td>
		</tr>
	</table>
	<hr>
	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" border="1">
		<br> A. KELOMPOK MATA PELAJARAN UMUM
		<tr>
			<td style="width: 3%; text-align: center; height: 35px;" >No</td>
			<td style="width: 25%; text-align: center; height: 35px;" >Mata Pelajaran</td>
			<td style="width: 10%; text-align: center; height: 35px;" >Nilai</td>
			<td style="width: 62%; text-align: center; height: 35px;" >Capaian Kompetensi</td>
		</tr>
		
		<!-- mapel wajib -->
		<?php  
		$nomor=1;
		$nilaimapel = mysqli_query($mysqli,"SELECT * FROM nilai_mapel 
		JOIN mapel ON nilai_mapel.id_mapel = mapel.id_mapel
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[dataID]' AND id_kelompok='1'");
		while ($rnilaimapel = mysqli_fetch_array($nilaimapel)) {
			
			$kkmmapel = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(kktp) AS kkm_mapel WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_mapel='$rnilaimapel[id_mapel]'"));

			$kkm = $kkmmapel['kkm_mapel'];
			$interval = round((100-$kkm)/3);
			$D = $kkm;
			$C = $D+$interval;
			$B = $C+$interval;
			$A = $B+$interval;




			$formatifMAX = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rnilaimapel[id_kelas]' AND id_mapel='$rnilaimapel[id_mapel]' AND id_siswa='$_GET[dataID]' ORDER BY nilai DESC LIMIT 1"));
			$tujuanmax = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE id_tujuan='$formatifMAX[id_tujuan]'"));

			$nilaimax = $formatifMAX['nilai'];
			if ($nilaimax < $D) {
				$desmax = "";
			}elseif($nilaimax >= $D and $nilaimax < $C){
				$desmax = "";
			}elseif($nilaimax >= $C and $nilaimax < $B){
				$desmax = "";
			}elseif($nilaimax >= $B and $nilaimax < $A){
				$desmax = "";
			}


		?>
		<tr>
			<td style="text-align: center;"><?php echo $nomor++ ?></td>
			<td style="padding: 3px;"><?php echo $rnilaimapel['nama_mapel'] ?></td>
			<td style="padding: 3px; text-align: center;"><?php echo $rnilaimapel['nilai'] ?></td>
			<td style="padding: 5px; text-align: justify;"><?php echo $desmax.$tujuanmax['tujuan'] ?>
			
		</tr>
		<?php } ?>
		</table>
		<br>
	
	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" >
		<tr>
			<td style="width: 100%;">Ekstrakurikuler</td>
		</tr>
	</table>

	<table style="width: 100%; margin-top: 4px; border-collapse: collapse;" border="1">
		<tr>
			<td style="width: 7%; text-align: center; height: 25px;">No</td>
			<td style="width: 20%; text-align: center; height: 25px;">Ekstrakurikuler</td>
			<td style="width: 30%; text-align: center; height: 25px;">Nilai</td>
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
			<td style="width: 30%; text-align: center; "><?php echo $rsiswaeskul['keterangan'] ?></td>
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
			<td style="text-align: center;" >Mengetahui,</td>
			<td style="text-align: center;"></td>
			<td style="text-align: center;"><?php echo $tanggal['tgl_semester'] ?></td>
		</tr>
		<tr>
		<td style="text-align: center;" >Orang Tua Wali</td>
			<td style="text-align: center;" >Wali Kelas,</td>
			<td style="text-align: center;" >
				Kepala Sekolah,
			</td>
		</tr>
	<tr>
			<td style="height: 70px;" ></td>
			<td style="height: 70px;"></td>
			<td style="text-align: center; height: 70px;"></td>
		</tr>
		<tr>
		<td style="text-align: center;" ><b><u>(............................................)</u></b></td>
		<td style="text-align: center;" ><b><u><?php echo $user['nama'] ?></u></b></td>
			<td style="text-align: center;" >
				<b>Dra. Sri Wahyuni, M.Pd.</b>
			</td>
		</tr>
		<tr>
			<td style="text-align: center;" ></td>
		<td style="text-align: center;" >NIP. .....................</td>
		<td style="text-align: center;" >NIP. .....................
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