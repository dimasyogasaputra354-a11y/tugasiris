<?php  
session_start();
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Login Terlebih Dahulu!'); window.location.href="login.php";</script><?php
}else{
include "../asset/excel_reader/excel_reader.php";
?>
		
		<?php if(empty($_GET['filter'])){ ?>
		<section class="content-header">
          <h1>
            Daftar Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Daftar Sekolah</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'tambah' ?>" class="btn btn-primary btn-sm">Tambah Data</a>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example2" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>NPSN</th>
                      				<th>Jenjang</th>
                      				<th>Status</th>
                      				<th>Nama Sekolah</th>
                      				<th>Operator Sekolah</th>
                      				<th>NIP Operator Sekolah</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$siswa = mysqli_query($mysqli,"SELECT * FROM sekolah 
                      			JOIN jenjang ON sekolah.id_jenjang = jenjang.id_jenjang
                      			JOIN bentuk_sekolah ON sekolah.bentuk_sekolah = bentuk_sekolah.id_bentuk_sekolah
                      			ORDER BY id_sekolah ASC");
                      			while($rsiswa = mysqli_fetch_array($siswa)){

                      				$user = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$rsiswa[id_sekolah]'"));

                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rsiswa['npsn'] ?></td>
                      				<td><?php echo $rsiswa['jenjang'] ?></td>
                      				<td><?php echo $rsiswa['bentuk'] ?></td>
                      				<td><?php echo $rsiswa['nama'] ?></td>
                      				<td><?php echo $user['nama'] ?></td>
                      				<td><?php echo $user['nip'] ?></td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'edit' ?>&dataID=<?php echo $rsiswa['id_sekolah'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>

                      					<a href="../asset/download/akun-sekolah.php?dataID=<?php echo $user['id_user'] ?>" class="btn btn-primary btn-sm" target="_blank"><i class="fa fa-print"></i></a>
                      		
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'hapus' ?>&dataID=<?php echo $rsiswa['id_sekolah'] ?>" onclick="return confirm('Yakin ?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                      				</td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->


    	<?php }elseif($_GET['filter']=="tambah"){ ?>
    	<section class="content-header">
          <h1>
            Form Tambah Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-graduation-cap"></i> Daftar Sekolah</a></li>
            <li class="active">Form Tambah Sekolah</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Form Tambah Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                        
                      </div>
                    </div><!-- /.box-header -->
                    <form method="POST">
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">
                      	<div class="row">
                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">NPSN</td>
		                      			<td><input type="text" name="npsn" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Jenjang</td>
		                      			<td>
		                      				<select name="id_jenjang" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Jenjang</option>
		                      					<?php  
		                      					$jenjang = mysqli_query($mysqli,"SELECT * FROM jenjang ORDER BY id_jenjang ASC");
		                      					while ($rjenjang = mysqli_fetch_array($jenjang)) {
		                      					?>
		                      					<option value="<?php echo $rjenjang['id_jenjang'] ?>"><?php echo $rjenjang['jenjang'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Jenis Sekolah</td>
		                      			<td>
		                      				<select name="id_bentuk_sekolah" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Jenis Sekolah</option>
		                      					<?php  
		                      					$jenis = mysqli_query($mysqli,"SELECT * FROM bentuk_sekolah ORDER BY id_bentuk_sekolah ASC");
		                      					while ($rjenis = mysqli_fetch_array($jenis)) {
		                      					?>
		                      					<option value="<?php echo $rjenis['id_bentuk_sekolah'] ?>"><?php echo $rjenis['bentuk'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Nama Sekolah</td>
		                      			<td><input type="text" name="nama_sekolah" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>

		                      		<tr>
		                      			<td style="width: 30%;">Email</td>
		                      			<td><input type="email" name="email" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		
		                      	</table>
                      		</div>


                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		
		                      		
		                      		<tr>
		                      			<td style="width: 30%;">Nama Operator Sekolah</td>
		                      			<td><input type="text" name="nama" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">NIP</td>
		                      			<td><input type="text" name="nip" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">NUPTK</td>
		                      			<td><input type="text" name="nuptk" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		
		                      	</table>
                      		</div>
                      		
                      	</div>
                      	<hr>
                      	<div class="body-footer text-center">
                      			<button type="submit" name="simpandata" class="btn btn-success btn-sm">Simpan Data</button>
                      		</div>
                    </div>
                </div>
                </form>
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['simpandata'])) {
        	$npsn = $_POST['npsn'];
        	$id_jenjang = $_POST['id_jenjang'];
        	$id_bentuk_sekolah = $_POST['id_bentuk_sekolah'];
        	$nama_sekolah = $_POST['nama_sekolah'];
        	$nama = $_POST['nama'];
        	$nip = $_POST['nip'];
        	$nuptk = $_POST['nuptk'];
        	$email = $_POST['email'];
        	$kode = $_POST['kode'];


        	$sekolah_asal = $_POST['sekolah_asal'];
        	$terima_tanggal = $_POST['terima_tanggal'];
        	$terima_kelas = $_POST['terima_kelas'];


        	$password = password_hash($kode, PASSWORD_DEFAULT);


        	$simpan = mysqli_query($mysqli,"INSERT INTO sekolah SET npsn='$npsn', nama='$nama_sekolah', id_jenjang='$id_jenjang', bentuk_sekolah='$id_bentuk_sekolah', email='$email'");

        	$ambildata = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE npsn='$npsn'"));
        	$id_sekolah = $ambildata['id_sekolah'];

        	$simpanuser = mysqli_query($mysqli,"INSERT INTO users SET id_sekolah='$id_sekolah', jabatan='4', nama='$nama', nip='$nip', nuptk='$nuptk', username='$email', pass='$kode', password='$password'");


        	if ($simpan) {
        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        	}
        }
        ?>


    	<?php }elseif($_GET['filter']=="edit"){ 
    	$siswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sekolah WHERE id_sekolah='$_GET[dataID]'"));
    	$datauser = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$_GET[dataID]' AND jabatan='4'"));
    	?>
    	<section class="content-header">
          <h1>
            Form Edit Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-graduation-cap"></i> Daftar Sekolah</a></li>
            <li class="active">Form Edit Sekolah</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <form method="POST">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title"><?php echo $siswa['nama'] ?></h3>
                      <div class="box-tools pull-right">
                        <a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
                        <button type="submit" name="editdata" class="btn btn-success btn-sm">Simpan Data</button>
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">

                      	<div class="row">
                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">NPSN</td>
		                      			<td><input type="text" name="npsn" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $siswa['npsn'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Jenjang</td>
		                      			<td>
		                      				<select name="id_jenjang" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Jenjang</option>
		                      					<?php  
		                      					$jenjang = mysqli_query($mysqli,"SELECT * FROM jenjang ORDER BY id_jenjang ASC");
		                      					while ($rjenjang = mysqli_fetch_array($jenjang)) {
		                      						if ($siswa['id_jenjang']==$rjenjang['id_jenjang']) {
		                      							$seljenjang = "selected";
		                      						}else{
		                      							$seljenjang = "";
		                      						}
		                      					?>
		                      					<option value="<?php echo $rjenjang['id_jenjang'] ?>" <?php echo $seljenjang ?>><?php echo $rjenjang['jenjang'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Jenis Sekolah</td>
		                      			<td>
		                      				<select name="id_bentuk_sekolah" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Jenis Sekolah</option>
		                      					<?php  
		                      					$jenis = mysqli_query($mysqli,"SELECT * FROM bentuk_sekolah ORDER BY id_bentuk_sekolah ASC");
		                      					while ($rjenis = mysqli_fetch_array($jenis)) {
		                      						if ($siswa['bentuk_sekolah'] = $rjenis['id_bentuk_sekolah']) {
		                      							$selbentuk = "selected";
		                      						}else{
		                      							$selbentuk = "";
		                      						}
		                      					?>
		                      					<option value="<?php echo $rjenis['id_bentuk_sekolah'] ?>" <?php echo $selbentuk ?>><?php echo $rjenis['bentuk'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Nama Sekolah</td>
		                      			<td><input type="text" name="nama_sekolah" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $siswa['nama'] ?>"></td>
		                      		</tr>

		                      		<tr>
		                      			<td style="width: 30%;">Email</td>
		                      			<td><input type="email" name="email" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $siswa['email'] ?>"></td>
		                      		</tr>
		                      		
		                      	</table>
                      		</div>


                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		
		                      		
		                      		<tr>
		                      			<td style="width: 30%;">Nama Operator Sekolah</td>
		                      			<td><input type="text" name="nama" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $datauser['nama'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">NIP</td>
		                      			<td><input type="text" name="nip" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $datauser['nip'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">NUPTK</td>
		                      			<td><input type="text" name="nuptk" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $datauser['nuptk'] ?>"></td>
		                      		</tr>
		                      		
		                      	</table>
                      		</div>

                      	</div>
                    </div>
                </div>
                </form>
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['editdata'])) {
        	$npsn = $_POST['npsn'];
        	$id_jenjang = $_POST['id_jenjang'];
        	$id_bentuk_sekolah = $_POST['id_bentuk_sekolah'];
        	$nama_sekolah = $_POST['nama_sekolah'];
        	$nama = $_POST['nama'];
        	$nip = $_POST['nip'];
        	$nuptk = $_POST['nuptk'];
        	$email = $_POST['email'];
        	$kode = $_POST['kode'];


        	$sekolah_asal = $_POST['sekolah_asal'];
        	$terima_tanggal = $_POST['terima_tanggal'];
        	$terima_kelas = $_POST['terima_kelas'];


        	$password = password_hash($kode, PASSWORD_DEFAULT);


        	$simpan = mysqli_query($mysqli,"UPDATE sekolah SET npsn='$npsn', nama='$nama_sekolah', id_jenjang='$id_jenjang', bentuk_sekolah='$id_bentuk_sekolah', email='$email' WHERE id_sekolah='$_GET[dataID]'");

        	$simpanuser = mysqli_query($mysqli,"UPDATE users SET id_sekolah='$_GET[dataID]', jabatan='4', nama='$nama', nip='$nip', nuptk='$nuptk', username='$email', pass='$kode', password='$password' WHERE id_sekolah='$datauser[id_user]'");


        	if ($simpan) {
        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        	}
        }
        ?>


    	<?php }elseif($_GET['filter']=="hapus"){ 

    	$hapussekolah = mysqli_query($mysqli,"DELETE FROM sekolah WHERE id_sekolah='$_GET[dataID]'");
    	$hapususer = mysqli_query($mysqli,"DELETE FROM users WHERE id_sekolah='$_GET[dataID]'");



    	if ($hapussekolah || $hapususer) {
        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        }

    	?>


    	


    	<?php } ?>
        	


<?php } ?>