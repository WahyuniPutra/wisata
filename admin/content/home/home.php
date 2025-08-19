<?php 
$sp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT count(id_wisata) cw FROM tb_wisata"))['cw']; 
// $sk = mysqli_query($conn,"SELECT id_kordinator FROM tb_kordinator WHERE is_deleted=0");
// $dk= mysqli_num_rows($sk); 
// $sa = mysqli_query($conn,"SELECT id_anggota FROM tb_anggota WHERE is_deleted=0");
// $da= mysqli_num_rows($sa); 
?>
<!-- =========================================================== -->
        <div class="row">
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box bg-gradient-info">
              <span class="info-box-icon"><i class="fas fa-plane-departure"></i></span>

              <div class="info-box-content">
                <!-- <span class="info-box-text">Kecamatan</span> -->
                <span class="info-box-number"><?=$sp?> <small>Wisata</small></span>

                <!-- <div class="progress">
                  <div class="progress-bar" style="width: 70%"></div>
                </div> -->
                <span class="progress-description">
                  Semua Wisata
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box bg-gradient-success">
              <span class="info-box-icon"><i class="fa fa-file-invoice-dollar"></i></span>

              <div class="info-box-content">
                <!-- <span class="info-box-text">Desa</span> -->
                <?php 
                  $pm = mysqli_fetch_assoc(mysqli_query($conn,"SELECT count(id_kalender_event) sumpm FROM tb_kalender_event"))['sumpm']; 
                ?>
                <span class="info-box-number"><?=$pm?> <small>Event</small></span>

                <!-- <div class="progress">
                  <div class="progress-bar" style="width: 70%"></div>
                </div> -->
                <span class="progress-description">
                  Semua Event
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box bg-gradient-warning">
              <span class="info-box-icon"><i class="fa fa-sign-out-alt"></i></span>

              <div class="info-box-content">
                <!-- <span class="info-box-text">Kordinator</span> -->
                <?php 
                  $pn = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(id_rules) sumpn FROM tb_rules"))['sumpn']; 
                ?>
                <span class="info-box-number"><?=$pn?> <small>Rules</small></span>

                <!-- <div class="progress">
                  <div class="progress-bar" style="width: 70%"></div>
                </div> -->
                <span class="progress-description">
                  Semua Rules
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
<!-- ChartJS -->

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Slide</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-sm text-primary" data-toggle="modal" data-target="#modal-add-sl">
            <i class="fas fa-plus"></i>
          </button>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="table-responsive">
          <table id="example2" class="table table-sm table-bordered table-hover table-striped w-100">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>img</th>
                <th>Created</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn,"
                SELECT a.*
                FROM `tb_slide_dw` a
                ORDER BY a.created_at DESC");
              $no=1;
              while ($data= mysqli_fetch_array($sql)) {
                ?>
                <tr>
                  <td class="text-center"><?=$no++?></td>
                  <td><img src="../uploads/images/slide/<?=$data['img']?>" style="width:200px;height:auto;"></td>
                  <td><?=newDateTime($data['created_at'])?></td>

                  <td class="text-right">
                    <div class="btn-group" role="group" aria-label="Basic example">
                      <button 
                            class="btn btn-info" 
                            title="Edit"
                            data-toggle="modal" 
                            data-target="#modal-edit-sl" 
                            data-id_slide_tt="<?=$data['id_slide_dw']?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                        <a class="btn btn-danger" title="Hapus" href="proses/slide/p_delete_slide.php?id_slide_dw=<?=$data['id_slide_dw']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
                            <i class="fas fa-trash-alt fa-sm fa-fw text-light"></i>
                        </a>
                    </div>
                  </td>
                </tr>
                <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
    <div class="modal fade" id="modal-add-sl">
        <div class="modal-dialog">
            <div class="modal-content">
            <form method="POST" action="proses/slide/p_add_slide.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data Slide?')" enctype="multipart/form-data">
               
              <div class="modal-header">
                <h4 class="modal-title">Tambah Data Slide</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-12">
                        <label for="exampleFormControlTextarea1">Gambar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="img">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
        <!-- /.modal -->
         <!-- /.card -->
    <div class="modal fade" id="modal-edit-sl">
        <div class="modal-dialog">
            <div class="modal-content">
            <form method="POST" action="proses/slide/p_update_slide.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan Mengupdate data Slide?')" enctype="multipart/form-data">
              <input type="hidden" name="id_slide_dw"> 
              <div class="modal-header">
                <h4 class="modal-title">Edit Data Slide</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-12">
                        <label for="exampleFormControlTextarea1">Gambar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="img">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <small class="text-muted">kosongkan jika tidak ingin merubah slide</small>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
        <!-- /.modal -->
    <script type="text/javascript">
      $('#modal-edit-sl').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget) // Button that triggered the modal
      var modal = $(this)
      modal.find("[name='id_slide_dw']").val(button.data('id_slide_dw'));
      })

      </script>
  </div>
  <div class="col-md-12">
    
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Tentang</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-sm text-primary" data-toggle="modal" data-target="#modal-add-tt">
            <i class="fas fa-plus"></i>
          </button>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
          <form method="post" action="proses/tentang/update_tentang.php">
            <div class="form-group">
              <label for="exampleFormControlTextarea1">Tentang</label>
              <?php
              $tentang = mysqli_fetch_assoc(mysqli_query($conn,"SELECT tentang FROM tb_tentang LIMIT 1"))['tentang']; 
              ?>
              <textarea class="form-control" name="tentang" rows="3"><?=$tentang?></textarea>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="submit" class="btn btn-info"><i class="fas fa-save"></i> Update</button>
                </div>
          </form>
          </div>
          <div class="col-md-6">
            <div class="table-responsive">
              <table id="example2" class="table table-sm table-bordered table-hover table-striped w-100">
                <thead>
                  <tr class="text-center">
                    <th>No</th>
                    <th>img</th>
                    <th>Created</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = mysqli_query($conn,"
                    SELECT a.*
                    FROM `tb_slide_tt` a
                    ORDER BY a.created_at DESC");
                  $no=1;
                  while ($data= mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                      <td class="text-center"><?=$no++?></td>
                      <td><img src="../uploads/images/slidett/<?=$data['img']?>" style="width:200px;height:auto;"></td>
                      <td><?=newDateTime($data['created_at'])?></td>

                      <td class="text-right">
                        <div class="btn-group" role="group" aria-label="Basic example">
                          <button 
                                class="btn btn-info" 
                                title="Edit"
                                data-toggle="modal" 
                                data-target="#modal-edit-tt" 
                                data-id_slide_tt="<?=$data['id_slide_tt']?>"
                            >
                                <i class="fa fa-edit"></i>
                            </button>
                            <a class="btn btn-danger" title="Hapus" href="proses/slidett/p_delete_slidett.php?id_slide_tt=<?=$data['id_slide_tt']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
                                <i class="fas fa-trash-alt fa-sm fa-fw text-light"></i>
                            </a>
                        </div>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
    <div class="modal fade" id="modal-add-tt">
        <div class="modal-dialog">
            <div class="modal-content">
            <form method="POST" action="proses/slidett/p_add_slidett.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data Slide?')" enctype="multipart/form-data">
               
              <div class="modal-header">
                <h4 class="modal-title">Tambah Data Slide Tentang</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-12">
                        <label for="exampleFormControlTextarea1">Gambar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="img">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
        <!-- /.modal -->
         <!-- /.card -->
    <div class="modal fade" id="modal-edit-tt">
        <div class="modal-dialog">
            <div class="modal-content">
            <form method="POST" action="proses/slidett/p_update_slidett.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan Mengupdate data Slide?')" enctype="multipart/form-data">
              <input type="hidden" name="id_slide_tt"> 
              <div class="modal-header">
                <h4 class="modal-title">Edit Data Slide</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-12">
                        <label for="exampleFormControlTextarea1">Gambar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="img">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <small class="text-muted">kosongkan jika tidak ingin merubah slide</small>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
        <!-- /.modal -->
    <script type="text/javascript">
      $('#modal-edit-tt').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget) // Button that triggered the modal
      var modal = $(this)
      modal.find("[name='id_slide_tt']").val(button.data('id_slide_tt'));
      })

      </script>
  </div>
</div>
































