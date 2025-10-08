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
            Penilaian <?php echo $mapelkelas['s_mapel'] ?>-<?php echo $mapelkelas['nama_kelas'] ?>
            <small><i>Sipora - Kurma V.02</i></small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Daftar Kelas Ampuh</li>
          </ol>
        </section>

        <section class="content-header">
        	<a href="?pages=<?php echo $_GET['pages'] ?>" class="btn btn-primary btn-sm">Kembali</a>
        </section>

        <div class="row">
        	<div class="col-md-4">
        		<section class="content">
		          <div class="box box-danger">
		              <div class="box-header with-border">
		                  <h3 class="box-title">PPRA</h3>
		                  <div class="box-tools pull-right">
		                  </div>
		              </div><!-- /.box-header -->
		              <div class="box-body  table-responsive" >
		                  <?php  
		                  $nilai = mysqli_query($mysqli,"SELECT * FROM nilai_ppra ORDER BY id_nilai_ppra ASC");
		                  while ($rnilaippra = mysqli_fetch_array($nilai)) {
		                  ?>
		                  <a href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $rnilaippra['id_nilai_ppra'] ?>" style="font-size: 12px; text-align: left;" class="btn btn-primary btn-block"><?php echo $rnilaippra['ppra'] ?></a>
		                  <?php } ?>
		              </div>
		          </div>
		        </section>
          </div>

          <?php  
          $nilaippra = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_ppra ORDER BY id_nilai_ppra ASC LIMIT 1"));
          $pprakecil = $nilaippra['id_nilai_ppra'];

          if (empty($_GET['dataID'])) {
              $id_nilai_aktif = $pprakecil;
          }else{
              $id_nilai_aktif = $_GET['dataID'];
          }

          $nilaippraaktif = mysqli_fetch_array(mysqli_query($mysqli,"SELECT * FROM nilai_ppra WHERE id_nilai_ppra='$id_nilai_aktif'"));
          ?>

          <div class="col-md-8">
            <section class="content">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title">Sub Nilai <?php echo $nilaippraaktif['ppra'] ?></h3>
                  <div class="box-tools pull-right">
                    
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body  table-responsive">
                  <p>
                    <a href="" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#tambahTP">Tambah Sub Nilai</a>
                  </p>

                            <div class="modal fade" id="tambahTP" role="dialog">
                              <div class="modal-dialog">
                                  <div class="modal-content">
                                  <div class="modal-header" style="background-color: green; color: white;">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Form Input Sub Nilai PPRA</h4>
                                  </div>
                                  <div class="modal-body">
                                    <form method="POST" >
                                        <input type="hidden" name="id_mapel_kelas" value="<?php echo $rmapel['id_mapel_kelas'] ?>">
                                        <div class="form-group">
                                          <label>Sub Nilai PPRA</label> <br>
                                          <textarea name="sub_nilai" class="form-control input-sm" required="" rows="5"></textarea>
                                        </div>
                                        
                                        <div class="modal-footer">  
                                          <button type="submit" name="tambahsubnilai" class="btn btn-success">Tambah Data</button>
                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>     
                                      </form>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <?php  
                            if (isset($_POST['tambahsubnilai'])) {
                              $sub_nilai = $_POST['sub_nilai'];

                              $simpan = mysqli_query($mysqli,"INSERT INTO sub_nilai_ppra SET id_nilai_ppra='$id_nilai_aktif', sub_nilai='$sub_nilai'");
                              if ($simpan) {
                                ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $_GET['dataID'] ?>";</script><?php
                              }


                            }
                            ?>






                  <table class="table table-striped table-bordered">
                    <tr>
                      <td>No</td>
                      <td>Sub Nilai PPRA</td>
                      <td>Aksi</td>
                    </tr>
                    <?php  
                    $nomor=1;
                    $subnilai = mysqli_query($mysqli,"SELECT * FROM sub_nilai_ppra WHERE id_nilai_ppra='$id_nilai_aktif' ORDER BY id_sub_nilai_ppra ASC");
                    while ($rsubnilai = mysqli_fetch_array($subnilai)) {
                    ?>
                    <tr>
                      <td><?php echo $nomor++ ?></td>
                      <td><?php echo $rsubnilai['sub_nilai'] ?></td>
                      <td>
                        <a href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $_GET['dataID'] ?>&filter=<?php echo 'hapus-sub-nilai' ?>&subID=<?php echo $rsubnilai['id_sub_nilai_ppra'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?');"><i class="fa fa-trash"></i></a>
                      </td>
                    </tr>
                    <?php } ?>
                  </table>
                </div>
              </div>
            </section>
          </div>



        </div>

       <?php }elseif($_GET['filter']=="hapus-sub-nilai"){ 

        $hapussub = mysqli_query($mysqli,"DELETE FROM sub_nilai_ppra WHERE id_sub_nilai_ppra='$_GET[subID]'");

        if ($hapussub) {
          ?><script type="text/javascript">alert('Berhasil'); window.location.href="?pages=<?php echo $_GET['pages'] ?>&dataID=<?php echo $_GET['dataID'] ?>";</script><?php
        }

       ?>




    	<?php } ?>
        	


<?php } ?>