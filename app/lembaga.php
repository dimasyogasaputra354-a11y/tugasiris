<?php  
session_start();
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Login Terlebih Dahulu!'); window.location.href="../pages/";</script><?php
}else{

$tglraport = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM tgl_raport WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));

?>
		<section class="content-header">
          <h1>
            Profil Sekolah
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Profil Sekolah</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-3">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Logo Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  ">
                      	<div class="row">
                      		<div class="col-md-12 text-center">
                      			<div class="form-group">
                      				<img src="../asset/dist/img/<?php echo $sekolah['logo'] ?>" style="width: 30%;">
                      			</div>
                      			<div class="form-group">
                      				<button type="button" class="btn btn-primary btn-sm"
                      				data-toggle="modal" data-target="#myModal"
                      				>Change Photos</button>
                      			</div>
                      		</div>
                      	</div>

                      	<hr>
                      	<form method="POST">
                      	<div class="row">
                      		<div class="col-md-12">
                      			<div class="form-group">
                      				<label>Username</label>
                      				<input type="text" name="username" class="form-control input-sm" required="" value="<?php echo $user['username'] ?>">
                      			</div>
                      			<div class="form-group">
                      				<label>Password</label>
                      				<input type="text" name="pass" class="form-control input-sm" required="" value="<?php echo $user['pass'] ?>">
                      			</div>

                      			<div class="form-group text-center">
                      				<button type="submit" name="updatpassword"  class="btn btn-primary btn-sm"
                      				>Update Account</button>
                      			</div>


                      		</div>
                      	</div>
                      	</form>

                      	<?php  
                      	if (isset($_POST['updatpassword'])) {
                      		$username = $_POST['username'];
                      		$pass = $_POST['pass'];
                      		$password = password_hash($pass, PASSWORD_DEFAULT);

                      		$simpan = mysqli_query($mysqli,"UPDATE users SET username='$username', pass='$pass', password='$password' WHERE id_user='$_SESSION[id_user]'");
                      		if ($simpan) {
                      			?><script type="text/javascript">alert('Silahkan Login Kembali dengan Informasi Akun Baru'); window.location.href="?pages=sign-out";</script><?php
                      		}
                      	}
                      	?>

                      	<hr>
                      	<form method="POST">
                      	<div class="row">
                      		<div class="col-md-12">
                      			<div class="form-group">
                      				<label>Tahun Pelajaran</label>
                      				<select name="id_tahun_pelajaran" class="form-control input-sm" required="">
                      					<option value="" required="">Pilih Tahun Pelajaran</option>
                      					<?php  
                      					$tahun = mysqli_query($mysqli,"SELECT * FROM tahun_pelajaran ORDER BY id_tahun_pelajaran ASC");
                      					while($rtahun = mysqli_fetch_array($tahun)){
                      						if ($sekolah['tahun']==$rtahun['id_tahun_pelajaran']) {
                      							$seltahun = "selected";
                      						}else{
                      							$seltahun = "";
                      						}
                      					?>
                      					<option value="<?php echo $rtahun['id_tahun_pelajaran'] ?>" <?php echo $seltahun ?>><?php echo $rtahun['tahun_pelajaran'] ?></option>
                      					<?php } ?>
                      				</select>
                      			</div>
                      			<div class="form-group">
                      				<label>Semester</label>
                      				<select name="id_semester" class="form-control input-sm" required="">
                      					<option value="" required="">Pilih Semester</option>
                      					<?php  
                      					$semester = mysqli_query($mysqli,"SELECT * FROM semester ORDER BY id_semester ASC");
                      					while($rsemester = mysqli_fetch_array($semester)){
                      						if ($sekolah['semester']==$rsemester['id_semester']) {
                      							$selecsemester = "selected";
                      						}else{
                      							$selecsemester = "";
                      						}
                      					?>
                      					<option value="<?php echo $rsemester['id_semester'] ?>" <?php echo $selecsemester ?>><?php echo $rsemester['semester'] ?></option>
                      					<?php } ?>
                      				</select>
                      			</div>



                      			<div class="form-group">
                      				<label>Tangal Raport Semester</label>
                      				<input type="text" name="tgl_semester" class="form-control input-sm" required="" value="<?php echo $tglraport['tgl_semester'] ?>">
                      			</div>


                      			<div class="form-group text-center">
                      				<button type="submit" name="updatetahun"  class="btn btn-primary btn-sm"
                      				>Update Data Pelaksanaan</button>
                      			</div>


                      		</div>
                      	</div>
                      	</form>

                      	<?php  
                      	if (isset($_POST['updatetahun'])) {
                      		$id_tahun_pelajaran = $_POST['id_tahun_pelajaran'];
                      		$id_semester = $_POST['id_semester'];

                      		$simpan = mysqli_query($mysqli,"UPDATE sekolah SET tahun='$id_tahun_pelajaran', semester='$id_semester' WHERE id_sekolah='$sekolah[id_sekolah]'");

                      		$cekdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM tgl_raport WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$id_tahun_pelajaran' AND semester='$id_semester'"));
                      		if ($cekdata==0) {
                      			mysqli_query($mysqli,"INSERT INTO tgl_raport SET id_sekolah='$sekolah[id_sekolah]', tahun='$id_tahun_pelajaran', semester='$id_semester', tgl_mid='$_POST[tgl_mid]', tgl_semester='$_POST[tgl_semester]'");
                      		}else{
                      			mysqli_query($mysqli,"UPDATE tgl_raport SET tgl_mid='$_POST[tgl_mid]', tgl_semester='$_POST[tgl_semester]' WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$id_tahun_pelajaran' AND semester='$id_semester' ");
                      		}


                      		if ($simpan) {
                      			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
                      		}
                      	}
                      	?>

                    </div><!-- /.box-body -->
                   
                  </div><!--/.box -->
                </div><!-- /.col -->

                <div class="col-md-9">
                  <!-- USERS LIST -->
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Data Induk Sekolah</h3>
	                      <div class="box-tools pull-right">
	                        
	                      </div>
	                    </div><!-- /.box-header -->
	                    <form method="POST">
	                    <div class="box-body">
	                    	<div class="row">
	                    		<div class="col-md-6">
	                    			<table class="table table-striped">
	                    				<tr>
	                    					<td style="width: 30%;">NPSN</td>
	                    					<td><input type="number" name="npsn" class="form-control input-sm" value="<?php echo $sekolah['npsn'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Nama Sekolah</td>
	                    					<td><input type="text" name="nama" class="form-control input-sm" value="<?php echo $sekolah['nama'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Alamat Sekolah</td>
	                    					<td><input type="text" name="alamat" class="form-control input-sm" value="<?php echo $sekolah['alamat'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Kontak Sekolah</td>
	                    					<td><input type="text" name="kontak" class="form-control input-sm" value="<?php echo $sekolah['kontak'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Email Sekolah</td>
	                    					<td><input type="text" name="email" class="form-control input-sm" value="<?php echo $sekolah['email'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Website Sekolah</td>
	                    					<td><input type="text" name="website" class="form-control input-sm" value="<?php echo $sekolah['website'] ?>" required=""></td>
	                    				</tr>
	                    				

	                    			</table>
	                    		</div>


	                    		<div class="col-md-6">
	                    			<table class="table table-striped">

	                    				<tr>
	                    					<td style="width: 30%;">Desa / Kelurahan</td>
	                    					<td><input type="text" name="desa" class="form-control input-sm" value="<?php echo $sekolah['desa'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Kecamatan</td>
	                    					<td><input type="text" name="kecamatan" class="form-control input-sm" value="<?php echo $sekolah['kecamatan'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Kabupaten</td>
	                    					<td><input type="text" name="kabupaten" class="form-control input-sm" value="<?php echo $sekolah['kabupaten'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Provinsi</td>
	                    					<td><input type="text" name="provinsi" class="form-control input-sm" value="<?php echo $sekolah['provinsi'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">Lokasi TTD Dokumen</td>
	                    					<td>
	                    						<select name="lokasi_ttd_dokumen" class="form-control input-sm" required="">
	                    							<option value="" required="">Pilih Lokasi TTD Dokumen</option>
	                    							<option value="1" <?php if($sekolah['lokasi_ttd_dokumen']==1){ echo "selected";} ?>>Kabupaten</option>
	                    							<option value="2" <?php if($sekolah['lokasi_ttd_dokumen']==2){ echo "selected";} ?>>Kecamatan</option>
	                    							<option value="3" <?php if($sekolah['lokasi_ttd_dokumen']==3){ echo "selected";} ?>>Desa / Kelurahan</option>
	                    						</select>
	                    					</td>
	                    				</tr>
	                    				
	                    			</table>
	                    		</div>
	                    	</div>
	                    	<hr>
	                    	<div class="body-footer text-center">
	                    		<button type="submit" name="simpanprofil" class="btn btn-primary btn-sm">Perbaharui Data</button>
	                    	</div>
	                    </div>
	                    </form>
                	</div>
            	</div>
            	<?php  
	        	if (isset($_POST['simpanprofil'])) {
	        		$npsn = $_POST['npsn'];
	        		$nama_sekolah = $_POST['nama'];
	        		$alamat = $_POST['alamat'];
	        		$kontak = $_POST['kontak'];
	        		$email = $_POST['email'];
	        		$website = $_POST['website'];
	        		$desa = $_POST['desa'];
	        		$kecamatan = $_POST['kecamatan'];
	        		$kabupaten = $_POST['kabupaten'];
	        		$provinsi = $_POST['provinsi'];
	        		$lokasi_ttd_dokumen = $_POST['lokasi_ttd_dokumen'];

	        		$simpan = mysqli_query($mysqli,"UPDATE sekolah SET npsn='$npsn', nama='$nama_sekolah', alamat='$alamat', kontak='$kontak', email='$email', website='$website', desa='$desa', kecamatan='$kecamatan', kabupaten='$kabupaten', provinsi='$provinsi', lokasi_ttd_dokumen='$lokasi_ttd_dokumen' WHERE id_sekolah='$user[id_sekolah]'");
	        		if ($simpan) {
	        			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
	        		}
	        	}
	        	?>


            	<div class="col-md-9">
                  <!-- USERS LIST -->
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Data Kepala Sekolah</h3>
	                      <div class="box-tools pull-right">
	                        
	                      </div>
	                    </div><!-- /.box-header -->
	                    <form method="POST">
	                    <div class="box-body">
	                    	<div class="row">
	                    		<div class="col-md-12">
	                    			<table class="table table-striped">
	                    				<tr>
	                    					<td style="width: 30%;">Nama Kepala Sekolah</td>
	                    					<td><input type="text" name="nama" class="form-control input-sm" value="<?php echo $kepala['nama'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">NIP</td>
	                    					<td><input type="text" name="nip" class="form-control input-sm" value="<?php echo $kepala['nip'] ?>" required=""></td>
	                    				</tr>
	                    				<tr>
	                    					<td style="width: 30%;">NUPTK</td>
	                    					<td><input type="text" name="nuptk" class="form-control input-sm" value="<?php echo $kepala['nuptk'] ?>" required=""></td>
	                    				</tr>
	                    				

	                    			</table>
	                    		</div>

	                    	</div>
	                    	<hr>
	                    	<div class="body-footer text-center">
	                    		<button type="submit" name="simpankepala" class="btn btn-primary btn-sm">Perbaharui Data</button>
	                    	</div>
	                    </div>
	                    </form>
                	</div>
            	</div>

            	<?php  
            	if (isset($_POST['simpankepala'])) {
            		$nama = $_POST['nama'];
            		$nip = $_POST['nip'];
            		$nuptk = $_POST['nuptk'];

            		$cekdata = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM kepala_sekolah WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'"));

            		if ($cekdata==0) {
            			$simpan = mysqli_query($mysqli,"INSERT INTO kepala_sekolah SET id_sekolah='$sekolah[id_sekolah]', tahun='$sekolah[tahun]', semester='$sekolah[semester]', nama='$nama', nip='$nip', nuptk='$nuptk'");
            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
            		}else{
            			$simpan = mysqli_query($mysqli,"UPDATE kepala_sekolah SET nama='$nama', nip='$nip', nuptk='$nuptk' WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]'");
            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
            		}

            	}
            	?>



              </div><!-- /.row -->

        </section><!-- /.content -->

        	

        	   <div class="modal fade" id="myModal" role="dialog">
              <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header" style="background-color: green; color: white;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Change Photos</h4>
                  </div>
                  <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                       
                        <div class="form-group">
                          <label>Select Picture</label>
                          <input type="file" name="file" class="form-control" value="<?php echo $row['nama']; ?>">      
                        </div>
                        
                        <div class="modal-footer">  
                          <button type="submit" name="uploadfoto" class="btn btn-success">Update Photos</button>
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>     
                      </form>
                  </div>
                </div>
              </div>
            </div>
            <?php  
            if (isset($_POST['uploadfoto'])) {
            	$ekstensi_diperbolehkan	= array('png','jpg');
				$nama = $_FILES['file']['name'];
				$x = explode('.', $nama);
				$ekstensi = strtolower(end($x));
				$ukuran	= $_FILES['file']['size'];
				$file_tmp = $_FILES['file']['tmp_name'];
				$fotobaru = $sekolah['npsn']."-".$nama;
				$fotolama = $sekolah['logo'];	

				unlink('../asset/dist/img/'.$fotolama);
	 
				if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
					if($ukuran < 1044070){			
						move_uploaded_file($file_tmp, '../asset/dist/img/'.$fotobaru);
						$query = mysqli_query($mysqli, "UPDATE sekolah SET logo='$fotobaru' WHERE id_sekolah='$user[id_sekolah]'");
						if($query){
							?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
						}else{
							?><script type="text/javascript">alert('Gagal'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
						}
					}else{
						?><script type="text/javascript">alert('Gagal, Ukuran Terlalu Besar'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
					}
				}else{
					?><script type="text/javascript">alert('Gagal, Ekstensi Tidak Diizinkan'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
				}
	        }
            ?>

<?php } ?>