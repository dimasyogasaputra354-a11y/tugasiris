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
            Daftar Ekestrakurikuler Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Mata Pelajaran Sekolah</li>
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
                      <h3 class="box-title">Daftar Ekstrakurikuler</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example1" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Ekstrakurikuler</th>
                      				<th>Jumlah Anggota Eskul</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$mapel = mysqli_query($mysqli,"SELECT * FROM eskul WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY id_eskul ASC");
                      			while ($rmapel = mysqli_fetch_array($mapel)) {
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rmapel['nama_eskul'] ?></td>
                      				<td>
                      					<?php  
                      					echo 
                      					$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_eskul WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_eskul='$rmapel[id_eskul]'"));
                      					?>
                      					Anggota
                      				</td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'edit' ?>&dataID=<?php echo $rmapel['id_eskul'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      		
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'hapus' ?>&dataID=<?php echo $rmapel['id_eskul'] ?>" onclick="return confirm('Yakin ?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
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
            Form Tambah Ekstrakurikuler
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-book"></i> Daftar Esktrakurikuler</a></li>
            <li class="active">Form Tambah Ekstrakurikuler</li>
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
                      <h3 class="box-title">Form Tambah Ekstrakurikuler</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                    	<input type="hidden" name="kode" value="<?php echo $kode ?>">
                    	<form method="POST">
                      	<div class="row">
                      		<div class="col-md-12">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Nama Ekstrakurikuler</td>
		                      			<td><input type="text" name="nama_eskul" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%; text-align: center;" colspan="2">
		                      				<button type="submit" name="simpaneskul" class="btn btn-primary btn-sm">Tambah Data</button>
		                      			</td>
		                      		</tr>
		                      	</table>
                      		</div>
                      	</div>
                      	</form>
                      	
                      	<?php  
                      	if (isset($_POST['simpaneskul'])) {
                      		$kode = $_POST['kode'];
                      		$nama_eskul = $_POST['nama_eskul'];

                      		$simpan = mysqli_query($mysqli,"INSERT INTO eskul SET id_sekolah='$sekolah[id_sekolah]', nama_eskul='$nama_eskul'");
                      		if ($simpan) {
                      			?><script type="text/javascript">window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
                      		}
                      	}
                      	?>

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
        	

        		$simpan = mysqli_query($mysqli,"INSERT INTO mapel SET id_sekolah='$sekolah[id_sekolah]', id_kelompok='$id_kelompok', nama_mapel='$nama_mapel', s_mapel='$s_mapel', urut='$urut'");
	        	if ($simpan) {
	        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>";</script><?php
	        	}
        	
        }
        ?>


    	<?php }elseif($_GET['filter']=="edit"){ 
    	$eskul = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM eskul WHERE id_eskul='$_GET[dataID]'"));
    	?>
    	<section class="content-header">
          <h1>
            Detail Eskul <?php echo $eskul['nama_eskul'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-book"></i> Daftar Mata Pelajaran Sekolah</a></li>
            <li class="active">Form Tambah Mata Pelajaran Sekolah</li>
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
                      <h3 class="box-title">Form Edit Ekstrakurikuler</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                    	<form method="POST">
                      	<div class="row">
                      		<div class="col-md-12">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Nama Esktrakurikuler</td>
		                      			<td><input type="text" name="nama_eskul" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $eskul['nama_eskul'] ?>"></td>
		                      		</tr>
		                      		
		                      		<tr>
		                      			<td style="width: 30%; text-align: center;" colspan="2">
		                      				<button type="submit" name="editsimpaneskul" class="btn btn-primary btn-sm">Ubah Data</button>
		                      			</td>
		                      		</tr>
		                      	</table>
                      		</div>
                      	</div>
                      	</form>
                      	<hr>


                      	<div class="row">
                      		<div class="col-md-12">
                      			<p>

                      				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'anggota-eskul' ?>" class="btn btn-warning btn-sm" >Anggota Eskul</a>
                      				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'pembina-eskul' ?>" class="btn btn-warning btn-sm" >Pembina Eskul</a>

                      				<?php if(empty($_GET['action']) or $_GET['action']=="anggota-eskul"){ ?>

                      				<a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahanggota">Tambah Anggota Eskul</a>

                      				<?php }elseif($_GET['action']=="pembina-eskul"){ ?>

                      				<a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahpembina">Tambah Pembina Eskul</a>

                      				<?php } ?>

                      			</p>


                      			<?php if(empty($_GET['action']) or $_GET['action']=="anggota-eskul"){ ?>

                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td>No</td>
		                      			<td>Nama Siswa</td>
		                      			<td>NISN</td>
		                      			<td>Kelas Asal</td>
		                      			<td>Aksi</td>
		                      		</tr>
		                      		
		                      		<?php  
		                      		$nomor=1;
		                      		$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_eskul 
		                      		JOIN siswa ON siswa_eskul.id_siswa = siswa.id_siswa
		                      		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_eskul='$_GET[dataID]' ORDER BY nama_siswa ASC");
		                      		while ($rsiswa = mysqli_fetch_array($siswa)) {
		                      			
		                      			$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
		                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$rsiswa[id_siswa]'"));

		                      			$datakelas =  mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas 
		                      			WHERE id_kelas='$kelas[id_kelas]'"));
		                      		?>
		                      		<tr>
		                      			<td><?php echo $nomor++ ?></td>
		                      			<td><?php echo $rsiswa['nama_siswa'] ?></td>
		                      			<td><?php echo $rsiswa['nisn'] ?></td>
		                      			<td><?php echo $datakelas['nama_kelas'] ?></td>
		                      			<td>
		                      				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'hapus-siswa-eskul' ?>&siswaID=<?php echo $rsiswa['id_siswa_eskul'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fa fa-trash"></i></a>
		                      			</td>
		                      		</tr>
		                      		<?php } ?>
		                      	</table>


		                      	<?php }elseif($_GET['action']=="pembina-eskul"){ ?>
		                      	<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td>No</td>
		                      			<td>Nama Pembina </td>
		                      			<td>NIP</td>
		                      			<td>NUPTK</td>
		                      			<td>Aksi</td>
		                      		</tr>
		                      		
		                      		<?php  
		                      		$nomor=1;
		                      		$siswa = mysqli_query($mysqli,"SELECT * FROM pembina_eskul 
		                      		JOIN users ON pembina_eskul.id_user = users.id_user
		                      		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_eskul='$_GET[dataID]' ORDER BY nama ASC");
		                      		while ($rsiswa = mysqli_fetch_array($siswa)) {
		                      		?>
		                      		<tr>
		                      			<td><?php echo $nomor++ ?></td>
		                      			<td><?php echo $rsiswa['nama'] ?></td>
		                      			<td><?php echo $rsiswa['nip'] ?></td>
		                      			<td><?php echo $rsiswa['nuptk'] ?></td>
		                      			<td>
		                      				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'hapus-pembina' ?>&userID=<?php echo $rsiswa['id_pembina'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fa fa-trash"></i></a>
		                      			</td>
		                      		</tr>
		                      		<?php } ?>
		                      	</table>





		                      	<?php }elseif($_GET['action']=="hapus-siswa-eskul"){ 

		                      	$hapussiswaeskul = mysqli_query($mysqli,"DELETE FROM siswa_eskul WHERE id_siswa_eskul='$_GET[siswaID]'");

							    	if ($hapussiswaeskul) {
							        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'anggota-eskul' ?>";</script><?php
							        }

		                      	?>

		                      <?php }elseif($_GET['action']=="hapus-pembina"){ 

		                      	$hapussiswaeskul = mysqli_query($mysqli,"DELETE FROM pembina_eskul WHERE id_pembina='$_GET[userID]'");

							    	if ($hapussiswaeskul) {
							        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'pembina-eskul' ?>";</script><?php
							        }

		                      	?>



		                      	<?php } ?>


                      		</div>
                      	</div>
                      	</div>




                    </div>
                </div>
                
              </div><!-- /.row -->

        </section><!-- /.content -->

        				<?php  
                      	if (isset($_POST['editsimpaneskul'])) {
                      		$kode = $_POST['kode'];
                      		$nama_eskul = $_POST['nama_eskul'];

                      		$simpan = mysqli_query($mysqli,"UPDATE eskul SET nama_eskul='$nama_eskul' WHERE id_eskul='$_GET[dataID]'");
                      		if ($simpan) {
                      			?><script type="text/javascript">window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
                      		}
                      	}
                      	?>



                      				<div class="modal fade" id="tambahpembina" role="dialog">
						              <div class="modal-dialog">
						                <!-- Modal content-->
						                <div class="modal-content">
						                  <div class="modal-header" style="background-color: green; color: white;">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>
						                    <h4 class="modal-title">Form Pembina Eskul</h4>
						                  </div>
						                  <div class="modal-body">
						                    <form method="POST" >
						                       	
						                       	<div class="form-group">
						                       		<label>Pilih Pembina Ekstrakurikuler</label>
						                       		<select name="id_user" class="form-control input-sm" required="">
						                       			<option value="" required="">Pilih Pembina</option>
						                       			<?php  
						                       			$users = mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY id_user ASC");
						                       			while ($rusers = mysqli_fetch_array($users)) {
						                       				$jumlahdatapembina = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM pembina_eskul WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_eskul='$_GET[dataID]' AND id_user='$rusers[id_user]'"));

						                       			?>
						                       			<?php if($jumlahdatapembina==0){ ?>
						                       			<option value="<?php echo $rusers['id_user'] ?>"><?php echo $rusers['nama'] ?></option>
						                       			<?php } ?>
						                       			<?php } ?>
						                       		</select>
						                       	</div>
						                        
						                        <div class="modal-footer">  
						                          <button type="submit" name="simpanpembina" class="btn btn-success">Tambah Data</button>
						                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						                        </div>     
						                      </form>
						                  </div>
						                </div>
						              </div>
						            </div>

						            <?php  
						            if (isset($_POST['simpanpembina'])) {
						            	$id_user = $_POST['id_user'];
						            	$simpan = mysqli_query($mysqli,"INSERT INTO pembina_eskul SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_eskul='$_GET[dataID]', id_user='$id_user'");
						            	if ($simpan) {
						            		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
						            	}
						            }
						            ?>



        							<div class="modal fade" id="tambahanggota" role="dialog">
						              <div class="modal-dialog modal-lg">
						                <!-- Modal content-->
						                <div class="modal-content">
						                  <div class="modal-header" style="background-color: green; color: white;">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>
						                    <h4 class="modal-title">Form Tambah Anggota Eskul</h4>
						                  </div>
						                  <div class="modal-body">
						                    <form method="POST" >
						                       	
						                       	<table id="example1" class="table table-striped table-bordered" data-page-length="100">
						                       		<thead>
						                       			<tr>
						                       				<th>No</th>
						                       				<th>Select</th>
							                    			<th>Nama Siswa</th>
							                    			<th>NIS / NISN</th>
							                    			<th>Kelamin</th>
							                    			<th>Agama</th>
							                    			<th>Tempat, Tanggal Lahir</th>
						                       			</tr>
						                       		</thead>
						                       		<tbody>
						                       			<?php  
						                       			$nomor = 1;
						                       			$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
						                       			JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
						                       			WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' ORDER BY nama_siswa ASC");
						                       			while ($rsiswa = mysqli_fetch_array($siswa)) {
						                       				$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_eskul WHERE  tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$rsiswa[id_siswa]' AND id_eskul='$_GET[dataID]'"));
						                       			?>
						                       			<?php if($jumlahsiswa==0){ ?>
						                       			<tr>
						                       				<td><?php echo $nomor++ ?></td>
						                       				<td><input type="checkbox" name="siswa[]" value="<?php echo $rsiswa['id_siswa'] ?>"></td>
							                    			<td><?php echo $rsiswa['nama_siswa'] ?></td>
							                    			<td><?php echo $rsiswa['nis']." / ".$rsiswa['nisn'] ?></td>
							                    			<td><?php echo $rsiswa['kelamin'] ?></td>
							                    			<td><?php echo $rsiswa['agama'] ?></td>
							                    			<td><?php echo $rsiswa['tempat_lahir'].", ".$rsiswa['tanggal_lahir'] ?></td>
						                       			</tr>
						                       		<?php } ?>
						                       			<?php } ?>
						                       		</tbody>
						                       	</table>
						                        
						                        <div class="modal-footer">  
						                          <button type="submit" name="siswaeskul" class="btn btn-success">Tambah Data</button>
						                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						                        </div>     
						                      </form>
						                  </div>
						                </div>
						              </div>
						            </div>


						            <?php  
						            if (isset($_POST['siswaeskul'])) {
						            	$siswa = $_POST['siswa'];
						            	$jumlahsiswa = count($siswa);
						            	for ($i=0; $i <$jumlahsiswa ; $i++) { 
						            		
						            		$simpan = mysqli_query($mysqli,"INSERT INTO siswa_eskul SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_eskul='$_GET[dataID]', id_siswa='$siswa[$i]'");

						            		if ($simpan) {
						            			?><script type="text/javascript">window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>";</script><?php
						            		}

						            	}
						            }
						            ?>



			<?php }elseif($_GET['filter']=="edit" and $_GET['action']=="hapus"){ 

	    	$hapussiswaeskul = mysqli_query($mysqli,"DELETE FROM siswa_eskul WHERE id_eskul='$_GET[dataID]' AND id_siswa='$_GET[siswaID]'");

	    	if ($hapussiswaeskul) {
	        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'anggota-eskul' ?>";</script><?php
	        }

	    	?>		

	    	            

    	<?php }elseif($_GET['filter']=="hapus"){ 

    	$hapusmapel = mysqli_query($mysqli,"DELETE FROM eskul WHERE id_eskul='$_GET[dataID]'");
    	$siswaeskul = mysqli_query($mysqli,"DELETE FROM siswa_eskul WHERE id_eskul='$_GET[dataID]'");

    	if ($hapusmapel) {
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