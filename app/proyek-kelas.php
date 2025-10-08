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
            Proyek Kelas <?php echo $datakelas['nama_kelas'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Proyek Kelas</li>
          </ol>
        </section>

        <section class="content-header">
          <a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal">Tambah Proyek</a>
        </section>

        <div class="modal fade" id="myModal" role="dialog">
        	<div class="modal-dialog">
        		<div class="modal-content">
        			<div class="modal-header" style="background-color: green; color: white;">
        				<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Form Tambah Proyek Kelas</h4>
					</div>
					<form method="POST" >
					<div class="modal-body">

						<input type="hidden" name="kode" value="<?php echo $kode ?>">

						<div class="form-group">
							<label>Pilih Tema</label>
							<select name="id_tema" class="form-control input-sm" required="">
								<option value="" required="">Pilih Tema</option>
								<?php  
								$tema = mysqli_query($mysqli,"SELECT * FROM proyek_tema ORDER BY id_tema ASC");
								while ($rtema = mysqli_fetch_array($tema)) {
								?>
								<option value="<?php echo $rtema['id_tema'] ?>"><?php echo $rtema['tema'] ?></option>
								<?php } ?>
							</select>
						</div>

						<div class="form-group">
							<label>Judul Proyek</label>
							<input type="text" name="judul" class="form-control input-sm" required="">
						</div>

						<div class="form-group">
							<label>Deskripsi Proyek</label>
							<textarea name="deskripsi" class="form-control input-sm" required="" rows="5"></textarea>
						</div>

						<div class="form-group">
							<table class="table table-striped table-bordered">
								<tr>
									<td>No</td>
									<td>Select</td>
									<td>Mata Pelajaran</td>
								</tr>
								<?php  
								$nomor=1;
								$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
								JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
								WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut ASC");
								while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {
								?>
								<tr>
									<td><?php echo $nomor++ ?></td>
									<td><input type="checkbox" name="mapel[]" value="<?php echo $rmapelkelas['id_mapel'] ?>"></td>
									<td><?php echo $rmapelkelas['nama_mapel'] ?></td>
								</tr>
								<?php } ?>
							</table>
						</div>

					<div class="modal-footer">  
						<button type="submit" name="simpanproyek" class="btn btn-success">Tambah Data</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div> 
					</div>    
					</form>
					
					<?php  
					if (isset($_POST['simpanproyek'])) {
						$kode = $_POST['kode'];
						$id_tema = $_POST['id_tema'];
						$judul = $_POST['judul'];
						$deskripsi = $_POST['deskripsi'];
						$mapel = $_POST['mapel'];

						$simpan1 = mysqli_query($mysqli,"INSERT INTO proyek_kelas SET id_sekolah='$sekolah[id_sekolah]', kode='$kode', tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$datakelas[id_kelas]', id_tema='$id_tema', judul='$judul', deskripsi='$deskripsi'");
						$ambildata = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM proyek_kelas WHERE kode='$kode'"));
						$id_proyek_kelas = $ambildata['id_proyek_kelas'];

						mysqli_query($mysqli,"DELETE FROM proyek_mapel WHERE id_proyek_kelas='$id_proyek_kelas'");

						$jumlahmapel = count($mapel);
						for ($i=0; $i <$jumlahmapel ; $i++) { 
							$simpan = mysqli_query($mysqli,"INSERT INTO proyek_mapel SET id_proyek_kelas='$id_proyek_kelas', id_mapel='$mapel[$i]'");
						}

						if ($simpan1 || $simpan) {
							?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
						}

					}
					?>

				</div>
			</div>
		</div>




        <!-- Main content -->
        <section class="content">
        	<div class="row">
        		<div class="col-md-12">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Proyek Kelas</h3>
                      <div class="box-tools pull-right">
                      </div>
                    </div>
                    <div class="box-body  table-responsive">
                      	<table class="table table-striped table-bordered">
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Tema - Judul - Deskripsi - Mata Pelajaran Integrasi</th>
                      				<th>Elemen</th>
                      				<th>Aksi</th>
                      				
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM proyek_kelas 
                      			JOIN proyek_tema ON proyek_kelas.id_tema = proyek_tema.id_tema
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY id_proyek_kelas ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      				$jumlahsub = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$rkelas[id_proyek_kelas]'"));
                      				$jumlahsubnilaippra = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_ppra WHERE id_proyek_kelas='$rkelas[id_proyek_kelas]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td>
                      					<b><?php echo $rkelas['tema'] ?></b> <br> <b><i style="font-size: 16px;"><?php echo $rkelas['judul'] ?></i></b> <br> <i style="font-size: 12px;"><?php echo $rkelas['deskripsi'] ?></i> <br><br>

                      					<ul>
                      						
                      						<?php  
                      						$mapelproyek = mysqli_query($mysqli,"SELECT * FROM proyek_mapel 
                      						JOIN mapel ON proyek_mapel.id_mapel = mapel.id_mapel
                      						WHERE id_proyek_kelas='$rkelas[id_proyek_kelas]' ORDER BY urut ASC");
                      						while ($rmapel = mysqli_fetch_array($mapelproyek)) {
                      						?>
                      						<li><?php echo $rmapel['nama_mapel'] ?></li>
                      						<?php } ?>
                      						
                      					</ul>



                      				</td>
                      				
                      				<td>
                      					<a href="" data-toggle="modal" data-target="#subelemen<?php echo $rkelas['id_proyek_kelas']?>">
                      						<?php if($jumlahsub==0) { echo "Pilih Sub Elemen Sasaran"; ?>
                      						<?php }else{ ?>
                      							<ul>
                      								<?php  
                      								$subelemen = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$rkelas[id_proyek_kelas]' ORDER BY id_sub_elemen ASC");
                      								while ($rsubelemen = mysqli_fetch_array($subelemen)) {
                      									$datasub = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$rsubelemen[id_sub_elemen]'"));
                      								?>
                      								<li><?php echo $datasub['sub_elemen'] ?></li>
                      								<?php } ?>
                      							</ul>
                      						<?php } ?>
                      					</a>

                      					<div class="modal fade" id="subelemen<?php echo $rkelas['id_proyek_kelas']?>" role="dialog">
								        	<div class="modal-dialog">
								        		<div class="modal-content">
								        			<div class="modal-header" style="background-color: green; color: white;">
								        				<button type="button" class="close" data-dismiss="modal">&times;</button>
															<h4 class="modal-title">Form Pilih Sub Elemen Sasaran</h4>
													</div>
													<form method="POST" >
													<div class="modal-body">
														<input type="hidden" name="id_proyek_kelas" value="<?php echo $rkelas['id_proyek_kelas'] ?>">

														<table class="table table-striped table-bordered">
															<tr>
																<td>No</td>
																<td>Select</td>
																<td>Dimensi</td>
																<td>Sub Elemen</td>
															</tr>
															<?php  
															$nomor=1;
															$datasubelemen = mysqli_query($mysqli,"SELECT * FROM sub_elemen 
															JOIN dimensi ON sub_elemen.id_dimensi = dimensi.id_dimensi
															ORDER BY id_sub_elemen ASC");
															while ($rdatasub = mysqli_fetch_array($datasubelemen)) {
																$jumlahpilihan = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$rkelas[id_proyek_kelas]' AND id_sub_elemen='$rdatasub[id_sub_elemen]'"));
																if ($jumlahpilihan == 0) {
																	$ceked = "";
																}else{
																	$ceked = "checked";
																}
															?>
															<tr>
																<td><?php echo $nomor++ ?></td>
																<td><input type="checkbox" name="subelemen[]" value="<?php echo $rdatasub['id_sub_elemen'] ?>" <?php echo $ceked ?>></td>
																<td><?php echo $rdatasub['dimensi'] ?></td>
																<td><?php echo $rdatasub['sub_elemen'] ?></td>
															</tr>
															<?php } ?>
														</table>

													<div class="modal-footer">  
														<button type="submit" name="simpansubelemen" class="btn btn-success">Tambah Data</button>
														<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
													</div> 
													</div>    
													</form>
													
													<?php  
													if (isset($_POST['simpansubelemen'])) {
														$id_proyek_kelas = $_POST['id_proyek_kelas'];
														$subelemen = $_POST['subelemen'];

														mysqli_query($mysqli,"DELETE FROM proyek_subelemen WHERE id_proyek_kelas='$id_proyek_kelas'");

														$jumlahmapel = count($subelemen);
														for ($i=0; $i <$jumlahmapel ; $i++) { 

															$ambildata = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$subelemen[$i]'"));
															$id_dimensi = $ambildata['id_dimensi'];
															$id_elemen = $ambildata['id_elemen'];

															$simpan = mysqli_query($mysqli,"INSERT INTO proyek_subelemen SET id_proyek_kelas='$id_proyek_kelas', id_dimensi='$id_dimensi', id_elemen='$id_elemen', id_sub_elemen='$subelemen[$i]'");
														}

														if ($simpan) {
															?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
														}

													}
													?>

												</div>
											</div>
										</div>




                      				</td>
                      				
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'detail-proyek' ?>&dataID=<?php echo $rkelas['id_proyek_kelas'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo 'hapus-proyek' ?>&dataID=<?php echo $rkelas['id_proyek_kelas'] ?>" onclick="return confirm('Yakin?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                      				</td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->


    	<?php }elseif($_GET['filter']=="hapus-proyek"){ 

    	$hapussubelemen = mysqli_query($mysqli,"DELETE FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[dataID]'");
    	$hapussubnilai = mysqli_query($mysqli,"DELETE FROM proyek_ppra WHERE id_proyek_kelas='$_GET[dataID]'");
    	$hapusproyek = mysqli_query($mysqli,"DELETE FROM proyek_kelas WHERE id_proyek_kelas='$_GET[dataID]'");

    	if ($hapussubelemen || $hapussubnilai || $hapusproyek) {
    		?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>";</script><?php
    	}

    	?>


    	<?php }elseif($_GET['filter']=="detail-proyek"){ 

    	$proyek = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM proyek_kelas WHERE id_proyek_kelas='$_GET[dataID]'"));

    	?>

    	<section class="content-header">
          <h1>
            Proyek Kelas <?php echo $proyek['judul'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Proyek Kelas</li>
          </ol>
        </section>

        <section class="content-header">
        	<a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
        </section>


        <section class="content">
        	<div class="row">
        		<div class="col-md-12">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Rangkuman Nilai Proyek Kelas <?php echo $proyek['judul'] ?></h3>
                      <div class="box-tools pull-right">
                      </div>
                    </div>
                    <div class="box-body  table-responsive">
                      	<p>
                      		<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&type=<?php echo 'detail' ?>" class="btn btn-<?php if(empty($_GET['type']) or $_GET['type']=='detail'){ echo 'danger';}else{ echo 'primary';}?> btn-sm">Detail</a>

                      		<a href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&type=<?php echo 'p5' ?>" class="btn btn-<?php if($_GET['type']=='p5'){ echo 'danger';}else{ echo 'primary';}?> btn-sm">Proyek P5</a>

                      	</p>

                      	<?php if(empty($_GET['type']) or $_GET['type']=="detail"){ ?>
                      		<form method="POST">
                      		<table class="table table-striped table-bordered">
                      			<tr>
                      				<td style="width: 30%;">Tema Proyek</td>
                      				<td>
                      					<select name="id_tema" class="form-control input-sm" required="">
											<option value="" required="">Pilih Tema</option>
											<?php  
											$tema = mysqli_query($mysqli,"SELECT * FROM proyek_tema ORDER BY id_tema ASC");
											while ($rtema = mysqli_fetch_array($tema)) {
												if ($proyek['id_tema']==$rtema['id_tema']) {
													$seltema = "selected";
												}else{
													$seltema = "";
												}
											?>
											<option value="<?php echo $rtema['id_tema'] ?>" <?php echo $seltema ?>><?php echo $rtema['tema'] ?></option>
											<?php } ?>
										</select>
                      				</td>
                      			</tr>
                      			<tr>
                      				<td style="width: 30%;">Judul Proyek</td>
                      				<td><input type="text" name="judul" class="form-control input-sm" required="" value="<?php echo $proyek['judul'] ?>"></td>
                      			</tr>
                      			<tr>
                      				<td style="width: 30%;">Deskripsi Proyek</td>
                      				<td><textarea name="deskripsi" class="form-control input-sm" required="" rows="5"><?php echo $proyek['deskripsi'] ?></textarea></td>
                      			</tr>

                      			<tr>
                      				<td style="width: 30%;">Mata Pelajaran Integrasi</td>
                      				<td>
                      					<?php  
										$nomor=1;
										$mapelkelas = mysqli_query($mysqli,"SELECT * FROM mapel_kelas 
										JOIN mapel ON mapel_kelas.id_mapel = mapel.id_mapel
										WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY urut ASC");
										while ($rmapelkelas = mysqli_fetch_array($mapelkelas)) {
											$jumlahmapel = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_mapel WHERE id_proyek_kelas='$_GET[dataID]' AND id_mapel='$rmapelkelas[id_mapel]'"));
											if ($jumlahmapel == 0) {
												$ceke = "";
											}else{
												$ceke = "checked";
											}
                      					?>
                      					<div class="form-group">
                      						<input type="checkbox" name="mapel[]" id="<?php echo $rmapelkelas['id_mapel'] ?>" value="<?php echo $rmapelkelas['id_mapel'] ?>" <?php echo $ceke ?>>
                      						<label for="<?php echo $rmapelkelas['id_mapel'] ?>"><?php echo $rmapelkelas['nama_mapel'] ?></label>
                      					</div>
                      					<?php } ?>
                      				</td>
                      			</tr>

                      			<tr>
                      				<td style="width: 30%; text-align: center;" colspan="2">
                      					<button type="submit" name="simpanproyekbaru" class="btn btn-primary btn-sm">Perbaharui Data</button>
                      				</td>
                      			</tr>
                      		</table>

                      		</form>

                      		<?php  
							if (isset($_POST['simpanproyekbaru'])) {
								$kode = $_POST['kode'];
								$id_tema = $_POST['id_tema'];
								$judul = $_POST['judul'];
								$deskripsi = $_POST['deskripsi'];
								$mapel = $_POST['mapel'];

								$simpan1 = mysqli_query($mysqli,"UPDATE proyek_kelas SET id_tema='$id_tema', judul='$judul', deskripsi='$deskripsi' WHERE id_proyek_kelas='$_GET[dataID]'");
							
								mysqli_query($mysqli,"DELETE FROM proyek_mapel WHERE id_proyek_kelas='$id_proyek_kelas'");

								$jumlahmapel = count($mapel);
								for ($i=0; $i <$jumlahmapel ; $i++) { 
									$simpan = mysqli_query($mysqli,"INSERT INTO proyek_mapel SET id_proyek_kelas='$id_proyek_kelas', id_mapel='$mapel[$i]'");
								}

								if ($simpan1 || $simpan) {
									?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&filter=<?php echo $_GET['filter'] ?>&dataID=<?php echo $_GET['dataID'] ?>&type=<?php echo $_GET['type'] ?>";</script><?php
								}

							}
							?>
                      	

                      	<?php }elseif($_GET['type']=="p5"){ ?>


	                      <table class="table table-striped table-bordered">
	                      		<tr>
	                      			<td rowspan="2" style="text-align: center; vertical-align: middle;">No</td>
	                      			<td rowspan="2" style="text-align: center; vertical-align: middle;">Nama Siswa</td>
	                      			<?php  
				                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[dataID]' ORDER BY id_dimensi ASC");
				                      while ($rdim = mysqli_fetch_array($dim)) {
				                        $jumlahsub = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[dataID]' AND id_dimensi='$rdim[id_dimensi]'"));
				                        $datadimensi = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM dimensi WHERE id_dimensi='$rdim[id_dimensi]'"));
				                      ?>
				                      <td colspan="<?php echo $jumlahsub ?>" style="width: 15%; text-align: center; vertical-align: middle;"><?php echo $datadimensi['dimensi'] ?></td>
				                    <?php } ?>
	                      		</tr>
	                      		<tr>
			                      <?php  
			                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[dataID]' ORDER BY id_dimensi ASC");
			                      while ($rdim = mysqli_fetch_array($dim)) {
			                        
			                        $subel = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen 
			                        WHERE id_proyek_kelas='$_GET[dataID]' AND id_dimensi='$rdim[id_dimensi]'");
			                        while ($rsubel = mysqli_fetch_array($subel)) {

			                        $datasub = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM sub_elemen WHERE id_sub_elemen='$rsubel[id_sub_elemen]'"));

			                      ?>
			                      <td style="text-align: center;"><?php echo $rsubel['id_elemen'].".". $rsubel['id_sub_elemen'] ?></td>
			                  	<?php } } ?>
			                  	</tr>

			                  	<?php  
			                    $nomor=1;
			                    
			                    $siswa = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
			                    JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
			                    WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$datakelas[id_kelas]' ORDER BY nama_siswa ASC");
			                   
			                    
			                    while ($rsiswa = mysqli_fetch_array($siswa)) {
			                    ?>

			                    <tr>
			                      <td><?php echo $nomor++ ?></td>
			                      <td><?php echo $rsiswa['nama_siswa'] ?></td>
			                      <?php  
			                      $dim = mysqli_query($mysqli,"SELECT DISTINCT (id_dimensi) FROM proyek_subelemen WHERE id_proyek_kelas='$_GET[dataID]' ORDER BY id_dimensi ASC");
			                      while ($rdim = mysqli_fetch_array($dim)) {
			                        
			                        $subel = mysqli_query($mysqli,"SELECT * FROM proyek_subelemen 
			                        WHERE id_proyek_kelas='$_GET[dataID]' AND id_dimensi='$rdim[id_dimensi]'");
			                        while ($rsubel = mysqli_fetch_array($subel)) {

			                          $nilai = mysqli_fetch_array(mysqli_query($mysqli,"SELECT AVG(nilai) AS rerata FROM nilai_assesmen_subelemen WHERE id_proyek_kelas='$_GET[dataID]' AND id_sub_elemen='$rsubel[id_sub_elemen]' AND id_siswa='$rsiswa[id_siswa]'"));

			                          $nilaiproyek = $nilai['rerata'];

			                          if (empty($nilaiproyek)) {
			                              $style = "style='text-align:center;'";
			                              $tampil = "";
			                          }elseif($nilaiproyek < 1){
			                              $style = "style='text-align:center; background-color:red; color:white;'";
			                              $tampil = "BB";
			                          }elseif($nilaiproyek >= 1 and $nilaiproyek < 2){
			                              $style = "style='text-align:center; background-color:red; color:white;'";
			                              $tampil = "BB";
			                          }elseif($nilaiproyek >= 2 and $nilaiproyek < 3){
			                              $style = "style='text-align:center; background-color:orange; color:white;'";
			                              $tampil = "MB";
			                          }elseif($nilaiproyek >=3 and $nilaiproyek < 4){
			                              $style = "style='text-align:center; background-color:blue; color:white;'";
			                              $tampil = "BSH";
			                          }elseif($nilaiproyek >=4 ){
			                              $style = "style='text-align:center; background-color:green; color:white;'";
			                              $tampil = "BSH";
			                          }

			                      ?>
			                      <td <?php echo $style ?>><?php echo $tampil ?></td>
			                      <?php } } ?>
			                    </tr>

			                    <?php } ?>

	                      	</table>

                      <?php } ?>


                    </div>
                </div>
              </div><!-- /.row -->

        </section><!-- /.content -->



    	

    	<?php } ?>
        	


<?php } ?>