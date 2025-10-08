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

?>
<!DOCTYPE html>
<html>
<head>
	<title>Rapor P5PPRA</title>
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
			<td style="width: 3%; text-align: center;"></td>
			<td style="width: 15%;"><?php echo $tahun['tahun_pelajaran'] ?></td>
		</tr>
	</table>
	<hr>
	<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" border="1">
		<tr>
			<td style="width: 3%; text-align: center; height: 35px;" >No</td>
			<td style="width: 25%; text-align: center; height: 35px;" >Dimensi P5PPRA</td>
			<td style="width: 10%; text-align: center; height: 35px;" >Nilai</td>
			<td style="width: 62%; text-align: center; height: 35px;" >Deskripsi Capaian</td>
		</tr>
		
		<!-- mapel wajib -->
		<?php  
	
		$nilaimapel = mysqli_query($mysqli,"SELECT * FROM proyek_kelas 
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
		while ($rnilaimapel = mysqli_fetch_array($nilaimapel)) {
			
			$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_mapel WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]'"));
		?>
		<tr>
			<td style="padding: 5px;" colspan="4"><b><?php echo $rnilaimapel['judul'] ?></b></td>
			
		</tr>

		<?php  
		$nomor=1;
		$subelemen = mysqli_query($mysqli,"SELECT DISTINCT(id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' ORDER BY id_dimensi ASC"); 
		while ($rsubelemen = mysqli_fetch_array($subelemen)) {
			$dimensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM dimensi WHERE id_dimensi='$rsubelemen[id_dimensi]'"));

			$datanilaisub = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS jumlah_nilai FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_dimensi='$rsubelemen[id_dimensi]' AND id_siswa='$_GET[dataID]'"));

			$jumlahnilaisub = $datanilaisub['jumlah_nilai'];
			$nilaiakhirsub = round($jumlahnilaisub/$jumlahmapel);
			
			if ($nilaiakhirsub==0) {
				$nilaihurufsub = "BB";
			}elseif($nilaiakhirsub >=1 and $nilaiakhirsub < 2){
				$nilaihurufsub = "BB";
			}elseif($nilaiakhirsub >=2 and $nilaiakhirsub < 3){
				$nilaihurufsub = "MB";
			}elseif($nilaiakhirsub >=3 and $nilaiakhirsub < 4){
				$nilaihurufsub = "BSH";
			}elseif($nilaiakhirsub >=4 ){
				$nilaihurufsub = "SB";
			}

		?>

		<tr>
			<td style="width: 3%; text-align: center; " ><?php echo $nomor++ ?></td>
			<td style="width: 25%; padding: 5px; " ><?php echo $dimensi['dimensi'] ?></td>
			<td style="width: 10%; text-align: center; " ><?php echo $nilaihurufsub ?></td>
			<td style="width: 62%; padding: 5px; text-align: justify;">
				<?php



				echo "Ananda sudah Sangat Berkembang dalam ";  

				$rnilaisub = mysqli_query($mysqli,"SELECT DISTINCT(id_sub_elemen) FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_dimensi='$rsubelemen[id_dimensi]' AND id_siswa='$_GET[dataID]' AND nilai >= '3' ORDER BY id_sub_elemen ASC");

				while ($rnilaisubmax = mysqli_fetch_array($rnilaisub)) {
					$subele = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$rnilaisubmax[id_sub_elemen]'"));
					echo $subele['sub_elemen'].", ";	
				}

				echo "dengan bimbingan yang lebih dapat meningkatkan penguatan ";  
				$rnilaisubmin = mysqli_query($mysqli,"SELECT DISTINCT(id_sub_elemen) FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_dimensi='$rsubelemen[id_dimensi]' AND id_siswa='$_GET[dataID]' AND nilai < '3' ORDER BY id_sub_elemen ASC");

				while ($rnilaisubmina = mysqli_fetch_array($rnilaisubmin)) {
					$subelemin = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$rnilaisubmina[id_sub_elemen]'"));
					echo $subelemin['sub_elemen'].", ";	
				}
				?>
			</td>
		</tr>

		<?php } ?>

		<?php  
		$subelemen = mysqli_query($mysqli,"SELECT DISTINCT(id_nilai_ppra) FROM proyek_ppra WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' ORDER BY id_nilai_ppra ASC"); 
		while ($rsubelemen = mysqli_fetch_array($subelemen)) {
			
			$nilaippra = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_ppra WHERE id_nilai_ppra='$rsubelemen[id_nilai_ppra]'"));


			$datanilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS jumlah_nilai FROM nilai_assesmen_ppra WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_nilai_ppra='$rsubelemen[id_nilai_ppra]' AND id_siswa='$_GET[dataID]'"));
			$jumlahnilaippra = $datanilai['jumlah_nilai'];
			$nilaiakhirppra = round($jumlahnilaippra/$jumlahmapel);
			if ($nilaiakhirppra==0) {
				$nilaihuruf = "BB";
			}elseif($nilaiakhirppra >=1 and $nilaiakhirppra < 2){
				$nilaihuruf = "BB";
			}elseif($nilaiakhirppra >=2 and $nilaiakhirppra < 3){
				$nilaihuruf = "MB";
			}elseif($nilaiakhirppra >=3 and $nilaiakhirppra < 4){
				$nilaihuruf = "BSH";
			}elseif($nilaiakhirppra >=4 ){
				$nilaihuruf = "SB";
			}

		?>

		<tr>
			<td style="width: 3%; text-align: center; " ><?php echo $nomor++ ?></td>
			<td style="width: 25%; padding: 5px; " ><?php echo $nilaippra['ppra'] ?></td>
			<td style="width: 10%; text-align: center; "><?php echo $nilaihuruf ?></td>
			<td style="width: 62%; padding: 5px; " >
				<?php

				echo "Ananda sudah Sangat Berkembang dalam ";  

				$rnilaisub = mysqli_query($mysqli,"SELECT DISTINCT(id_sub_nilai_ppra) FROM nilai_assesmen_ppra WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_nilai_ppra='$rsubelemen[id_nilai_ppra]' AND id_siswa='$_GET[dataID]' AND nilai >= '3' ORDER BY id_sub_nilai_ppra ASC");

				while ($rnilaisubmax = mysqli_fetch_array($rnilaisub)) {
					$subele = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_nilai_ppra WHERE id_sub_nilai_ppra='$rnilaisubmax[id_sub_nilai_ppra]'"));
					echo $subele['sub_nilai'].", ";	
				}

				echo "dengan bimbingan yang lebih dapat meningkatkan penguatan ";  
				$rnilaisubmin = mysqli_query($mysqli,"SELECT DISTINCT(id_sub_nilai_ppra) FROM nilai_assesmen_ppra WHERE id_proyek_kelas='$rnilaimapel[id_proyek_kelas]' AND id_nilai_ppra='$rsubelemen[id_nilai_ppra]' AND id_siswa='$_GET[dataID]' AND nilai < '3' ORDER BY id_sub_nilai_ppra ASC");

				while ($rnilaisubmina = mysqli_fetch_array($rnilaisubmin)) {
					$subelemin = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_nilai_ppra WHERE id_sub_nilai_ppra='$rnilaisubmina[id_sub_nilai_ppra]'"));
					echo $subelemin['sub_nilai'].", ";	
				}
				?>
			</td>
		</tr>

		<?php } ?>

		<?php } ?>


		
	</table>

	<table style="width: 35%; margin-top: 15px; border-collapse: collapse;" >
		<tr>
			<td style="width: 100%;"><i>Catatan : </i></td>
		</tr>
	</table>

	<table style="width: 35%; margin-top: 5px; border-collapse: collapse;" >
		<tr>
			<td style="width: 30%;">BB : </td>
			<td style="width: 70%; text-align: left;padding-left: 5px;">Belum Berkembang</td>
		</tr>
		<tr>
			<td style="width: 30%;">MB : </td>
			<td style="width: 70%; text-align: left;padding-left: 5px;">Mulai Berkembang</td>
		</tr>
		<tr>
			<td style="width: 30%;">BSH : </td>
			<td style="width: 70%; text-align: left;padding-left: 5px;">Berkembang Sesuai Harapan</td>
		</tr>
		<tr>
			<td style="width: 30%;">SB : </td>
			<td style="width: 70%; text-align: left;padding-left: 5px;">Sangat Berkembang</td>
		</tr>
	</table>



	<table style="width: 100%; margin-top: 30px; border-collapse: collapse;" >
		<tr>
			<td style="width: 30%; text-align: center;" >Mengetahui,</td>
			<td style="width: 40%; text-align: center;"></td>
			<td style="width: 30%; text-align: center;">
				<?php if($lokasi['lokasi']==1){ echo $sekolah['kabupaten'];}elseif($lokasi['lokasi']==2){ echo $sekolah['kecamatan'];}elseif($lokasi['lokasi']==3){ echo $sekolah['desa'];} ?>, <?php echo tgl_indonesia($siswa['terima_tanggal']); ?>
			</td>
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