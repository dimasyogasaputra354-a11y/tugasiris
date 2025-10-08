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
            Rombongan Belajar Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Rombongan Belajar Sekolah</li>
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
                      <h3 class="box-title">Daftar Rombongan Belajar Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                        
                      </div>
                    </div><!-- /.box-header -->

                    
                    <div class="box-body  table-responsive">
                      	<table id="example1" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Nama Kelas</th>
                      				<th>Tingkat</th>
                      				<th>Fase</th>
                      				<th>Wali Kelas</th>
                      				<th>Jumlah Siswa</th>
                      				<th>Jumlah Mapel</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' ORDER BY id_tingkat, id_kelas ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      				$tingkat = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tingkat WHERE id_tingkat='$rkelas[id_tingkat]'"));
                      				
                      				$guru = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$rkelas[id_user]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rkelas['nama_kelas'] ?></td>
                      				<td><?php echo $tingkat['tingkat'] ?></td>
                      				<td><?php echo $tingkat['fase'] ?></td>
                      				<td><?php echo $guru['nama'] ?></td>
                      				<td>
                      					<?php  
                      					echo
                      					$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rkelas[id_kelas]'"));
                      					?>
                      					Siswa
                      				</td>
                      				<td>
                      					<?php  
                      					echo
                      					$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rkelas[id_kelas]'"));
                      					?>
                      					Mata Pelajaran
                      				</td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'edit' ?>&dataID=<?php echo $rkelas['id_kelas'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      		
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'hapus' ?>&dataID=<?php echo $rkelas['id_kelas'] ?>" onclick="return confirm('Yakin ?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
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
            Form Tambah Rombongan Belajar Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-university"></i> Daftar Rombongan Belajar Sekolah</a></li>
            <li class="active">Form Tambah Rombongan Belajar Sekolah</li>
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
                      <h3 class="box-title">Form Tambah Rombongan Belajar Sekolah</h3>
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
		                      			<td style="width: 30%;">Nama Kelas</td>
		                      			<td><input type="text" name="nama_kelas" class="form-control input-sm" required="" autocomplete="off" autofocus="" ></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Tingkat</td>
		                      			<td>
		                      				<select name="id_tingkat" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Tingkat</option>
		                      					<?php  
		                      					$tingkat = mysqli_query($mysqli,"SELECT * FROM tingkat WHERE id_jenjang='$sekolah[id_jenjang]' ORDER BY id_tingkat ASC");
		                      					while ($rtingkat = mysqli_fetch_array($tingkat)) {
		                      					?>
		                      					<option value="<?php echo $rtingkat['id_tingkat'] ?>"><?php echo $rtingkat['tingkat']." - Fase ".$rtingkat['fase'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
                              
		                      	</table>
                      		</div>


                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		<tr>
		                      			<td style="width: 30%;">Wali Kelas</td>
		                      			<td>
		                      				<select name="id_user" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Wali Kelas</option>
		                      					<?php  
		                      					$guru = mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY id_user ASC");
		                      					while ($rguru = mysqli_fetch_array($guru)) {
		                      					
		                      						$jumlahwali = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$rguru[id_user]'"));

		                      					?>
		                      					<?php if($jumlahwali == 0){ ?>
		                      					<option value="<?php echo $rguru['id_user'] ?>"><?php echo $rguru['nama'] ?></option>
		                      					<?php } ?>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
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
        if (isset($_POST['simpandata'])) {
        	$nama_kelas = $_POST['nama_kelas'];
        	$id_tingkat = $_POST['id_tingkat'];
        	$id_user = $_POST['id_user'];
        	

        		$simpan = mysqli_query($mysqli,"INSERT INTO kelas SET id_sekolah='$sekolah[id_sekolah]', tahun='$sekolah[tahun]', semester='$sekolah[semester]', nama_kelas='$nama_kelas', id_tingkat='$id_tingkat',  id_user='$id_user'");
	        	if ($simpan) {
	        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
	        	}
        	

        	
        }
        ?>


    	<?php }elseif($_GET['filter']=="edit"){ 
    	$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_kelas='$_GET[dataID]'"));
    	?>
    	<section class="content-header">
          <h1>
            Form Edit Rombongan Belajar Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-university"></i> Daftar Rombongan Belajar Sekolah</a></li>
            <li class="active">Form Edit Rombongan Belajar Sekolah</li>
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
                      <h3 class="box-title">Form Edit Rombongan Belajar Sekolah</h3>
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
		                      			<td style="width: 30%;">Nama Kelas</td>
		                      			<td><input type="text" name="nama_kelas" class="form-control input-sm" required="" autocomplete="off" autofocus="" value="<?php echo $kelas['nama_kelas'] ?>"></td>
		                      		</tr>
		                      		<tr>
		                      			<td style="width: 30%;">Tingkat</td>
		                      			<td>
		                      				<select name="id_tingkat" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Tingkat</option>
		                      					<?php  
		                      					$tingkat = mysqli_query($mysqli,"SELECT * FROM tingkat ORDER BY id_tingkat ASC");
		                      					while ($rtingkat = mysqli_fetch_array($tingkat)) {
		                      						if($kelas['id_tingkat']==$rtingkat['id_tingkat']){
		                      							$seltingkat = "selected";
		                      						}else{
		                      							$seltingkat = "";
		                      						}
		                      					?>
		                      					<option value="<?php echo $rtingkat['id_tingkat'] ?>" <?php echo $seltingkat ?>><?php echo $rtingkat['tingkat'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>

                              
		                      	</table>
                      		</div>


                      		<div class="col-md-6">
                      			<table class="table table-striped table-bordered">
		                      		
		                      		<tr>
		                      			<td style="width: 30%;">Wali Kelas</td>
		                      			<td>
		                      				<select name="id_user" class="form-control input-sm" required="">
		                      					<option value="" required="">Pilih Wali Kelas</option>
		                      					<?php  
		                      					$guru = mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY id_user ASC");
		                      					while ($rguru = mysqli_fetch_array($guru)) {

		                      						if ($kelas['id_user']==$rguru['id_user']) {
		                      							$selguru = "selected";
		                      						}else{
		                      							$selguru = "";
		                      						}

		                      					?>
		                      					<option value="<?php echo $rguru['id_user'] ?>" <?php echo $selguru ?>><?php echo $rguru['nama'] ?></option>
		                      					<?php } ?>
		                      				</select>
		                      			</td>
		                      		</tr>
		                      	</table>
                      		</div>
                      	</div>
                    </div>
                </div>
                </form>
              </div><!-- /.row -->
              	<div class="col-md-12">
              		<p>
              			<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'anggota-kelas' ?>" class="btn btn-primary btn-sm">Anggota Kelas</a>
              			<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'pembelajaran-kelas' ?>" class="btn btn-primary btn-sm">Pembelajaran Kelas</a>
              		</p>

              		<?php  if(empty($_GET['action']) or $_GET['action']=="anggota-kelas"){ ?>

			                  <div class="box box-danger">
			                    <div class="box-header with-border">
			                      <h3 class="box-title">Daftar Aanggota Kelas</h3>
			                      <div class="box-tools pull-right">
			                       <a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModal">Tambah Data</a>
			                      </div>
			                    </div><!-- /.box-header -->
			                    <div class="box-body  ">
			                    	<div class="modal fade" id="myModal" role="dialog">
						              <div class="modal-dialog modal-lg">
						                <!-- Modal content-->
						                <div class="modal-content">
						                  <div class="modal-header" style="background-color: green; color: white;">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>
						                    <h4 class="modal-title">Form Tambah Anggota Kelas</h4>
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
						                       			$siswa = mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY nama_siswa ASC");
						                       			while ($rsiswa = mysqli_fetch_array($siswa)) {
						                       				$jumlahsiswa = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]' AND id_siswa='$rsiswa[id_siswa]'"));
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
						                          <button type="submit" name="simpansiswakelas" class="btn btn-success">Tambah Data</button>
						                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						                        </div>     
						                      </form>
						                  </div>
						                </div>
						              </div>
						            </div>

						            <?php  
						            if (isset($_POST['simpansiswakelas'])) {
						            	$id_siswa = $_POST['siswa'];
						            	$jumlahdata = count($id_siswa);
						            	for ($i=0; $i <$jumlahdata ; $i++) { 
						            		$simpan = mysqli_query($mysqli,"INSERT INTO siswa_kelas SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$_GET[dataID]', id_siswa='$id_siswa[$i]'");
						            		if ($simpan) {
						            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
						            		}
						            	}
						            }
						            ?>


			                    	<table id="example3" class="table table-striped table-bordered" data-page-length="100">
			                    		<thead>
			                    		<tr>
			                    			<td>No</td>
			                    			<td>Nama Siswa</td>
			                    			<td>NIS / NISN</td>
			                    			<td>Kelamin</td>
			                    			<td>Agama</td>
			                    			<td>Tempat, Tanggal Lahir</td>
			                    			<td>Aksi</td>
			                    		</tr>
			                    		</thead>
			                    		<?php  
			                    		$nomor=1;
			                    		$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]' ORDER BY id_siswa ASC");
			                    		while ($rsiswa = mysqli_fetch_array($siswa)) {
			                    			$datasiswa = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa WHERE id_siswa='$rsiswa[id_siswa]'"));
			                    		?>
			                    		<tr>
			                    			<td><?php echo $nomor++ ?></td>
			                    			<td><?php echo $datasiswa['nama_siswa'] ?></td>
			                    			<td><?php echo $datasiswa['nis']." / ".$datasiswa['nisn'] ?></td>
			                    			<td><?php echo $datasiswa['kelamin'] ?></td>
			                    			<td><?php echo $datasiswa['agama'] ?></td>
			                    			<td><?php echo $datasiswa['tempat_lahir'].", ".$datasiswa['tanggal_lahir'] ?></td>
			                    			<td>
			                    				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'hapus-siswa-kelas' ?>&siswaID=<?php echo $rsiswa['id_siswa_kelas'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fa fa-trash"></i></a>
			                    			</td>
			                    		</tr>
			                    		<?php } ?>
			                    	</table>
			                    </div>
			                  </div>
              		<?php }elseif($_GET['action']=="pembelajaran-kelas"){ ?>
              				<div class="box box-danger">
			                    <div class="box-header with-border">
			                      <h3 class="box-title">Daftar Pembelajaran Kelas</h3>
			                      <div class="box-tools pull-right">
			                       <a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModal">Tambah Data</a>
			                      </div>
			                    </div><!-- /.box-header -->
			                    	<div class="modal fade" id="myModal" role="dialog">
						              <div class="modal-dialog modal-lg">
			                    		<div class="modal-content">
						                  <div class="modal-header" style="background-color: green; color: white;">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>
						                    <h4 class="modal-title">Form Tambah Mata Pelajaran Kelas</h4>
						                  </div>
						                  <div class="modal-body">
						                    <form method="POST" >
						                       	<table id="example1" class="table table-striped table-bordered" data-page-length="100">
						                       		<thead>
						                       			<tr>
						                       				<th>No</th>
						                       				<th>Select</th>
							                    			<th>Mata Pelajaran</th>
							                    			<th>Kelompok</th>
							                    			<th>Kode</th>
						                       			</tr>
						                       		</thead>
						                       		<tbody>
						                       			<?php  
						                       			$nomor = 1;
						                       			$siswa = mysqli_query($mysqli,"SELECT * FROM mapel 
						                       			JOIN kelompok_mapel ON mapel.id_kelompok = kelompok_mapel.id_kelompok
						                       			ORDER BY urut ASC");
						                       			while ($rsiswa = mysqli_fetch_array($siswa)) {

						                       				$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]' AND id_mapel='$rsiswa[id_mapel]'"));
						                       			?>
						                       			<?php if($jumlahmapel==0){ ?>
						                       			<tr>
						                       				<td><?php echo $nomor++ ?></td>
						                       				<td><input type="checkbox" name="mapel[]" value="<?php echo $rsiswa['id_mapel'] ?>"></td>
							                    			<td><?php echo $rsiswa['nama_mapel'] ?></td>
							                    			<td><?php echo $rsiswa['kelompok'] ?></td>
							                    			<td><?php echo $rsiswa['urut'] ?></td>
						                       			</tr>
						                       		<?php } ?>
						                       			<?php } ?>
						                       		</tbody>
						                       	</table>
						                        
						                        <div class="modal-footer">  
						                          <button type="submit" name="simpanmapelkelas" class="btn btn-success">Tambah Data</button>
						                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						                        </div>     
						                      </form>
						                  </div>
						                </div>
						              </div>
						            </div>


						            <?php  
						            if (isset($_POST['simpanmapelkelas'])) {
						            	$mapel = $_POST['mapel'];
						            	$jumlahpilih = count($mapel);

						            	for ($i=0; $i <$jumlahpilih ; $i++) { 
						            		$simpan = mysqli_query($mysqli,"INSERT INTO mapel_kelas SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$_GET[dataID]', id_mapel='$mapel[$i]' ");
						            		if ($simpan) {
						            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
						            		}
						            	}
						            }
						            ?>







			                    <div class="box-body  ">
			                    	<table class="table table-striped table-bordered">
			                    		<tr>
			                    			<td>No</td>
			                    			<td>Mata Pelajaran</td>
			                    			<td>Kelompok</td>
			                    			<td>Kode</td>
			                    			<td>Guru Pengampuh</td>
			                    			<td>Aksi</td>
			                    		</tr>
			                    		<?php  
			                    		$nomormapel=1;
			                    		$mapel = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
			                    		JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
			                    		JOIN kelompok_mapel ON mapel.id_kelompok = kelompok_mapel.id_kelompok
			                    		WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$_GET[dataID]' ORDER BY urut ASC");
			                    		while ($rmapel = mysqli_fetch_array($mapel)) {
			                    			$guru = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM users WHERE id_user='$rmapel[id_user]'"));
			                    		?>
			                    		<tr>
			                    			<td><?php echo $nomormapel++ ?></td>
			                    			<td><?php echo $rmapel['nama_mapel'] ?></td>
			                    			<td><?php echo $rmapel['kelompok'] ?></td>
			                    			<td><?php echo $rmapel['s_mapel'] ?></td>
			                    			<td>
			                    				<a href="" data-toggle="modal" data-target="#myModal<?php echo $rmapel['id_mapel_kelas']?>">
			                    				<?php if($rmapel['id_user']==0){ echo "Pilih Guru"; }else{ echo $guru['nama'];} ?>
			                    				</a>
			                    			</td>

			                    			<div class="modal fade" id="myModal<?php echo $rmapel['id_mapel_kelas']?>" role="dialog">
								              <div class="modal-dialog">
					                    		<div class="modal-content">
								                  <div class="modal-header" style="background-color: green; color: white;">
								                    <button type="button" class="close" data-dismiss="modal">&times;</button>
								                    <h4 class="modal-title">Form Pilih Guru Pengampuh</h4>
								                  </div>
								                  <div class="modal-body">
								                    <form method="POST" >
								                      	<input type="hidden" name="id_mapel_kelas" value="<?php echo $rmapel['id_mapel_kelas'] ?>">
								                      	<div class="form-group">
								                      		<label>Pilih Guru Pengampuh</label> <br>
								                      		<select name="id_user" class="form-control select2" required="" style="width: 100%;">
								                      			<option value="" required="">Pilih Guru</option>
								                      			<?php  
								                      			$nomor = 1;
								                      			$users = mysqli_query($mysqli,"SELECT * FROM users WHERE id_sekolah='$sekolah[id_sekolah]' ORDER BY id_user ASC");
								                      			while ($rusers = mysqli_fetch_array($users)) {
								                      				
								                      				$jumlahdataguru = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_kelas WHERE id_user='$rusers[id_user]' AND id_mapel_kelas='$rmapel[id_mapel_kelas]'"));
								                      				if ($jumlahdataguru==0) {
								                      					$sele = "";
								                      				}else{
								                      					$sele = "selected";
								                      				}
								                      			?>
								                      			<option value="<?php echo $rusers['id_user'] ?>" <?php echo $sele ?>><?php echo $rusers['nama'] ?></option>
								                      			<?php } ?>
								                      		</select>
								                      	</div>
								                        
								                        <div class="modal-footer">  
								                          <button type="submit" name="pilihguru" class="btn btn-success">Tambah Data</button>
								                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
								                        </div>     
								                      </form>
								                  </div>
								                </div>
								              </div>
								            </div>

								            <?php  
								            if (isset($_POST['pilihguru'])) {
								            	$id_user = $_POST['id_user'];
								            	$simpan = mysqli_query($mysqli,"UPDATE mapel_kelas SET id_user='$id_user' WHERE id_mapel_kelas='$_POST[id_mapel_kelas]'");
								            	if ($simpan) {
								            		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
								            	}
								            }
								            ?>

			                    			<td>
			                    				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'hapus-pembelajaran' ?>&pembelajaranID=<?php echo $rmapel['id_mapel_kelas'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fa fa-trash"></i></a>
			                    			</td>
			                    		</tr>
			                    		<?php } ?>
			                    	</table>
			                    </div>
			                  </div>
			        <?php }elseif($_GET['action']=="hapus-pembelajaran"){ 

			        $hapuspembelajaran = mysqli_query($mysqli,"DELETE FROM mapel_kelas WHERE id_mapel_kelas='$_GET[pembelajaranID]'");
			        if ($hapuspembelajaran) {
			        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'pembelajaran-kelas' ?>";</script><?php
			        }

			        ?>


			    <?php }elseif($_GET['action']=="hapus-siswa-kelas"){ 

			        $hapuspembelajaran = mysqli_query($mysqli,"DELETE FROM siswa_kelas WHERE id_siswa_kelas='$_GET[siswaID]'");
			        if ($hapuspembelajaran) {
			        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'anggota-kelas' ?>";</script><?php
			        }

			        ?>

              		<?php } ?>



              	</div>
        </section><!-- /.content -->

        <?php  
        if (isset($_POST['editdata'])) {
        	$nama_kelas = $_POST['nama_kelas'];
        	$id_tingkat = $_POST['id_tingkat'];
        	$id_user = $_POST['id_user'];
        	

        		$simpan = mysqli_query($mysqli,"UPDATE kelas SET nama_kelas='$nama_kelas', id_tingkat='$id_tingkat',  id_user='$id_user' WHERE id_kelas='$_GET[dataID]'");
	        	if ($simpan) {
	        		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
	        	}
        	

        	
        }
        ?>


    	<?php }elseif($_GET['filter']=="hapus"){ 

    	$hapuskelas = mysqli_query($mysqli,"DELETE FROM kelas WHERE id_kelas='$_GET[dataID]'");
    	$hapussiswakelas = mysqli_query($mysqli,"DELETE FROM siswa_kelas WHERE id_kelas='$_GET[dataID]'");
    	$hapuspembelajaran = mysqli_query($mysqli,"DELETE FROM pembelajaran_kelas WHERE id_kelas='$_GET[dataID]'");

    	if ($hapuskelas || $hapussiswakelas || $hapuspembelajaran) {
        	?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
        }

    	?>


    	

    	<?php } ?>
        	


<?php } ?>