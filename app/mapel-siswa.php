<?php  
session_start();
if (empty($_SESSION['id_user'])) {
	?><script type="text/javascript">alert('Login Terlebih Dahulu!'); window.location.href="login.php";</script><?php
}else{
include "../asset/excel_reader/excel_reader.php";

?>

<script type="text/javascript">
 function checkAll(ele) {
      var checkboxes = document.getElementsByTagName('input');
      if (ele.checked) {
          for (var i = 0; i < checkboxes.length; i++) {
              if (checkboxes[i].type == 'checkbox' ) {
                  checkboxes[i].checked = true;
              }
          }
      } else {
          for (var i = 0; i < checkboxes.length; i++) {
              if (checkboxes[i].type == 'checkbox') {
                  checkboxes[i].checked = false;
              }
          }
      }
  }
</script>
		
		<?php if(empty($_GET['filter'])){ ?>
		<section class="content-header">
          <h1>
            Mata Pelajaran Pilihan
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Mata Pelajaran Pilihan</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
        	<div class="row">
        		<div class="col-md-4">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Daftar Rombongan Belajar Sekolah</h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <div class="box-body  table-responsive">
                      	<table  class="table table-striped table-bordered" >
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Mata Pelajaran Pilihan</th>
                      				<th>Aksi</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM mapel WHERE id_sekolah='$sekolah[id_sekolah]' AND id_kelompok='2' ORDER BY urut ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      				$jumlahpeminat = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_siswa WHERE id_mapel='$rkelas[id_mapel]'"));
                      			
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><?php echo $rkelas['nama_mapel'] ?></td>
                      				<td>
                      					<a href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $rkelas['id_mapel'] ?>" class="btn btn-warning btn-sm">
                      						<?php echo $jumlahpeminat ?> Siswa
                      					</a>
                      		
                      					
                      				</td>
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
            	  </div>
            	</div>
            	<?php  

            	$mapelmin = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM mapel WHERE id_kelompok='2' ORDER BY urut ASC LIMIT 1"));

            	?>
            	<?php if (empty($_GET['dataID'])) { 

            		$mapelID = $mapelmin['id_mapel'];

            	}else{
            		$mapelID = $_GET['dataID'];
            	}

            	$mapelaktif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM mapel WHERE id_mapel='$mapelID'"));

            	?>

                <div class="col-md-8">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <h3 class="box-title">Peminatan Mata Pelajaran <?php echo $mapelaktif['nama_mapel'] ?></h3>
                      <div class="box-tools pull-right">
                        
                      </div>
                    </div><!-- /.box-header -->
                    <form method="POST">
                    <div class="box-body  table-responsive">
                    	<p>
                    		<a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#tambahsiswa">Tambah</a>
                    		<button type="submit" name="hapussiswa" class="btn btn-danger btn-sm">Hapus</button>
                    	</p>

                      	<table  class="table table-striped table-bordered" >
                      		<thead>
                      			<tr>
                      				<th>No</th>
                      				<th>Select</th>
                      				<th>Nama Siswa</th>
                      				<th>NISN</th>
                      				<th>Kelas</th>
                      			</tr>
                      		</thead>
                      		<tbody>
                      			<?php  
                      			$nomor=1;
                      			$kelas = mysqli_query($mysqli,"SELECT * FROM mapel_siswa 
                      			JOIN siswa ON mapel_siswa.id_siswa = siswa.id_siswa
                      			WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$mapelID' ORDER BY nama_siswa ASC");
                      			while($rkelas = mysqli_fetch_array($kelas)){
                      				$datakelas = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas 
                      				WHERE id_kelas='$rkelas[id_kelas]'"));
                      			?>
                      			<tr>
                      				<td><?php echo $nomor++ ?></td>
                      				<td><input type="checkbox" name="siswa[]" value="<?php echo $rkelas['id_siswa'] ?>"></td>
                      				<td><?php echo $rkelas['nama_siswa'] ?></td>
                      				<td><?php echo $rkelas['nisn'] ?></td>
                      				<td><?php echo $datakelas['nama_kelas'] ?></td>
                      				
                      			</tr>
                      			<?php } ?>
                      		</tbody>
                      	</table>
                    </div>
                    </form>
                </div>
              </div><!-- /.row -->
        </section><!-- /.content -->

        <?php  
        if (isset($_POST['hapussiswa'])) {
        	$siswa = $_POST['siswa'];

        	$jumlahsiswa = count($siswa);

        	for ($h=0; $h <$jumlahsiswa ; $h++) { 
        		
        		$hapus = mysqli_query($mysqli,"DELETE FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_mapel='$mapelID' AND id_siswa='$siswa[$h]'");
        		
        		if ($hapus) {
        			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $_GET['dataID'] ?>";</script><?php
                }

        	}
        }
        ?>








        					<div class="modal fade" id="tambahsiswa" role="dialog">
                              <div class="modal-dialog modal-lg">
                                  <div class="modal-content">
                                  <div class="modal-header" style="background-color: green; color: white;">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Form Pilih Siswa Peminata Maata Pelajaran</h4>
                                  </div>
                                  <div class="modal-body">
                                    	<form method="POST" >
                                        
                                    	<table id="example1" class="table table-striped table-bordered" data-page-length="50">
                                    		<thead>
                                    			<tr>
                                    				<th>No</th>
                                    				<th><input type="checkbox" onchange="checkAll(this)" name="chk[]"></th>
                                    				<th>Nama Siswa</th>
                                    				<th>NISN</th>
                                    				<th>Kelas</th>
                                    			</tr>
                                    		</thead>
                                    		<tbody>
                                    			<?php  
                                    			$nomor=1;
                                    			$siswakelas = mysqli_query($mysqli,"SELECT * FROM siswa_kelas 
                                    			JOIN siswa ON siswa_kelas.id_siswa = siswa.id_siswa
                                    			WHERE id_sekolah='$sekolah[id_sekolah]' AND tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' ORDER BY id_kelas, nama_siswa ASC");
                                    			while ($rsiswakelas = mysqli_fetch_array($siswakelas)) {

                                    				$datakelas= mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM kelas WHERE id_kelas='$rsiswakelas[id_kelas]'"));

                                    				$jumlahdata = mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$rsiswakelas[id_kelas]' AND id_mapel='$_GET[dataID]' AND id_siswa='$rsiswakelas[id_siswa]'"));

                                    			?>
                                    			<?php if($jumlahdata==0){ ?>
                                    			<tr>
                                    				<td><?php echo $nomor++ ?></td>
                                    				<td><input type="checkbox" name="siswa[]" value="<?php echo $rsiswakelas['id_siswa'] ?>"></td>
                                    				<td><?php echo $rsiswakelas['nama_siswa'] ?></td>
                                    				<td><?php echo $rsiswakelas['nisn'] ?></td>
                                    				<td><?php echo $datakelas['nama_kelas'] ?></td>

                                    			</tr>
                                    			<?php } ?>
                                    			<?php } ?>
                                    		</tbody>
                                    	</table>

                                        <div class="modal-footer">  
                                          <button type="submit" name="tambahsiswapilihan" class="btn btn-success">Tambah Data</button>
                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>     
                                      </form>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <?php  
                            if (isset($_POST['tambahsiswapilihan'])) {
                            	$siswa = $_POST['siswa'];
                            	$jumlahdata = count($siswa);



                            	for ($i=0; $i <$jumlahdata ; $i++) { 
                            		
                            		$ambildata = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM siswa_kelas WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_siswa='$siswa[$i]'"));
                            		$id_kelas = $ambildata['id_kelas'];

                            		mysqli_query($mysqli,"DELETE FROM mapel_siswa WHERE tahun='$sekolah[tahun]' AND semester='$sekolah[semester]' AND id_kelas='$id_kelas', id_mapel='$mapelID'");

                            		$simpan = mysqli_query($mysqli,"INSERT INTO mapel_siswa SET tahun='$sekolah[tahun]', semester='$sekolah[semester]', id_kelas='$id_kelas', id_mapel='$mapelID', id_siswa='$siswa[$i]'");

                            		if ($simpan) {
                            			?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $_GET['dataID'] ?>";</script><?php
                            		}


                            	}
                            }
                            ?>

    	


    	

    	<?php } ?>
        	


<?php } ?>