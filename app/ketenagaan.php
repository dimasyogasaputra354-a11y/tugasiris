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
            GURU PONDOK
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">GURU PONDOK</li>
          </ol>
        </section>

        <section class="content-header">
        	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'tambah' ?>" class="btn btn-primary btn-sm">Tambah Data</a>
            <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'upload' ?>" class="btn btn-warning btn-sm">Uploda Data</a>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar GURU PONDOK</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example1" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Nama Guru</th>
                      				<th>NIP</th>
                      				<th>NUPTK</th>
                      				<th>No. Telepon</th>
                      				<th>Email</th>

                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$guru = mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY jabatan ASC");
                      			while($rguru = mysqli_fetch_array($guru)){
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rguru['nama'] ?></td>
                      				<td><?php echo $rguru['nip'] ?></td>
                      				<td><?php echo $rguru['nuptk'] ?></td>
                      				<td><?php echo $rguru['kontak'] ?></td>
                      				<td><?php echo $rguru['username'] ?></td>
                      				<td>
                      					<a href="?pages=ketenagaan&filter=<?php echo 'edit' ?>&dataID=<?php echo $rguru['id_user'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      					<a href="../asset/download/akun-pendidik.php?dataID=<?php echo $rguru['id_user'] ?>" target="_blank" class="btn btn-success btn-sm"><i class="fa fa-print"></i></a>
                      					<a href="?pages=ketenagaan&filter=<?php echo 'hapus' ?>&dataID=<?php echo $rguru['id_user'] ?>" onclick="return confirm('Yakin ?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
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
            Form Tambah GURU PONDOK
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-users"></i> Daftar GURU PONDOK</a></li>
            <li class="active">Form TambahGURU PONDOK</li>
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
                      <h3 class="box-title">Form Tambah GURU PONDOK</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <form method="POST">
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">

                      	<table class="table table-striped table-bordered">
                      		<tr>
                      			<td style="width: 30%;">Nama Guru</td>
                      			<td><input type="text" name="nama" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">NIP Guru</td>
                      			<td><input type="text" name="nip" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">NUPTK Guru</td>
                      			<td><input type="text" name="nuptk" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">Kontak Guru</td>
                      			<td><input type="number" name="kontak" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">Email Guru</td>
                      			<td><input type="email" name="username" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%; text-align: center;" colspan="2">
                      				<button type="submit" name="simpandata" class="btn btn-success btn-sm">Simpan Data</button>
                      			</td>
                      		</tr>
                      	</table>
                    </div>
                    </form>
                </div>
                
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['simpandata'])) {
        	$nama = $_POST['nama'];
        	$nip = $_POST['nip'];
        	$nuptk = $_POST['nuptk'];
        	$kontak = $_POST['kontak'];
        	$email = $_POST['username'];
        	$pass = $_POST['kode'];
        	$password = password_hash($pass, PASSWORD_DEFAULT);
        	
        	$id_sekolah = $user['id_sekolah'];

        	$simpan = mysqli_query($mysqli,"INSERT INTO users SET id_sekolah='$id_sekolah', jabatan='3', nama='$nama', nip='$nip', nuptk='$nuptk', username='$username', 
        	kontak='$kontak', pass='$pass', password='$password', foto=''");
        	if ($simpan) {
        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        	}else{
        	    ?><script type="text/javascript">alert('Gagal'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        	}
        }
        ?>


    	<?php }elseif($_GET['filter']=="edit"){ 
    		$guru = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$_GET[dataID]'"));
    	?>
    	<section class="content-header">
          <h1>
            Form Edit GURU PONDOK
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-users"></i> Daftar GURU PONDOK</a></li>
            <li class="active">Form Edit GURU PONDOK</li>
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
                      <h3 class="box-title">Form Edit GURU PONDOK</h3>
                      <div class="box-tools pull-right">
                        
                        
                      </div>
                    </div><!-- /.box-header -->
                    <form method="POST">
                    <div class="box-body  ">

                      	<table class="table table-striped table-bordered">
                      		<tr>
                      			<td style="width: 30%;">Nama Guru</td>
                      			<td><input type="text" name="nama" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $guru['nama'] ?>"></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">NIP Guru</td>
                      			<td><input type="text" name="nip" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $guru['nip'] ?>"></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">NUPTK Guru</td>
                      			<td><input type="text" name="nuptk" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $guru['nuptk'] ?>"></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">Kontak Guru</td>
                      			<td><input type="number" name="kontak" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $guru['kontak'] ?>"></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">Email Guru</td>
                      			<td><input type="email" name="username" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $guru['username'] ?>"></td>
                      		</tr>

                      		<tr>
                      			<td style="width: 30%; text-align: center;" colspan="2">
                      				<button type="submit" name="editdata" class="btn btn-success btn-sm">Simpan Data</button>
                      			</td>
                      		</tr>
                      	</table>
                    </div>
                </div>
                </form>
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['editdata'])) {
        	$nama = $_POST['nama'];
        	$nip = $_POST['nip'];
        	$nuptk = $_POST['nuptk'];
        	$kontak = $_POST['kontak'];
        	$email = $_POST['username'];
        	

        	$simpan = mysqli_query($mysqli,"UPDATE users SET nama='$nama', nip='$nip', nuptk='$nuptk', kontak='$kontak', username='$email' WHERE id_user='$_GET[dataID]'");
        	if ($simpan) {
        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        	}
        }
        ?>


    	<?php }elseif($_GET['filter']=="hapus"){ 

    	$hapusguru = mysqli_query($mysqli,"DELETE FROM users WHERE id_user='$_GET[dataID]'");

    	if ($hapusguru) {
        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        }

    	?>


    	<?php }elseif($_GET['filter']=="upload"){ ?>
    	<section class="content-header">
          <h1>
            Form Upload GURU PONDOK
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-users"></i> Daftar GURU PONDOK</a></li>
            <li class="active">Form Upload GURU PONDOK</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <form method="POST" enctype="multipart/form-data">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Form Upload GURU PONDOK</h3>
                      <div class="box-tools pull-right">
                        <a href="?pages=ketenagaan" class="btn btn-primary btn-sm">Kembali</a>
                        <button type="submit" name="uploaddata" class="btn btn-success btn-sm">Simpan Data</button>
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">

                      	<table class="table table-striped table-bordered">
                      		<tr>
                      			<td style="width: 30%;">Pilih File Excel</td>
                      			<td><input type="file" name="file" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
                      		</tr>
                      		<tr>
                      			<td style="width: 30%;">Format Excel Data Guru</td>
                      			<td><a href="../asset/format/format-data-guru.xls" class="btn btn-danger btn-sm">Download Format</a></td>
                      		</tr>
                      			
                      	</table>
                    </div>
                </div>
                </form>
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['uploaddata'])) {
        	   $target = basename($_FILES['file']['name']) ;
				move_uploaded_file($_FILES['file']['tmp_name'], $target);
				 
				// beri permisi agar file xls dapat di baca
				chmod($_FILES['file']['name'],0777);
				 
				// mengambil isi file xls
				$data = new Spreadsheet_Excel_Reader($_FILES['file']['name'],false);
				// menghitung jumlah baris data yang ada
				$jumlah_baris = $data->rowcount($sheet_index=0);
				 
				// jumlah default data yang berhasil di import
				$berhasil = 0;
				for ($i=2; $i<=$jumlah_baris; $i++){
				 
					// menangkap data dan memasukkan ke variabel sesuai dengan kolumnya masing-masing
					$jabatan     = $data->val($i, 2);
					$nama     = $data->val($i, 3);
					$nip = $data->val($i, 4);
					$nuptk = $data->val($i, 5);
					$kontak  = $data->val($i, 6);
					$email = htmlspecialchars(addslashes($data->val($i,7)));
					$pass  = $data->val($i, 8);
					$password = password_hash($pass, PASSWORD_DEFAULT);

						mysqli_query($mysqli,"INSERT into users SET id_sekolah='$user[id_sekolah]', jabatan='$jabatan', nama='$nama', nip='$nip', nuptk='$nuptk', kontak='$kontak', username='$email', pass='$pass', password='$password'");
				}
				// hapus kembali file .xls yang di upload tadi
				unlink($_FILES['file']['name']);
				// alihkan halaman ke index.php
				?><script type="text/javascript">alert('Berhasil Mengupload <?php echo $jumlah_baris-1?> Data'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        }
        ?>


    	<?php } ?>
        	


<?php } ?>