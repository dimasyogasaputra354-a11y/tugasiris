<?php  

include "../config/function_antiinjection.php";
include "../config/koneksi.php";
session_start();

?>
<html>
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport"
	content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="icon" type="img/png"
	href="../asset/dist/img/logo.png">
<link
	href="https://cdn.jsdelivr.net/npm/@mdi/font@5.x/css/materialdesignicons.min.css"
	rel="stylesheet">
<!-- Bootstrap CSS -->
<link rel="stylesheet"
	href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
	integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk"
	crossorigin="anonymous">
<link
	href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap"
	rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://paspor-gtk.simpkb.id/casgpo/asset/css/gpk.css">
<title>LOGIN - AKADEMIK PONPES SULTHON AULIA BOARDING SCHOOL</title>

</head>

<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6 col-sm-12 col-lg-4 bg-sidebar p-md-5 p-4 p-sm-0">
				<div class="container">
					<div class="row d-flex justify-content-md-center">
						<div class="col-lg-11 col-md-11 col-sm-12 vertical-center">
							<div class="my-5">
								<img height="100"
									src="../asset/dist/img/logo.png"
									alt="">
							</div>
							<h5 class="font-weight-bold mb-2">Selamat Datang di</h5>
							<h1 class="font-weight-bold">
								AKADEMIK PONPES <br> SULTHON AULIA BOARDING SCHOOL
							</h1>
							<div class="mt-md-4">
								<p>Mari menjadi bagian dari Guru abad
									ke-21 guna memajukan pendidikan inklusif di Indonesia</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 col-md-6 col-sm-12">
				<div class="container">
					<div class="row d-flex justify-content-md-center">
						<div class="col-lg-6 col-md-10 col-sm-12 vertical-center">
							<div class="my-md-5 mt-4 mb-5">
								<h3>
									<b>MASUK</b>
								</h3>
								<p>Silahkan masukkan Username dan Kata Sandi Anda untuk
									melanjutkan ke Aplikasi AKADEMIK PONPES Anda.</p>

								<form  class="mb-3 mt-md-3"  method="post">
									
									<div class="form-group my-3">
										<label><b>Username</b></label>
										<input id="username" name="username" class="form-control" tabindex="1" placeholder="Username" type="text" value="" autocomplete="off" required="" />
									</div>
									<div class="form-group ">
										<label><b>Kata Sandi</b></label>
										<input id="password" name="password" class="form-control boder-left-0" tabindex="2" placeholder="Kata sandi" type="password" value="" autocomplete="off" required="" />
										<span toggle="#password-field"
											class="mdi mdi-eye text-muted field-icon showpassword"
											onclick="myFunction()"></span>
									</div>
									

									<div class="text-right small">
										<a href="./user/password?service=gpk">Lupa Kata Sandi?</a>
									</div>
									
									<button type="submit" name="login" 
										class="btn btn-warning btn-block mt-5 px-5">MASUK APLIKASI</button>
								</form>

								<div class="small text-center my-3">
									Aplikasi <a href="">AKADEMIK PONPES SULTHON AULIA BOARDING SCHOOL</a>
								</div>
								<div class="small text-center my-3">								
									<a class="nav-link" href="http://sulthonaulia.sch.id">Kembali ke beranda</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		function myFunction() {
			var x = document.getElementById("password");
			if (x.type === "password") {
				x.type = "text";
			} else {
				x.type = "password";
			}
		}
	</script>

	<?php  
	if (isset($_POST['login'])) {
		$username = $_POST['username'];
		$password = $_POST['password'];

		$cekdata = mysqli_query($mysqli,"SELECT * FROM users WHERE username='$username' ");
		if (mysqli_num_rows($cekdata)===1) {
			$datalogin = mysqli_fetch_array($cekdata);
			if (password_verify($password, $datalogin['password'])) {
				$_SESSION['id_user'] = $datalogin['id_user'];
				$_SESSION['jabatan'] = $datalogin['jabatan'];
				?><script type="text/javascript">window.location.href="../app/";</script><?php
			}else{
				?><script type="text/javascript">alert('Username atau Password Salah'); window.location.href="../pages/";</script><?php
			}
		}else{
			?><script type="text/javascript">alert('Username atau Password Salah'); window.location.href="../pages/";</script><?php
		}
	}
	?>

	<!-- jQuery first, then Popper.js, then Bootstrap JS -->
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
		integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
		crossorigin="anonymous"></script>
	<script
		src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
		integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
		crossorigin="anonymous"></script>
	<script
		src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
		integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI"
		crossorigin="anonymous"></script>
	<script
		src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.2/jquery.min.js"></script>
</body>
</html>