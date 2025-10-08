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
            Kelas Ampuh
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Kelas Ampuh</li>
          </ol>
        </section>


        <!-- Main content -->
        <section class="content">

        	<div class="row">
        		<div class="col-md-12">
                  <!-- USERS LIST -->
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Kelas Ampuh</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table id="example2" class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Mata Pelajaran</th>
                      				<th>Kelompok</th>
                      				<th>Kelas</th>
                      				
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
                      			JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
                      			JOIN kelompok_mapel ON mapel.id_kelompok = kelompok_mapel.id_kelompok
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_user='$_SESSION[id_user]' ORDER BY urut ASC");
                      			while($rsiswa = mysqli_fetch_array($siswa)){
                      				$kelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_kelas='$rsiswa[id_kelas]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rsiswa['nama_mapel'] ?></td>
                      				<td><?php echo $rsiswa['kelompok'] ?></td>
                      				<td><?php echo $kelas['nama_kelas'] ?></td>
                      				
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'pembelajaran' ?>&dataID=<?php echo $rsiswa['id_mapel_kelas'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i> Detail</a>
                      				</td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->


    	<?php }elseif($_GET['filter']=="pembelajaran"){ 

    	$mapelkelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
    	JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
        JOIN kelompok_mapel ON mapel.id_kelompok = kelompok_mapel.id_kelompok
        JOIN kelas ON mapel_kelas.id_kelas = kelas.id_kelas
    	WHERE id_mapel_kelas='$_GET[dataID]'"));

    	$jumlahtp = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]'"));

    	$jumlahtpmid = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND mid='1'"));

    	?>
    	<section class="content-header">
          <h1>
            Detail Pembelajaran <?php echo $mapelkelas['s_mapel'] ?> - <?php echo $mapelkelas['nama_kelas'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-graduation-cap"></i> Daftar Kesiswaan Sekolah</a></li>
            <li class="active">Form Tambah Siswa Sekolah</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
        </section>

        <!-- Main content -->
        <section class="content">
        	<div class="row">
        		<div class="col-md-2">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Control Panel</h3>
                      <div class="box-tools pull-right">
                      </div>
                    </div>
                    <div class="box-body  ">
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'tujuan' ?>" class="btn btn-primary btn-sm btn-block">T. Pelajaran</a>
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'formatif' ?>" class="btn btn-warning btn-sm btn-block">Formatif</a>
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'sumatifmid' ?>" class="btn btn-success btn-sm btn-block">Sumatif MID</a>
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'sumatifas' ?>" class="btn btn-danger btn-sm btn-block">Sumatif AS</a>
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'lager-nilai-mapel' ?>" class="btn btn-primary btn-sm btn-block">Lager Nilai</a>
                    	<hr>
                    	<?php  
                    	$proyek = mysqli_query($mysqli,"SELECT * FROM proyek_kelas 
                    	JOIN proyek_mapel ON proyek_kelas.id_proyek_kelas = proyek_mapel.id_proyek_kelas
                    	WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ");
                    	while ($rproyek = mysqli_fetch_array($proyek)) {
                    	?>
                    	<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'proyek-kelas' ?>&proyekID=<?php echo $rproyek['id_proyek_kelas'] ?>" class="btn btn-success btn-sm btn-block"><?php echo $rproyek['judul'] ?></a>
                    	<?php } ?>


                    </div>
                </div>
              </div>
              	<?php if(empty($_GET['action']) or $_GET['action']=="tujuan"){ ?>
                <div class="col-md-10">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Tujuan Pembelajaran</h3>
                      <div class="box-tools pull-right">
                      </div>
                    </div>
                    <div class="box-body  ">
                    	<p>
                    		<a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal">Tambah TP</a>
                    		<a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModalUpload">Upload TP</a>
                    	</p>

                    	<div class="modal fade" id="myModalUpload" role="dialog">
			              <div class="modal-dialog">
			                <!-- Modal content-->
			                <div class="modal-content">
			                  <div class="modal-header" style="background-color: green; color: white;">
			                    <button type="button" class="close" data-dismiss="modal">&times;</button>
			                    <h4 class="modal-title">Form Upload Tujuan Pembelajaran</h4>
			                  </div>
			                  <div class="modal-body">
			                    <form method="POST" enctype="multipart/form-data">
			                       
			                        <div class="form-group">
			                          <label>Pilih File Tujuan Pembelajaran</label>
			                          <input type="file" name="file" class="form-control input-sm" required="">      
			                        </div>

			                        <div class="form-group">
			                          <label>
			                          	<a href="../asset/format/tujuan_pembelajaran.xls" target="_blank">Download Format Excel Tujuan Pembelajaran</a>
			                          </label>
			                                
			                        </div>
			                        <div class="modal-footer">  
			                          <button type="submit" name="uploadtujuan" class="btn btn-success">Tambah Data</button>
			                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			                        </div>     
			                      </form>
			                  </div>
			                </div>
			              </div>
			            </div>


			            <?php  
                            if (isset($_POST['uploadtujuan'])) {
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
                              

                                  $urutan = htmlspecialchars(addslashes($data->val($i,2)));
                                  $tujuan = htmlspecialchars(addslashes($data->val($i,3)));
                                  $kktp = htmlspecialchars(addslashes($data->val($i,4)));

                                mysqli_query($mysqli,"INSERT INTO tujuan_pembelajaran SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$mapelkelas[id_kelas]', id_mapel='$mapelkelas[id_mapel]', urutan='$urutan', tujuan='$tujuan', kktp='$kktp'");
                              
                            }
                            // hapus kembali file .xls yang di upload tadi
                            unlink($_FILES['file']['name']);
                            // alihkan halaman ke index.php
                            ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
                            }
                            ?>



                    	<div class="modal fade" id="myModal" role="dialog">
			              <div class="modal-dialog">
			                <!-- Modal content-->
			                <div class="modal-content">
			                  <div class="modal-header" style="background-color: green; color: white;">
			                    <button type="button" class="close" data-dismiss="modal">&times;</button>
			                    <h4 class="modal-title">Form Tambah Tujuan Pembelajaran</h4>
			                  </div>
			                  <div class="modal-body">
			                    <form method="POST" >
			                       
			                        <div class="form-group">
			                          <label>Urutan</label>
			                          <input type="number" name="urutan" class="form-control input-sm" required="">      
			                        </div>

			                        <div class="form-group">
			                          <label>Urutan</label>
			                          <textarea name="tujuan" class="form-control input-sm" rows="5" required=""></textarea>      
			                        </div>

			                        <div class="form-group">
			                          <label>KKTP</label>
			                          <input type="number" name="kktp" class="form-control input-sm" required="">      
			                        </div>
			                        
			                        <div class="modal-footer">  
			                          <button type="submit" name="tambahdata" class="btn btn-success">Tambah Data</button>
			                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			                        </div>     
			                      </form>
			                  </div>
			                </div>
			              </div>
			            </div>

			            <?php  
			            if (isset($_POST['tambahdata'])) {
			            	$urutan = $_POST['urutan'];
			            	$tujuan = $_POST['tujuan'];
			            	$kktp = $_POST['kktp'];

			            	$simpan = mysqli_query($mysqli,"INSERT INTO tujuan_pembelajaran SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$mapelkelas[id_kelas]', id_mapel='$mapelkelas[id_mapel]', urutan='$urutan', tujuan='$tujuan', kktp='$kktp'");
			            	if ($simpan) {
			            		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
			            	}
			            }
			            ?>
                    	<table class="table table-striped table-bordered">
                    		<tr>
                    			<td>No</td>
                    			<td>Tujuan Pembelajaran</td>
                    			<td>KKTP</td>
                    			<td>Aksi</td>
                    		</tr>
                    		<?php  
                    		$nomor=1;
                    		$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                    		while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    		?>
                    		<tr>
                    			<td><?php echo $nomor++ ?></td>
                    			<td><?php echo $rtujuan['tujuan'] ?></td>
                    			<td><?php echo $rtujuan['kktp'] ?></td>
                    			<td>
                    				<a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModalEdit<?php echo $rtujuan['id_tujuan']?>"><i class="fa fa-pencil"></i></a>
                    				<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'hapus-tp' ?>&tpID=<?php echo $rtujuan['id_tujuan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')"><i class="fa fa-trash"></i></a>
                    			</td>

                    			<div class="modal fade" id="myModalEdit<?php echo $rtujuan['id_tujuan']?>" role="dialog">
					              <div class="modal-dialog">
					                <!-- Modal content-->
					                <div class="modal-content">
					                  <div class="modal-header" style="background-color: green; color: white;">
					                    <button type="button" class="close" data-dismiss="modal">&times;</button>
					                    <h4 class="modal-title">Form Edit Tujuan Pembelajaran</h4>
					                  </div>
					                  <div class="modal-body">
					                    <form method="POST" >
					                        <input type="hidden" name="id_tujuan" value="<?php echo $rtujuan['id_tujuan'] ?>">
					                        <div class="form-group">
					                          <label>Urutan</label>
					                          <input type="number" name="urutan" class="form-control input-sm" required="" value="<?php echo $rtujuan['urutan'] ?>">      
					                        </div>

					                        <div class="form-group">
					                          <label>Urutan</label>
					                          <textarea name="tujuan" class="form-control input-sm" rows="5" required=""><?php echo $rtujuan['tujuan'] ?></textarea>      
					                        </div>

					                        <div class="form-group">
					                          <label>KKTP</label>
					                          <input type="number" name="kktp" class="form-control input-sm" required="" value="<?php echo $rtujuan['kktp'] ?>">      
					                        </div>
					                        
					                        <div class="modal-footer">  
					                          <button type="submit" name="editdata" class="btn btn-success">Perbaharui Data</button>
					                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					                        </div>     
					                      </form>
					                  </div>
					                </div>
					              </div>
					            </div>

					            <?php  
					            if (isset($_POST['editdata'])) {
					            	$urutan = $_POST['urutan'];
					            	$tujuan = $_POST['tujuan'];
					            	$kktp = $_POST['kktp'];
					            	$id_tujuan = $_POST['id_tujuan'];

					            	$simpan = mysqli_query($mysqli,"UPDATE tujuan_pembelajaran SET urutan='$urutan', tujuan='$tujuan', kktp='$kktp' WHERE id_tujuan='$id_tujuan'");

					            	if ($simpan) {
					            		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
					            	}
					            }
					            ?>



                    		</tr>
                    		<?php } ?>
                    	</table>

                    </div>
                </div>
            	<?php }elseif($_GET['action']=="hapus-tp"){ 

            	$hapustp = mysqli_query($mysqli,"DELETE FROM tujuan_pembelajaran WHERE id_tujuan='$_GET[tpID]'");
            	if ($hapustp) {
            		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo 'tujuan' ?>";</script><?php
            	}

            	?>


            	<?php }elseif($_GET['action']=="formatif"){ ?>

            	<div class="col-md-10">
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Assesmen Formatif</h3>
	                      <div class="box-tools pull-right">
	                      </div>
	                    </div>
                    	<div class="box-body">
                    		<table class="table table-striped table-bordered">
                    			<tr>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">No</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nama Siswa</td>
                    				<td style="text-align: center;" colspan="<?php echo $jumlahtp ?>">Tujuan Pembelajaran</td>
                    			</tr>
                    			<tr>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    				?>
                    				<td style="text-align: center;">
                    					<a href="" class="btn btn-success btn-xs" data-toggle="modal" data-target="#myModalInputNilai<?php echo $rtujuan['id_tujuan']?>">
                    						TP. <?php echo $rtujuan['urutan'] ?>
                    					</a>
                    				</td>

                    				<div class="modal fade" id="myModalInputNilai<?php echo $rtujuan['id_tujuan']?>" role="dialog">
						              <div class="modal-dialog">
						                <!-- Modal content-->
						                <div class="modal-content">
						                  <div class="modal-header" style="background-color: green; color: white;">
						                    <button type="button" class="close" data-dismiss="modal">&times;</button>
						                    <h4 class="modal-title">Form Edit Tujuan Pembelajaran</h4>
						                  </div>
						                  <div class="modal-body">
						                    <form method="POST" >
						                        <input type="hidden" name="id_tujuan" value="<?php echo $rtujuan['id_tujuan'] ?>">
						                        <?php  
						                        if ($mapelkelas['id_kelompok']==1) {
				                    				$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
				                    				JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
				                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");

				                    			}else{
				                    				$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
				                    				JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
				                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");
				                    			}
				                    			while ($rsiswa = mysqli_fetch_array($siswa)) {
				                    				$nilaiformatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$rtujuan[id_tujuan]' AND id_siswa='$rsiswa[id_siswa]' "));
						                        ?>
						                        <div class="form-group">
						                          <label><?php echo $rsiswa['nama_siswa'] ?><input type="hidden" name="siswa[]" value="<?php echo $rsiswa['id_siswa'] ?>"></label>
						                          <input type="number" name="nilai[]" class="form-control input-sm" required="" value="<?php echo $nilaiformatif['nilai'] ?>">      
						                        </div>

						                        <?php } ?>
						                        
						                        <div class="modal-footer">  
						                          <button type="submit" name="tambahnilai" class="btn btn-success">Perbaharui Data</button>
						                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						                        </div>     
						                      </form>
						                  </div>
						                </div>
						              </div>
						            </div>

						            <?php  
						            if (isset($_POST['tambahnilai'])) {
						            	$id_tujuan = $_POST['id_tujuan'];
						            	$siswa = $_POST['siswa'];
						            	$nilai = $_POST['nilai'];

						            	$jumlahsiswa = count($siswa);
						            	for ($i=0; $i <$jumlahsiswa ; $i++) { 
						            		$cekdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$id_tujuan' AND id_siswa='$siswa[$i]'"));
						            		if ($cekdata == 0) {
						            			$simpan = mysqli_query($mysqli,"INSERT INTO nilai_formatif SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$mapelkelas[id_kelas]', id_mapel='$mapelkelas[id_mapel]', id_tujuan='$id_tujuan', id_siswa='$siswa[$i]', nilai='$nilai[$i]'");
						            		}else{
						            			$simpan = mysqli_query($mysqli,"UPDATE nilai_formatif SET nilai='$nilai[$i]' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$id_tujuan' AND id_siswa='$siswa[$i]'");
						            		}
						            		if ($simpan) {
						            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>";</script><?php
						            		}
						            	}
						            }
						            ?>

                    				<?php } ?>
                    			</tr>

                    			<?php  
                    			$nomor=1;
                    			if ($mapelkelas['id_kelompok']==1) {
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                    				JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");

                    			}else{
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
                    				JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");
                    			}
                    			while ($rsiswa = mysqli_fetch_array($siswa)) {
                    			?>
                    			<tr>
                    				<td style="text-align: center;"><?php echo $nomor++ ?></td>
                    				<td><?php echo $rsiswa['nama_siswa'] ?></td>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    					$nilaiformatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$rtujuan[id_tujuan]' AND id_siswa='$rsiswa[id_siswa]' "));
                    				?>
                    				<td style="text-align: center;"><?php echo $nilaiformatif['nilai'] ?></td>
                    				<?php } ?>
                    			</tr>

                    			<?php } ?>

                    		</table>
                    	</div>
                    </div>
                </div>


            <?php }elseif($_GET['action']=="sumatifmid"){ ?>

            	<div class="col-md-10">
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Assesmen Sumatif Middle</h3>
	                      <div class="box-tools pull-right">
	                      </div>
	                    </div>
	                    <form method="POST">
                    	<div class="box-body">
                    		<p>
                    			<a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#PilihTPMiddle">Pilih TP Middle</a>
                    			<button type="submit" name="simpannilaimid" class="btn btn-primary btn-sm">Simpan Nilai</button>
                    		</p>

                    		<table class="table table-striped table-bordered">
                    			<tr>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">No</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nama Siswa</td>
                    				<td style="text-align: center;" colspan="<?php echo $jumlahtpmid ?>">Tujuan Pembelajaran</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nilai Sumatif MID</td>
                    			</tr>
                    			<tr>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND mid='1' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    				?>
                    				<td style="text-align: center;">TP. <?php echo $rtujuan['urutan'] ?></td>
                    				<?php } ?>
                    			</tr>

                    			<?php  
                    			$nomor=1;
                    			if ($mapelkelas['id_kelompok']==1) {
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                    				JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");

                    			}else{
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
                    				JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");
                    			}
                    			while ($rsiswa = mysqli_fetch_array($siswa)) {

                    				$nilaimid = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_mid WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]' "));

                    			?>
                    			<tr>
                    				<td style="text-align: center;"><?php echo $nomor++ ?></td>
                    				<td><?php echo $rsiswa['nama_siswa'] ?> <input type="hidden" name="siswa[]" value="<?php echo $rsiswa['id_siswa'] ?>"></td>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND mid='1' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    					$nilaiformatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$rtujuan[id_tujuan]' AND id_siswa='$rsiswa[id_siswa]' AND middle='1' "));
                    				?>
                    				<td style="text-align: center;"><?php echo $nilaiformatif['nilai'] ?></td>
                    				<?php } ?>
                    				<td><input type="number" name="nilais[]" class="form-control input-sm" value="<?php echo $nilaimid['nilai'] ?>"></td>
                    			</tr>

                    			<?php } ?>
                    		</table>
                    	</div>
                    	</form>
                    </div>
                </div>
                			<?php if(isset($_POST['simpannilaimid'])){
			                  $siswa = $_POST['siswa'];
			                  $nilais = $_POST['nilais'];

			                  $jumlahdata = count($siswa);

			                  for ($m=0; $m <$jumlahdata ; $m++) { 
			                      $cekdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_mid WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$siswa[$m]'"));
			                      if ($cekdata == 0) {
			                          $simpan = mysqli_query($mysqli,"INSERT INTO nilai_mid SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$mapelkelas[id_kelas]', id_mapel='$mapelkelas[id_mapel]', id_siswa='$siswa[$m]', nilai='$nilais[$m]'");
			                      }else{
			                          $simpan = mysqli_query($mysqli,"UPDATE nilai_mid SET nilai='$nilais[$m]' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$siswa[$m]' ");
			                      }
			                      mysqli_query($mysqli,"DELETE FROM nilai_mid WHERE nilai='0'");
			                      if ($simpan) {
			                         ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo "sumatifmid" ?>";</script><?php
			                      }
			                  }

			                } 
			                ?>

                			<div class="modal fade" id="PilihTPMiddle" role="dialog">
                              <div class="modal-dialog">
                                  <div class="modal-content">
                                  <div class="modal-header" style="background-color: green; color: white;">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Pilih TP Middle</h4>
                                  </div>
                                  <div class="modal-body">
                                    <form method="POST" >
                                        <table class="table table-striped table-bordered">
                                          <tr>
                                            <td>No</td>
                                            <td>Select</td>
                                            <td>Tujuan</td>
                                          </tr>
                                          <?php  
                                          $nomor=1;
                                          $tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE  tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                                          while ($rtujuan = mysqli_fetch_array($tujuan)) {

                                            if($rtujuan['mid']==1){
                                              $ceked = "checked";
                                            }else{
                                              $ceked = "";
                                            }

                                          ?>
                                          <tr>
                                            <td><?php echo $nomor++ ?></td>
                                            <td><input type="checkbox" name="tujuan[]" value="<?php echo $rtujuan['id_tujuan'] ?>" <?php echo $ceked ?>></td>
                                            <td><?php echo $rtujuan['tujuan'] ?></td>
                                          </tr>
                                          <?php } ?>
                                        </table>
                                        

                                        <div class="modal-footer">  
                                          <button type="submit" name="pilihtujuan" class="btn btn-success">Tambah Data</button>
                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>     
                                      </form>
                                  </div>
                                </div>
                              </div>
                            </div>


                            <?php  
                            if (isset($_POST['pilihtujuan'])) {
                              $tujuan = $_POST['tujuan'];
                              $jumlahtujuan = count($tujuan);

                              mysqli_query($mysqli,"UPDATE tujuan_pembelajaran SET  mid='0' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]'");

                              mysqli_query($mysqli,"UPDATE nilai_formatif SET  middle='0' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]'");

                              for ($i=0; $i <$jumlahtujuan ; $i++) { 
                                $update = mysqli_query($mysqli,"UPDATE tujuan_pembelajaran SET mid='1' WHERE id_tujuan='$tujuan[$i]'");
                                $update2 = mysqli_query($mysqli,"UPDATE nilai_formatif SET middle='1' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$tujuan[$i]'");

                                if ($update || $update2) {
                                  ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo "sumatifmid" ?>";</script><?php
                                }
                              }
                            }
                            ?>


                <?php }elseif($_GET['action']=="sumatifas"){ ?>

            	<div class="col-md-10">
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Assesmen Sumatif As</h3>
	                      <div class="box-tools pull-right">
	                      </div>
	                    </div>
	                    <form method="POST">
                    	<div class="box-body">
                    		<p>
                    			<button type="submit" name="simpannilaias" class="btn btn-primary btn-sm">Simpan Nilai</button>
                    		</p>
                    		<table class="table table-striped table-bordered">
                    			<tr>
                    				<td>No</td>
                    				<td>Nama Siswa</td>
                    				<td>Nilai Sumatif Akhir Semester</td>
                    			</tr>
                    			<?php  
                    			$nomor=1;
                    			if ($mapelkelas['id_kelompok']==1) {
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                    				JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");

                    			}else{
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
                    				JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");
                    			}
                    			while ($rsiswa = mysqli_fetch_array($siswa)) {

                    				$nilaias = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_as WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]' "));

                    			?>
                    			<tr>
                    				<td style="text-align: center;"><?php echo $nomor++ ?></td>
                    				<td><?php echo $rsiswa['nama_siswa'] ?> <input type="hidden" name="siswa[]" value="<?php echo $rsiswa['id_siswa'] ?>"></td>
                    				<td><input type="number" class="form-control input-sm" name="nilaias[]" value="<?php echo $nilaias['nilai'] ?>"></td>
                    			</tr>
                    		<?php } ?>
                    		</table>
                    	</div>
                    	</form>
                	</div>
            	</div>

            	<?php if(isset($_POST['simpannilaias'])){
                  $siswa = $_POST['siswa'];
                  $nilais = $_POST['nilaias'];

                  $jumlahdata = count($siswa);

                  for ($a=0; $a <$jumlahdata ; $a++) { 
                      $cekdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_as WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$siswa[$a]'"));
                      if ($cekdata == 0) {
                          $simpan = mysqli_query($mysqli,"INSERT INTO nilai_as SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$mapelkelas[id_kelas]', id_mapel='$mapelkelas[id_mapel]', id_siswa='$siswa[$a]', nilai='$nilais[$a]'");
                      }else{
                          $simpan = mysqli_query($mysqli,"UPDATE nilai_as SET nilai='$nilais[$a]' WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$siswa[$a]' ");
                      }
                      mysqli_query($mysqli,"DELETE FROM nilai_as WHERE nilai='0'");
                      if ($simpan) {
                         ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo "sumatifas" ?>";</script><?php
                      }
                  }

                } 
                ?>





                <?php }elseif($_GET['action']=="lager-nilai-mapel"){ ?>

            	<div class="col-md-10">
                  	<div class="box box-danger">
	                    <div class="box-header with-border">
	                      <h3 class="box-title">Lager Nilai Mata Pelajaran</h3>
	                      <div class="box-tools pull-right">
	                      </div>
	                    </div>
                    	<div class="box-body">
                    		<table class="table table-striped table-bordered">
                    			<tr>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">No</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nama Siswa</td>
                    				<td style="text-align: center;" colspan="<?php echo $jumlahtp ?>">Tujuan Pembelajaran</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nilai Formatif</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nilai As</td>
                    				<td style="text-align: center; vertical-align: middle;" rowspan="2">Nilai Akhir</td>
                    			</tr>
                    			<tr>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    				?>
                    				<td style="text-align: center;">TP. <?php echo $rtujuan['urutan'] ?></td>
                    				<?php } ?>
                    			</tr>
                    			<?php  
                    			$nomor=1;
                    			if ($mapelkelas['id_kelompok']==1) {
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                    				JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");

                    			}else{
                    				$siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
                    				JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
                    				WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");
                    			}
                    			while ($rsiswa = mysqli_fetch_array($siswa)) {

                    				$nilaias = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_as WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]' "));

                    			?>
                    			<tr>
                    				<td style="text-align: center;"><?php echo $nomor++ ?></td>
                    				<td><?php echo $rsiswa['nama_siswa'] ?></td>
                    				<?php  
                    				$tujuan = mysqli_query($mysqli,"SELECT * FROM tujuan_pembelajaran WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY urutan ASC");
                    				while ($rtujuan = mysqli_fetch_array($tujuan)) {
                    					$nilaiformatif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_tujuan='$rtujuan[id_tujuan]' AND id_siswa='$rsiswa[id_siswa]' "));
                    				?>
                    				<td style="text-align: center;"><?php echo $nilaiformatif['nilai'] ?></td>
                    				<?php } ?>
                    				<td style="text-align: center;">
                    					<?php  
                    					$nilaifor = mysqli_fetch_array(mysqli_query($mysqli,"SELECT SUM(nilai) AS jumlah_nilai FROM nilai_formatif WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' AND id_siswa='$rsiswa[id_siswa]' "));
                    					echo $nilaiformatif = round(($nilaifor['jumlah_nilai']/$jumlahtp));
                    					?>
                    				</td>
                    				<td style="text-align: center;"><?php echo $nilaias['nilai'] ?></td>
                    				<td style="text-align: center;">
                    					<?php  
                    					$jumlahnilai = $nilaias['nilai'];
                    					echo $nilaiakhir = round(($jumlahnilai));
                    					?>
                    				</td>
                    			</tr>
                    			<?php } ?>
                    		</table>
                    	</div>
                	</div>
            	</div>

            	<?php }elseif($_GET['action']=="proyek-kelas"){ 
            	$proyek = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM proyek_kelas WHERE id_proyek_kelas='$_GET[proyekID]'"));
            	?>

            		 <div class="col-md-10">
			              <div class="box box-danger">
			                <div class="box-header with-border">
			                  <h3 class="box-title">Proyek Kelas - <?php echo $proyek['judul'] ?></h3>
			                  <div class="box-tools pull-right">
			                  </div>
			                </div><!-- /.box-header -->
			                <div class="box-body  table-responsive">
			                  <p>
			                    <a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>&proyekID=<?php echo $_GET['proyekID'] ?>&type=<?php echo "p5" ?>" class="btn btn-primary btn-sm">Proyek P5</a>
			                  </p>

			                  <?php if(empty($_GET['type']) or $_GET['type']=="p5"){ ?>
			                  	<table class="table table-striped table-bordered" style="font-size: 12px;">
				                    <tr>
				                      <td rowspan="2" style="text-align: center; vertical-align: middle;">No</td>
				                      <td rowspan="2" style="text-align: center; vertical-align: middle;">Nama Siswa</td>
				                      <?php  
				                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' ORDER BY id_dimensi ASC");
				                      while ($rdim = mysqli_fetch_array($dim)) {
				                        $jumlahsub = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' AND id_dimensi='$rdim[id_dimensi]'"));
				                        $datadimensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM dimensi WHERE id_dimensi='$rdim[id_dimensi]'"));
				                      ?>
				                      <td colspan="<?php echo $jumlahsub ?>" style="width: 15%; text-align: center; vertical-align: middle;"><?php echo $datadimensi['dimensi'] ?></td>
				                      <?php } ?>
				                    </tr>

				                    <tr>
				                      <?php  
				                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' ORDER BY id_dimensi ASC");
				                      while ($rdim = mysqli_fetch_array($dim)) {
				                        
				                        $subel = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen 
				                        WHERE id_proyek_kelas='$_GET[proyekID]' AND id_dimensi='$rdim[id_dimensi]'");
				                        while ($rsubel = mysqli_fetch_array($subel)) {

				                          $datasub = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$rsubel[id_sub_elemen]'"));
				                      ?>
				                      <td style="text-align: center;"><a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#inputnilaiproyek<?php echo $rdim['id_dimensi']?><?php echo $rsubel['id_elemen']?><?php echo $rsubel['id_sub_elemen']?>"><?php echo $rsubel['id_elemen'].".". $rsubel['id_sub_elemen'] ?></a></td>

				                            <div class="modal fade" id="inputnilaiproyek<?php echo $rdim['id_dimensi']?><?php echo $rsubel['id_elemen']?><?php echo $rsubel['id_sub_elemen']?>" role="dialog">
				                              <div class="modal-dialog">
				                                  <div class="modal-content">
				                                  <div class="modal-header" style="background-color: green; color: white;">
				                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
				                                    <h4 class="modal-title">Form Input Nilai P5</h4>
				                                  </div>
				                                  <div class="modal-body">

				                                      <p style="text-align: center;"><b><?php echo $datasub['sub_elemen'] ?></b></p>
				                                      <hr>
				                                      <form method="POST" >
				                                        
				                                        <input type="hidden" name="id_dimensi" value="<?php echo $rdim['id_dimensi'] ?>">
				                                        <input type="hidden" name="id_elemen" value="<?php echo $rsubel['id_elemen'] ?>">
				                                        <input type="hidden" name="id_sub_elemen" value="<?php echo $rsubel['id_sub_elemen'] ?>">

				                                        <?php  
				                                        $nomor=1;
				                                        if ($mapelkelas['id_kelompok']==1) {
				                                        $siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
				                                        JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
				                                        WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");
				                                        }elseif($mapelkelas['id_kelompok']==2){
				                                        $siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
				                                        JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
				                                        WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");  
				                                        }
				                                        while ($rsiswa = mysqli_fetch_array($siswa)) {

				                                          $nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' AND id_sub_elemen='$rsubel[id_sub_elemen]' AND id_siswa='$rsiswa[id_siswa]'"));

				                                        ?>
				                                        <div class="form-group">
				                                          <label><?php echo $rsiswa['nama_siswa'] ?> <input type="hidden" name="siswa[]" value="<?php echo $rsiswa['id_siswa'] ?>"></label>
				                                          <select name="nilai[]" class="form-control input-sm">
				                                              <option value="4" <?php if($nilai['nilai']==4){ echo "selected";} ?>>SB</option>
				                                              <option value="3" <?php if($nilai['nilai']==3){ echo "selected";} ?>>BSH</option>
				                                              <option value="2" <?php if($nilai['nilai']==2){ echo "selected";} ?>>MB</option>
				                                              <option value="1" <?php if($nilai['nilai']==1){ echo "selected";} ?>>BB</option>
				                                          </select>
				                                        </div>


				                                        <?php } ?>

				                                        <div class="modal-footer">  
				                                          <button type="submit" name="simpannilaip5" class="btn btn-success">Tambah Data</button>
				                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				                                        </div>     
				                                      </form>
				                                  </div>
				                                </div>
				                              </div>
				                            </div>

				                            <?php  
				                            if (isset($_POST['simpannilaip5'])) {
				                              $id_dimensi = $_POST['id_dimensi'];
				                              $id_elemen = $_POST['id_elemen'];
				                              $id_sub_elemen = $_POST['id_sub_elemen'];
				                              $siswa = $_POST['siswa'];
				                              $nilai = $_POST['nilai'];

				                              $jumlahsiswa = count($siswa);
				                              for ($i=0; $i <$jumlahsiswa ; $i++) { 
				                                  $ceknilai = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' AND id_sub_elemen='$id_sub_elemen' AND id_siswa='$siswa[$i]'"));
				                                  if ($ceknilai == 0) {
				                                      $simpan = mysqli_query($mysqli,"INSERT INTO nilai_assesmen_subelemen SET id_proyek_kelas='$_GET[proyekID]', id_dimensi='$id_dimensi', id_elemen='$id_elemen', id_sub_elemen='$id_sub_elemen', id_siswa='$siswa[$i]', nilai='$nilai[$i]'");
				                                  }else{
				                                      $simpan = mysqli_query($mysqli,"UPDATE nilai_assesmen_subelemen SET nilai='$nilai[$i]' WHERE id_proyek_kelas='$_GET[proyekID]' AND id_sub_elemen='$id_sub_elemen' AND id_siswa='$siswa[$i]'");
				                                  }

				                                  if ($simpan) {
				                                      ?><script type="text/javascript">window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&action=<?php echo $_GET['action'] ?>&proyekID=<?php echo $_GET['proyekID'] ?>&type=<?php echo 'p5' ?>";</script><?php
				                                  }
				                              }

				                            }
				                            ?>




				                      <?php } } ?>
				                    </tr>
				                    <?php  
				                    $nomor=1;
				                    if ($mapelkelas['id_kelompok']==1) {
				                    $siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
				                    JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
				                    WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' ORDER BY nama_siswa ASC");
				                    }elseif($mapelkelas['id_kelompok']==2){
				                    $siswa = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
				                    JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
				                    WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$mapelkelas[id_kelas]' AND id_mapel='$mapelkelas[id_mapel]' ORDER BY nama_siswa ASC");  
				                    }
				                    
				                    while ($rsiswa = mysqli_fetch_array($siswa)) {
				                    ?>

				                    <tr>
				                      <td><?php echo $nomor++ ?></td>
				                      <td><?php echo $rsiswa['nama_siswa'] ?></td>
				                      <?php  
				                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' ORDER BY id_dimensi ASC");
				                      while ($rdim = mysqli_fetch_array($dim)) {
				                        
				                        $subel = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen 
				                        WHERE id_proyek_kelas='$_GET[proyekID]' AND id_dimensi='$rdim[id_dimensi]'");
				                        while ($rsubel = mysqli_fetch_array($subel)) {

				                           $nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$_GET[proyekID]' AND id_sub_elemen='$rsubel[id_sub_elemen]' AND id_siswa='$rsiswa[id_siswa]'"));


				                          if($nilai['nilai']==""){
				                          	  $style = "style='text-align:center; '";
				                              $tampil = "";
				                          }elseif($nilai['nilai'] == 1){
				                              $style = "style='text-align:center; background-color:red; color:white;'";
				                              $tampil = "BB";
				                          }elseif($nilai['nilai']==2){
				                              $style = "style='text-align:center; background-color:orange; color:black;'";
				                              $tampil = "MB";
				                          }elseif($nilai['nilai']==3){
				                              $style = "style='text-align:center; background-color:blue; color:white;'";
				                              $tampil = "BSH";
				                          }elseif($nilai['nilai']==4){
				                              $style = "style='text-align:center; background-color:green; color:white;'";
				                              $tampil = "SB";
				                          }

				                      ?>
				                      <td <?php echo $style ?>><?php echo $tampil ?></td>
				                      <?php }  ?>
				                    <?php } ?>
				                    </tr>

				                    <?php } ?>
				                </table>

			                  <?php } ?>



			              </div>
			          </div>
			      </div>

            	<?php } ?>





              </div><!-- /.row -->

        </section><!-- /.content -->




    	<?php } ?>
        	


<?php } ?>