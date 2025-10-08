<?php  
session_start();
error_reporting(0);

if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Harap Login Terlebih Dahulu'); window.location.href="login.php";</script><?php
}else{

include "../../config/function_antiinjection.php";
include "../../config/koneksi.php";
include "../../config/kode.php";
include "../../config/function_date.php";


$sekolah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$_SESSION[id_sekolah]'"));
$kepala = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kepala_sekolah WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));
$guru = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));
$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[dataID]'"));
$semester = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM semester WHERE id_semester='$sekolah[semester]'"));
$tahun = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran WHERE id_tahun_pelajaran='$sekolah[tahun]'"));

$pembagian = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM pembagian_raport WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));

$jumwali = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));



?>
<?php if($jumwali==0){ ?>
<?php }else{ 
$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas 
JOIN tingkat ON kelas.id_tingkat = tingkat.id_tingkat
WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));

?>
<!DOCTYPE html>
<html>
<head>
	<title>Rapor P5 HL 2 <?php echo $siswa['nama_siswa'] ?></title>
</head>
<body>
	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" >
		<tr>
			<td style="width: 20%;">Nama Peserta Didik</td>
			<td style="width: 45%;">: <?php echo $siswa['nama_siswa'] ?></td>
			<td style="width: 2%;"></td>
			<td style="width: 16%;">Kelas</td>
			<td style="width: 18%;">: <?php echo $kelas['nama_kelas'] ?></td>
		</tr>
		<tr>
			<td style="width: 20%;">NISN</td>
			<td style="width: 45%;">: <?php echo $siswa['nisn'] ?></td>
			<td style="width: 2%;"></td>
			<td style="width: 16%;">Fase</td>
			<td style="width: 18%;">: <?php echo $kelas['fase'] ?></td>
		</tr>
		<tr>
			<td style="width: 20%;">Sekolah</td>
			<td style="width: 45%;">: <?php echo $sekolah['nama_sekolah'] ?></td>
			<td style="width: 2%;"></td>
			<td style="width: 16%;">Semester</td>
			<td style="width: 18%;">: <?php echo $semester['semester'] ?></td>
		</tr>
		<tr>
			<td style="width: 20%;">Alamat</td>
			<td style="width: 45%;">: <?php echo $sekolah['alamat'] ?></td>
			<td style="width: 2%;"></td>
			<td style="width: 16%;">Tahun Pelajaran</td>
			<td style="width: 18%;">: <?php echo $tahun['tahun_pelajaran'] ?></td>
		</tr>
	</table>
	<hr>
	<?php if($kelas['id_tingkat']==1){ ?>

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<?php  
		$nomor=1;
		$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
		JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
		while ($rproyek = mysqli_fetch_array($proyek)) {
		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;"><b><?php echo $nomor++ .". ". $rproyek['tema'] ?></b></td>
			<td style="width: 10%; background-color: #ff0000; color:white; text-align: center;">BB</td>
			<td style="width: 10%; background-color: #ffa500; color:white; text-align: center;">MB</td>
			<td style="width: 10%; background-color: #0000ff; color:white; text-align: center;">BSH</td>
			<td style="width: 10%; background-color: #008000; color:white; text-align: center;">SB</td>
		</tr>

		<?php  
		$dimensiproyek = mysqli_query($mysqli,"SELECT DISTINCT id_dimensi FROM proyek_subelemen WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' ORDER BY id_dimensi ASC");
		while ($rdimensiproyek = mysqli_fetch_array($dimensiproyek)) {
			$dtDimensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM dimensi WHERE id_dimensi='$rdimensiproyek[id_dimensi]'"));
		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;" colspan="5"><b><?php echo $dtDimensi['dimensi'] ?></b></td>
		</tr>
		<?php  
		$elemenProyek = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensiproyek[id_dimensi]' ORDER BY id_elemen ASC");
		while ($relemenProyek = mysqli_fetch_array($elemenProyek)) {
			$dtSubElemen = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$relemenProyek[id_sub_elemen]'"));
			$nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(nilai) AS rerata_sub FROM nilai_proyek WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensiproyek[id_dimensi]' AND id_sub_elemen='$relemenProyek[id_sub_elemen]' AND id_siswa='$_GET[dataID]'"));
			$nilaiSUB = round($nilai['rerata_sub']);


		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;"><?php echo $dtSubElemen['sub_elemen'] ?></td>
			<td <?php if($nilaiSUB > 0 and $nilaiSUB <= 1) { echo "style='width: 10%; background-color: #ff0000; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 0 and $nilaiSUB <= 1) { echo "BB";} ?></b>
			</td>
			<td <?php if($nilaiSUB > 1 and $nilaiSUB <= 2) { echo "style='width: 10%; background-color: #ffa500; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 1 and $nilaiSUB <= 2) { echo "MB";} ?></b>
			</td>
			<td <?php if($nilaiSUB > 2 and $nilaiSUB <= 3) { echo "style='width: 10%; background-color: #0000ff; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 2 and $nilaiSUB <= 3) { echo "BSH";} ?>	</b>
			</td>
			<td <?php if($nilaiSUB > 3 ) { echo "style='width: 10%; background-color: #008000; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 3) { echo "SB";} ?>	</b>
			</td>
		</tr>

		<?php } ?>

		<?php } ?>


		<?php } ?>

	</table>

	<?php }elseif($kelas['id_tingkat']==2){ ?>

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<?php  
		$nomor=1;
		$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
		JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
		while ($rproyek = mysqli_fetch_array($proyek)) {
		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;"><b><?php echo $nomor++ .". ". $rproyek['tema'] ?></b></td>
			<td style="width: 10%; background-color: #ff0000; color:white; text-align: center;">BB</td>
			<td style="width: 10%; background-color: #ffa500; color:white; text-align: center;">MB</td>
			<td style="width: 10%; background-color: #0000ff; color:white; text-align: center;">BSH</td>
			<td style="width: 10%; background-color: #008000; color:white; text-align: center;">SB</td>
		</tr>

		<?php  
		$dimensiproyek = mysqli_query($mysqli,"SELECT DISTINCT id_dimensi FROM proyek_subelemen WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' ORDER BY id_dimensi ASC");
		while ($rdimensiproyek = mysqli_fetch_array($dimensiproyek)) {
			$dtDimensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM dimensi WHERE id_dimensi='$rdimensiproyek[id_dimensi]'"));
		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;" colspan="5"><b><?php echo $dtDimensi['dimensi'] ?></b></td>
		</tr>
		<?php  
		$elemenProyek = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensiproyek[id_dimensi]' ORDER BY id_elemen ASC");
		while ($relemenProyek = mysqli_fetch_array($elemenProyek)) {
			$dtSubElemen = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$relemenProyek[id_sub_elemen]'"));
			$nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(nilai) AS rerata_sub FROM nilai_proyek WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensiproyek[id_dimensi]' AND id_sub_elemen='$relemenProyek[id_sub_elemen]' AND id_siswa='$_GET[dataID]'"));
			$nilaiSUB = round($nilai['rerata_sub']);


		?>
		<tr>
			<td style="width: 60%; height: 35px; padding: 5px;"><?php echo $dtSubElemen['sub_elemen'] ?></td>
			<td <?php if($nilaiSUB > 0 and $nilaiSUB <= 1) { echo "style='width: 10%; background-color: #ff0000; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 0 and $nilaiSUB <= 1) { echo "BB";} ?></b>
			</td>
			<td <?php if($nilaiSUB > 1 and $nilaiSUB <= 2) { echo "style='width: 10%; background-color: #ffa500; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 1 and $nilaiSUB <= 2) { echo "MB";} ?></b>
			</td>
			<td <?php if($nilaiSUB > 2 and $nilaiSUB <= 3) { echo "style='width: 10%; background-color: #0000ff; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 2 and $nilaiSUB <= 3) { echo "BSH";} ?>	</b>
			</td>
			<td <?php if($nilaiSUB > 3 ) { echo "style='width: 10%; background-color: #008000; color:white; text-align: center;'";}else{ echo "style='width: 10%; text-align: center;'";} ?>>
				<b><?php if($nilaiSUB > 3) { echo "SB";} ?>	</b>
			</td>
		</tr>

		<?php } ?>

		<?php } ?>


		<?php } ?>

	</table>
	

		
		



	<?php } ?>
	

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" >
		<tr>
			<td style="width: 35%; text-align: center;">Mengetahui,</td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				<?php if($sekolah['lokasi_ttd']==1){ echo $sekolah['provinsi']; }elseif($sekolah['lokasi_ttd']==2){ echo $sekolah['kabupaten'];}elseif($sekolah['lokasi_ttd']==3){ echo $sekolah['kecamatan'];}else{ echo $sekolah['desa'];} ?>, <?php echo tgl_indonesia($pembagian['tanggal_rapor']) ?>
			</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;">Orang Tua / Wali Peserta Didik</td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				Wali Kelas <?php echo $kelas['nama_kelas'] ?>
			</td>
		</tr>

		<tr>
			<td style="width: 35%; text-align: center; height: 90px;"></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				
			</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;"><b><u>(..........................................................)</u></b></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				<b><u><?php echo $guru['nama'] ?></u></b>
			</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;"></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				NIP. <?php echo $guru['nip'] ?>
			</td>
		</tr>

		<tr>
			<td style="width: 35%; text-align: center; height: 20px;"></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
			</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;" colspan="3">Mengesahkan,</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;" colspan="3">Kepala Sekolah,</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center; height: 90px;" colspan="3"></td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;" colspan="3"><b><u><?php echo $kepala['nama'] ?></u></b></td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;" colspan="3">NIP. <?php echo $kepala['nip'] ?></td>
		</tr>
		
	</table>

</body>
</html>
<script type="text/javascript">
	window.print();
</script>
<?php } ?>

<?php } ?>