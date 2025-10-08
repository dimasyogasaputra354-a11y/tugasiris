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
            Mata Pelajaran Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Mata Pelajaran Sekolah</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'tambah' ?>" class="btn btn-primary btn-sm">Tambah Data</a>
          <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'upload' ?>" class="btn btn-warning btn-sm">Upload Data</a>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Mata Pelajaran Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example1" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Nama Mata Pelajaran</th>
                      				<th>Kode</th>
                      				<th>Kelompok</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$mapel = mysqli_query($mysqli,"SELECT * FROM mapel ORDER BY id_kelompok, urut ASC");
                      			while ($rmapel = mysqli_fetch_array($mapel)) {
                      			$kelompok = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelompok_mapel WHERE id_kelompok='$rmapel[id_kelompok]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rmapel['nama_mapel'] ?></td>
                      				<td><?php echo $rmapel['s_mapel'] ?></td>
                      				<td><?php echo $kelompok['kelompok'] ?></td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'edit' ?>&dataID=<?php echo $rmapel['id_mapel'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      		
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'hapus' ?>&dataID=<?php echo $rmapel['id_mapel'] ?>" onclick="return confirm('Yakin ?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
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
            Form Tambah Mata Pelajaran Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-book"></i> Daftar Mata Pelajaran Sekolah</a></li>
            <li class="active">Form Tambah Mata Pelajaran Sekolah</li>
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
                      <h3 class="box-title">Form Tambah Mata Pelajaran Sekolah</h3>
                      <div class="box-tools pull-right">
                        <a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
                        <button type="submit" name="simpandata" class="btn btn-success btn-sm">Simpan Data</button>
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">

                      	<div class="row">
                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Nama Mata Pelajaran</td>
		                      			<td><input type="text" name="nama_mapel" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Kategori</td>
		                      			<td>
		                      				<select name="id_kelompok" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Kelompok Mapel</option>
		                      					<?php  
		                      					$kelompok = mysqli_query($mysqli,"SELECT * FROM kelompok_mapel ORDER BY id_kelompok ASC");
		                      					while ($rkelompok = mysqli_fetch_array($kelompok)) {
		                      					?>
		                      					<option value="<?php echo $rkelompok['id_kelompok'] ?>"><?php echo $rkelompok['kelompok'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>

		                      		
		                      		
		                      	</table>
                      		</div>


                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Kode Mapel</td>
		                      			<td><input type="text" name="s_mapel" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Urutan Mapel</td>
		                      			<td><input type="number" name="urut" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      	</table>
                      		</div>

                      	</div>
                      	</form>
                      	
                      	</div>

                    </div>
                </div>
                
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['simpandata'])) {
        	$nama_mapel = $_POST['nama_mapel'];
        	$id_kelompok = $_POST['id_kelompok'];
        	$s_mapel = $_POST['s_mapel'];
        	$urut = $_POST['urut'];
        	

        		$simpan = mysqli_query($mysqli,"INSERT INTO mapel SET id_kelompok='$id_kelompok', nama_mapel='$nama_mapel', s_mapel='$s_mapel', urut='$urut'");
	        	if ($simpan) {
	        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>";</script><?php
	        	}
        	
        }
        ?>


    	<?php }elseif($_GET['filter']=="edit"){ 
    	$mapel = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM mapel WHERE id_mapel='$_GET[dataID]'"));
    	?>
    	<section class="content-header">
          <h1>
            Form Tambah Mata Pelajaran Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-book"></i> Daftar Mata Pelajaran Sekolah</a></li>
            <li class="active">Form Tambah Mata Pelajaran Sekolah</li>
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
                      <h3 class="box-title">Form Tambah Mata Pelajaran Sekolah</h3>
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
		                      			<td style="width: 30%;">Nama Mata Pelajaran</td>
		                      			<td><input type="text" name="nama_mapel" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $mapel['nama_mapel'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Kategori</td>
		                      			<td>
		                      				<select name="id_kelompok" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Kelompok Mapel</option>
		                      					<?php  
		                      					$kelompok = mysqli_query($mysqli,"SELECT * FROM kelompok_mapel ORDER BY id_kelompok ASC");
		                      					while ($rkelompok = mysqli_fetch_array($kelompok)) {
		                      						if ($mapel['id_kelompok']==$rkelompok['id_kelompok']) {
		                      							$selmapel = "selected";
		                      						}else{
		                      							$selmapel = "";
		                      						}
		                      					?>
		                      					<option value="<?php echo $rkelompok['id_kelompok'] ?>" <?php echo $selmapel ?>><?php echo $rkelompok['kelompok'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>

		                      		
		                      		
		                      	</table>
                      		</div>
                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Kode Mapel</td>
		                      			<td><input type="text" name="s_mapel" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $mapel['s_mapel'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Urutan Mapel</td>
		                      			<td><input type="number" name="urut" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $mapel['urut'] ?>"></td>
		                      		</tr>
		                      	</table>
                      		</div>

                      	</div>
                      	</form>
                      	
                      	</div>
                    </div>
                </div>
                
              </div><!-- /.row -->

        </section><!-- /.content -->

        <?php  
        if (isset($_POST['editdata'])) {
        	$nama_mapel = $_POST['nama_mapel'];
        	$id_kelompok = $_POST['id_kelompok'];
        	$s_mapel = $_POST['s_mapel'];
        	$urut = $_POST['urut'];
        	

        		$simpan = mysqli_query($mysqli,"UPDATE mapel SET nama_mapel='$nama_mapel', id_kelompok='$id_kelompok', s_mapel='$s_mapel', urut='$urut' WHERE id_mapel='$_GET[dataID]'");
	        	if ($simpan) {
	        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
	        	}

        	
        }
        ?>


    	<?php }elseif($_GET['filter']=="hapus"){ 

    	$hapusmapel = mysqli_query($mysqli,"DELETE FROM mapel WHERE id_mapel='$_GET[dataID]'");
    	$hapuspembelajaran = mysqli_query($mysqli,"DELETE FROM pembelajaran_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$_GET[dataID]'");

    	if ($hapusmapel || $hapuspembelajaran ) {
        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        }

    	?>



    	<?php }elseif($_GET['filter']=="upload"){ ?>

    	<section class="content-header">
          <h1>
            Form Upload Mata Pelajaran Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-book"></i> Daftar Mata Pelajaran Sekolah</a></li>
            <li class="active">Form Upload Mata Pelajaran Sekolah</li>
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
                      <h3 class="box-title">Form Upload Mata Pelajaran Sekolah</h3>
                      <div class="box-tools pull-right">
                        <a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
                        <button type="submit" name="upload" class="btn btn-success btn-sm">Upload Data</button>
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">

                      	<div class="row">
                      		<div class="col-md-12">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Nama Mata Pelajaran</td>
		                      			<td><input type="file" name="file" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Kategori</td>
		                      			<td>
		                      				<a href="../asset/format/format-mata-pelajaran.xls" target="_blank" class="btn btn-primary btn-sm">Unduh Format Excel</a>
		                      			</td>
		                      		</tr>

		                      		
		                      		
		                      	</table>
                      		</div>
                      	</div>
                      	</form>


                      	<?php  
				        if (isset($_POST['upload'])) {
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
									$kelompok = htmlspecialchars(addslashes($data->val($i,2)));
						        	$nama_mapel = $data->val($i, 3);
						        	$s_mapel = $data->val($i, 4);
						        	$urutan = $data->val($i, 5);

									mysqli_query($mysqli,"INSERT INTO mapel SET id_sekolah='$sekolah[id_sekolah]', id_kelompok='$kelompok', nama_mapel='$nama_mapel', s_mapel='$s_mapel', urut='$urutan'");
									
					
								}
								// hapus kembali file .xls yang di upload tadi
								unlink($_FILES['file']['name']);
								// alihkan halaman ke index.php
								?><script type="text/javascript">alert('Berhasil Mengupload <?php echo $jumlah_baris-1?> Data'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>";</script><?php
				        }
				        ?>



                      	</div>
                    </div>
                </div>
                
              </div><!-- /.row -->

        </section><!-- /.content -->

    	<?php } ?>
        	


<?php } ?>