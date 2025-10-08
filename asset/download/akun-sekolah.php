<?php
session_start();

if (empty($_SESSION['id_user'])) {
?><script type="text/javascript">
		alert('Harap Login Terlebih Dahulu');
		window.location.href = "../../pages/";
	</script><?php
			} else {

				include "../../config/function_antiinjection.php";
				include "../../config/koneksi.php";
				include "../../config/kode.php";
				include "../../config/function_date.php";


				$user = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'"));
				$guru = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM users WHERE id_user='$_GET[dataID]' "));
				$sekolah = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM sekolah WHERE id_sekolah='$guru[id_sekolah]' "));

				?>
	<!DOCTYPE html>
	<html>

	<head>
		<title><?php echo "Akun Login Pendidik " . $guru['nama'] ?></title>
	</head>

	<body>

		<table style="width: 100%; margin-top: 30px; border-collapse: collapse;">
			<tr>
				<td style="width: 10%; text-align: center;" rowspan="4">
					<img src="../../asset/dist/img/<?php echo $user['foto'] ?>" style="width: 100%;">
				</td>
				<td style="width: 90%; text-align: center; font-size: 18px;">
					LAYANAN APLIKASI AKADEMIK PONPES
				</td>
			</tr>
			<tr>
				<td style="width: 90%; text-align: center; font-size: 18px;"><b>PONPES SABS</b></td>
			</tr>
			<tr>
				<td style="width: 90%; text-align: center; font-size: 12px;"><i>Alamat : Jln. Raya Mauk Km. 16, Kec. Mauk, Kab. Tangerang, Prov. Banten</i></td>
			</tr>
			<tr>
				<td style="width: 90%; text-align: center; font-size: 12px;"><i>Email : arfanfx14@gmail.com, Website : https://arfanstudio.com/</td>
			</tr>

		</table>
		<table style="width: 100%; margin-top: 20px; border-collapse: collapse;" border="1">
			<tr>
				<td style="width: 100%; height: 70px; padding-left: 10px;">
					<b>SURAT PEMBERITAHUAN PEMBUATAN PASSWORD</b> <br>
					<b>PUSAT LAYANAN APLIKASI AKADEMIK PONPES</b> <br>
					<b><?php echo strtoupper($sekolah['nama']) ?></b>
				</td>
			</tr>
		</table>
		<table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
			<tr>
				<td style="width: 70%;">
					Kepada Yth. <br>
					<b><?php echo $guru['nama'] ?></b> <br>
					di :- <?php echo $sekolah['nama'] ?>. <br><br>
					Dengan hormat,
				</td>
			</tr>
		</table>
		<table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
			<tr>
				<td style="width: 100%; text-align: justify;">
					Sehubungan dengan penggunaan aplikasi <b>RDS | AKADEMIK PONPES </b> pada <b><?php echo $sekolah['nama'] ?></b> maka kami telah membuatkan akun login saudara dengan informasi sebagai berikut :
				</td>
			</tr>
		</table>
		<table style="width: 80%; margin-top: 20px; border-collapse: collapse;" align="center" border="1">
			<tr>
				<td style="width: 40%; text-align: right; height: 40px; padding: 3px;">
					Nama Pendidik
				</td>
				<td style="width: 60%; text-align: left; height: 40px; padding: 3px;">
					<b><?php echo $guru['nama'] ?></b>
				</td>
			</tr>
			<tr>
				<td style="width: 40%; text-align: right; height: 40px; padding: 3px;">
					Email
				</td>
				<td style="width: 60%; text-align: left; height: 40px; padding: 3px;">
					<b><?php echo $guru['username'] ?></b>
				</td>
			</tr>
			<tr>
				<td style="width: 40%; text-align: right; height: 40px; padding: 3px;">
					Password
				</td>
				<td style="width: 60%; text-align: left; height: 40px; padding: 3px;">
					<b><?php echo $guru['pass'] ?></b>
				</td>
			</tr>
		</table>

		<table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
			<tr>
				<td style="width: 100%; text-align: justify;">
					Setelah anda login, lakukan pengaturan data sekolah anda. Pastikan password baru yang anda buat MUDAH DIINGAT dan
					AMAN. Anda bertanggung jawab penuh terhadap kerahasian dan keamanan AKUN PTK ini.
				</td>
			</tr>
		</table>
		<table style="width: 100%; margin-top: 40px; border-collapse: collapse;">
			<tr>
				<td style="width: 60%; text-align: justify;"></td>
				<td style="width: 40%; text-align: left;"><?php echo $sekolah['kabupaten'] ?>, <?php echo tgl_indonesia(date('Y-m-d')) ?></td>
			</tr>
			<tr>
				<td style="width: 60%; text-align: justify;"></td>
				<td style="width: 40%; text-align: left;">Hormat Kami,</td>
			</tr>
			<tr>
				<td style="width: 60%; text-align: justify; height:50px;"></td>
				<td style="width: 40%; text-align: left;"></td>
			</tr>
			<tr>
				<td style="width: 60%; text-align: justify;"></td>
				<td style="width: 40%; text-align: left;">Admin Aplikasi</td>
			</tr>
			<tr>
				<td style="width: 60%; text-align: justify;"></td>
				<td style="width: 40%; text-align: left;">RDS | AKADEMIK PONPES</td>
			</tr>
			<tr>
				<td style="width: 60%; text-align: justify;"></td>
				<td style="width: 40%; text-align: left;"><b><?php echo $sekolah['kabupaten'] ?> - <?php echo $sekolah['provinsi'] ?></b></td>
			</tr>
		</table>
	</body>

	</html>
	<script type="text/javascript">
		window.print();
	</script>
<?php } ?>