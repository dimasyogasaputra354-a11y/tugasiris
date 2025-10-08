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
$kepala = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kepala_sekolah WHERE id_sekolah='$_SESSION[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));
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
	<title>Rapor P5 <?php echo $siswa['nama_siswa'] ?></title>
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

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" >
		<?php  
		$nomor=1;
		$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
		JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
		while ($rproyek = mysqli_fetch_array($proyek)) {
		?>
		<tr>
			<td><b>Project <?php echo $nomor++ ?> | <?php echo $rproyek['tema'] ?></b></td>
		</tr>
		<tr>
			<td><?php echo $rproyek['deskripsi_singkat'] ?></td>
		</tr>
		
		<?php } ?>
	</table>
	<hr>
	<table style="width: 100%; margin-top: 40px; border-collapse: collapse;" align="center" >
		<tr>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #ff0000; color:white;"><b>BB. Belum Berkembang</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #ffa500; color: white;"><b>MB. Mulai Berkembang</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #0000ff; color:white;"><b>BSH. Berkembang Sesuai Harapan</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #008000; color: white;"><b>SB. Sangat Berkembang</b></td>
		</tr>

		<tr>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa masih membutuhkan bimbingan dalam mengembangkan kemampuan</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa mulai mengembangkan kemampuan namun belum menonjol</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa telah mengembangkan kemampuan hingga berada pada tahap ajek</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa mengembangkan kemampuannya melampaui harapan</td>
		</tr>

	</table>
	<br><br>
		<hr>
		

		<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" align="center" >
			<tr>
				<td style="width: 20%;"><b>Proyek Kelas <?php echo $kelas['nama_kelas'] ?></b></td>
				<?php  
				$dimensi = mysqli_query($mysqli,"SELECT * FROM dimensi ORDER BY id_dimensi ASC");
				while ($rdimensi = mysqli_fetch_array($dimensi)) {
				?>
				<td style="width: 13.33%; font-size: 12px; text-align: center;"><?php echo $rdimensi['dimensi'] ?></td>
				<?php } ?>
			</tr>
		</table>
		<hr>
		<?php  
			$nomor=1;
			$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
			JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
			while ($rproyek = mysqli_fetch_array($proyek)) {
			?>

			<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" align="center" >
			<tr>
				<td style="width: 20%;"><b><?php echo $rproyek['tema'] ?></b></td>
				<?php  
				$dimensi = mysqli_query($mysqli,"SELECT * FROM dimensi ORDER BY id_dimensi ASC");
				while ($rdimensi = mysqli_fetch_array($dimensi)) {
					$nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(nilai) AS rerata_sub FROM nilai_proyek WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensi[id_dimensi]' AND id_siswa='$_GET[dataID]'"));
					$nilaiSUB = round($nilai['rerata_sub']);

					if ($nilaiSUB==0) {
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px;'";
					}elseif($nilaiSUB >0 and $nilaiSUB <= 1){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #ff0000; color:white;'";
					}elseif($nilaiSUB >1 and $nilaiSUB <= 2){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #ffa500; color: white;'";
					}elseif($nilaiSUB >2 and $nilaiSUB <= 3){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #0000ff; color:white;'";
					}elseif($nilaiSUB >3 ){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #008000; color: white;'";
					}

				?>
				<td <?php echo $style ?>><b><?php if($nilaiSUB==0){ echo "";}elseif($nilaiSUB >0 and $nilaiSUB <=1){ echo "BB";}elseif($nilaiSUB >1 and $nilaiSUB <=2){ echo "MB";}elseif($nilaiSUB >2 and $nilaiSUB <=3 ){echo "BSH";}elseif($nilaiSUB > 3){ echo "SB";} ?></b></td>
				<?php } ?>
			</tr>
			</table>
			<hr>
			<?php } ?>

	<?php }elseif($kelas['id_tingkat']==2){ ?>

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" >
		<?php  
		$nomor=1;
		$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
		JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
		while ($rproyek = mysqli_fetch_array($proyek)) {
		?>
		<tr>
			<td><b>Project <?php echo $nomor++ ?> | <?php echo $rproyek['tema'] ?></b></td>
		</tr>
		<tr>
			<td><?php echo $rproyek['deskripsi_singkat'] ?></td>
		</tr>
		
		<?php } ?>
	</table>
	<hr>
	<table style="width: 100%; margin-top: 40px; border-collapse: collapse;" align="center" >
		<tr>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #ff0000; color:white;"><b>BB. Belum Berkembang</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #ffa500; color: white;"><b>MB. Mulai Berkembang</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #0000ff; color:white;"><b>BSH. Berkembang Sesuai Harapan</b></td>
			<td style="width: 25%; height: 40px; text-align: center; padding: 3px; background-color: #008000; color: white;"><b>SB. Sangat Berkembang</b></td>
		</tr>

		<tr>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa masih membutuhkan bimbingan dalam mengembangkan kemampuan</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa mulai mengembangkan kemampuan namun belum menonjol</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa telah mengembangkan kemampuan hingga berada pada tahap ajek</td>
			<td style="width: 25%; height: 40px; text-align: left; padding: 5px; font-size: 12px; ">Siswa mengembangkan kemampuannya melampaui harapan</td>
		</tr>

	</table>
	<br><br>
		<hr>
		

		<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" align="center" >
			<tr>
				<td style="width: 20%;"><b>Proyek Kelas <?php echo $kelas['nama_kelas'] ?></b></td>
				<?php  
				$dimensi = mysqli_query($mysqli,"SELECT * FROM dimensi ORDER BY id_dimensi ASC");
				while ($rdimensi = mysqli_fetch_array($dimensi)) {
				?>
				<td style="width: 13.33%; font-size: 12px; text-align: center;"><?php echo $rdimensi['dimensi'] ?></td>
				<?php } ?>
			</tr>
		</table>
		<hr>
		<?php  
			$nomor=1;
			$proyek = mysqli_query($mysqli, "SELECT * FROM proyek_kelas 
			JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
			while ($rproyek = mysqli_fetch_array($proyek)) {
			?>

			<table style="width: 100%; margin-top: 10px; border-collapse: collapse;" align="center" >
			<tr>
				<td style="width: 20%;"><b><?php echo $rproyek['tema'] ?></b></td>
				<?php  
				$dimensi = mysqli_query($mysqli,"SELECT * FROM dimensi ORDER BY id_dimensi ASC");
				while ($rdimensi = mysqli_fetch_array($dimensi)) {
					$nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(nilai) AS rerata_sub FROM nilai_proyek WHERE id_proyek_kelas='$rproyek[id_proyek_kelas]' AND id_dimensi='$rdimensi[id_dimensi]' AND id_siswa='$_GET[dataID]'"));
					$nilaiSUB = round($nilai['rerata_sub']);

					if ($nilaiSUB==0) {
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px;'";
					}elseif($nilaiSUB >0 and $nilaiSUB <= 1){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #ff0000; color:white;'";
					}elseif($nilaiSUB >1 and $nilaiSUB <= 2){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #ffa500; color: white;'";
					}elseif($nilaiSUB >2 and $nilaiSUB <= 3){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #0000ff; color:white;'";
					}elseif($nilaiSUB >3 ){
						$style = "style='width: 13.33%; font-size: 11px; text-align: center; height:25px; background-color: #008000; color: white;'";
					}

				?>
				<td <?php echo $style ?>><b><?php if($nilaiSUB==0){ echo "";}elseif($nilaiSUB >0 and $nilaiSUB <=1){ echo "BB";}elseif($nilaiSUB >1 and $nilaiSUB <=2){ echo "MB";}elseif($nilaiSUB >2 and $nilaiSUB <=3 ){echo "BSH";}elseif($nilaiSUB > 3){ echo "SB";} ?></b></td>
				<?php } ?>
			</tr>
			</table>
			<hr>
			<?php } ?>
		
		



	<?php } ?>
	

	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" >
		<tr>
			<td style="width: 35%; text-align: center;"></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				<?php if($sekolah['lokasi_ttd']==1){ echo $sekolah['provinsi']; }elseif($sekolah['lokasi_ttd']==2){ echo $sekolah['kabupaten'];}elseif($sekolah['lokasi_ttd']==3){ echo $sekolah['kecamatan'];}else{ echo $sekolah['desa'];} ?>, <?php echo tgl_indonesia($pembagian['tanggal_rapor']) ?>
			</td>
		</tr>
		<tr>
			<td style="width: 35%; text-align: center;"></td>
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
			<td style="width: 35%; text-align: center;"></td>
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


		
	</table>

</body>
</html>
<script type="text/javascript">
	window.print();
</script>
<?php } ?>

<?php } ?>