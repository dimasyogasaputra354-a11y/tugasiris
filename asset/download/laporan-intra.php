<?php  
session_start();
error_reporting(0);
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">window.location.href="../";</script><?php
}else{

include "../../config/function_antiinjection.php";
include "../../config/koneksi.php";
include "../../config/kode.php";
include "../../config/function_date.php";

$sekolah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$_SESSION[id_sekolah]'"));
$kepala = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kepala_sekolah WHERE id_sekolah='$_SESSION[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));
$user = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));
$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas 
JOIN tingkat ON kelas.id_tingkat = tingkat.id_tingkat
WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]'"));
$tahun = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran WHERE  id_tahun_pelajaran='$sekolah[tahun]'"));
$semester = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM semester WHERE  id_semester='$sekolah[semester]'"));
$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$_GET[siswaID]'"));
$pembagian = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM pembagian_raport WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_sekolah='$_SESSION[id_sekolah]'"));

function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = penyebut($nilai - 10). " belas";
		} else if ($nilai < 100) {
			$temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " seratus" . penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " seribu" . penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = penyebut($nilai/1000000000000) . " trilyun" . penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim(penyebut($nilai));
		} else {
			$hasil = trim(penyebut($nilai));
		}     		
		return $hasil;
	}


?>

<!DOCTYPE html>
<html>
<head>
	<title><?php echo "Laporan Capaian ".$kelas['nama_kelas']." - ".$siswa['nama_siswa'] ?></title>
</head>
<body>
	<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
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
	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<tr>
			<td style="width: 5%; text-align: center; height: 35px;">No.</td>
			<td style="width: 30%; text-align: center; height: 35px;">Mata Pelajaran</td>
			<td style="width: 15%; text-align: center; height: 35px;">Nilai Akhir</td>
			<td style="width: 50%; text-align: center; height: 35px;">Capaian Kompetensi</td>
		</tr>
		<?php  
		$nomor=1;
		$mapel = mysqli_query($mysqli,"SELECT * FROM nilai_proses 
		JOIN mapel ON nilai_proses.id_mapel = mapel.id_mapel
		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]' AND id_siswa='$_GET[siswaID]' ORDER BY urutan ASC");
		while($rmapel = mysqli_fetch_array($mapel)){

		$nilaiTPTertinggi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE id_kelas='$rmapel[id_kelas]' AND id_mapel='$rmapel[id_mapel]' AND id_siswa='$_GET[siswaID]' ORDER BY nilai DESC LIMIT 1"));

			$nilaiTPTerendah = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE id_kelas='$rmapel[id_kelas]' AND id_mapel='$rmapel[id_mapel]' AND id_siswa='$_GET[siswaID]' ORDER BY nilai ASC LIMIT 1"));

			if ($nilaiTPTertinggi['id_tujuan']==$nilaiTPTerendah['id_tujuan']) {
				$deskripsi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE id_tujuan='$nilaiTPTertinggi[id_tujuan]'"));
			}else{
				$deskripsiMAX = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE id_tujuan='$nilaiTPTertinggi[id_tujuan]'"));
				$deskripsiMIN = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE id_tujuan='$nilaiTPTerendah[id_tujuan]'"));
			}

		?>
		<tr>
			<td style="width: 5%; text-align: center;"><?php echo $nomor++ ?>.</td>
			<td style="width: 30%; padding: 5px; "><?php echo $rmapel['nama_mapel'] ?></td>
			<td style="width: 15%; text-align: center;"><?php echo $rmapel['n_akhir'] ?></td>
			<td style="width: 50%; padding: 5px; text-align: justify;">
				<?php if ($nilaiTPTertinggi['id_tujuan']==$nilaiTPTerendah['id_tujuan']) { ?>
					<?php echo "Menunjukkan Penguasaan yang baik dalam ". $deskripsi['tujuan_pembelajaran'] ?>
				<?php }else{ ?>
					<?php echo "Menunjukkan Penguasaan yang baik dalam ". $deskripsiMAX['tujuan_pembelajaran'] ?>
					<hr style="height:0.1px; background-color:#f3f4f4; ">
					<?php echo "Perlu Pengembangan dalam ". $deskripsiMIN['tujuan_pembelajaran'] ?>
				<?php } ?>
			</td>
		</tr>
		<?php } ?>
		<tr>
			<td style="width: 5%; text-align: right; padding-right: 5px; height: 25px;" colspan="2">Jumlah Nilai</td>
			<td style="width: 15%; text-align: center;">
				<?php  
				$jumlahnilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(n_akhir) AS total FROM nilai_proses WHERE id_siswa='$_GET[siswaID]'"));
				echo $totalnilai = $jumlahnilai['total'];
				?>
			</td>
			<td style="width: 50%; padding: 3px; text-align: justify;">
				<i><?php echo ucwords(terbilang($totalnilai)) ?></i>
			</td>
		</tr>
		<tr>
			<td style="width: 5%; text-align: right; padding-right: 5px; height: 25px;" colspan="2">Rata-rata Nilai</td>
			<td style="width: 15%; text-align: center;">
				<?php  
				$jumlahmapel = mysqli_fetch_array(mysqli_query($mysqli,"SELECT count(id_mapel) AS total_mapel FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$kelas[id_kelas]'"));
				$totalmapel = $jumlahmapel['total_mapel'];
				echo $ratanilai = round(($totalnilai/$totalmapel),2);
				?>
			</td>
			<td style="width: 50%; padding: 3px; text-align: justify;">
				<i><?php echo ucwords(terbilang($ratanilai)) ?></i>
			</td>
		</tr>
	</table>
	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
		<tr>
			<td style="width: 10%; text-align: center; height: 35px;">No.</td>
			<td style="width: 30%; text-align: center;">Ekstrakurikuler</td>
			<td style="width: 60%; text-align: center;">Keterangan</td>
		</tr>
		<?php  
		$nomor=1;
		$eskul = mysqli_query($mysqli,"SELECT * FROM siswa_eskul WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$_GET[siswaID]' ORDER BY id_eskul ASC");
		while ($reskul = mysqli_fetch_array($eskul)) {
			$dataeskul = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM eskul WHERE id_eskul='$reskul[id_eskul]'"));
		?>
		<tr>
			<td style="width: 10%; text-align: center; height: 35px;"><?php echo $nomor++ ?>.</td>
			<td style="width: 30%; text-align: justify; padding: 5px; "><?php echo $dataeskul['nama_eskul'] ?></td>
			<td style="width: 60%; text-align: justify; padding: 5px; ">
				<?php  
				if ($reskul['predikat']==1) {
					echo $prilaku = "Berprilaku Cukup Baik selama menjadi anggota ".$dataeskul['nama_eskul']." sekolah.";
				}elseif($reskul['predikat']==2){
					echo $prilaku = "Berprilaku Baik selama menjadi anggota ".$dataeskul['nama_eskul']." sekolah.";
				}elseif($reskul['predikat']==3){
					echo $prilaku = "Berprilaku Sangat Baik selama menjadi anggota ".$dataeskul['nama_eskul']." sekolah.";
				}
				?>
			</td>
		</tr>
		<?php } ?>
	</table>
	<table style="width: 40%; margin-top: 20px; border-collapse: collapse;" border="1">
		<tr>
			<td style="width: 10%; text-align: center; height: 35px;" colspan="2">Ketidakhadiran</td>
		</tr>
		<?php  
		$absen = mysqli_query($mysqli,"SELECT * FROM absen ORDER BY id_absen ASC");
		while($rabsen = mysqli_fetch_array($absen)){
			$presensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(jumlah) AS total_absen FROM presensi WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_absen='$rabsen[id_absen]' AND id_siswa='$_GET[siswaID]'"));
			$total = $presensi['total_absen'];
		?>
		<tr>
			<td style="width: 10%; padding: 5px; height: 15px;"><?php echo $rabsen['absen'] ?></td>
			<td style="width: 10%; padding: 5px; height: 15px;"><?php if($total==0){ echo "-";}else{ echo $total;} ?> hari</td>
		</tr>
		<?php } ?>
	</table>
	<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" >
		<tr>
			<td style="width: 35%; text-align: center;">Mengetahui,</td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				<?php if($sekolah['lokasi_ttd']==1){ echo $sekolah['kabupaten']; }elseif($sekolah['lokasi_ttd']==2){ echo $sekolah['kecamatan'];}elseif($sekolah['lokasi_ttd']==3){ echo $sekolah['desa'];} ?>,
				<?php echo tgl_indonesia($pembagian['tanggal_rapor']) ?> 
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
			<td style="width: 35%; text-align: center;"><b><u>(....................................................)</u></b></td>
			<td style="width: 25%;"></td>
			<td style="width: 35%; text-align: center;">
				<b><u><?php echo $user['nama'] ?></u></b>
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
<script type="text/javascript">window.print();</script>
<?php } ?>