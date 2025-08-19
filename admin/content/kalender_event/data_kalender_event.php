<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Kalender Event</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>
          <li class="breadcrumb-item active">Data Kalender Event</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Kalender Event</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool btn-sm text-primary" data-toggle="modal" data-target="#modal-add">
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
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Dari Tanggal</th>
                <th>Sampai Tanggal</th>
                <th>Image</th>
                <th>Maps</th>
                <th>Created</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn,"
                SELECT a.*
                FROM `tb_kalender_event` a
                ORDER BY a.created_at DESC");
              $no=1;
              while ($data= mysqli_fetch_array($sql)) {
                ?>
                <tr>
                  <td class="text-center"><?=$no++?></td>
                  <td><?=$data['judul']?></td>
                  <td><?=substr($data['deskripsi'],0,100)?>...</td>
                  <td><?=newDate($data['dari'])?></td>
                  <td><?=newDate($data['sampai'])?></td>
                  <td>
                    <button 
                        class="btn btn-warning" 
                        title="Edit"
                        data-toggle="modal" 
                        data-target="#modal-img" 
                        data-img="<?=$data['img']?>">
                        <i class="fa fa-image"></i>
                    </button>
                  </td>
                  <td><?=substr($data['maps'],0,100)?>...</td>
                  <td><?=newDateTime($data['created_at'])?></td>

                  <td class="text-right">
                    <div class="btn-group" role="group" aria-label="Basic example">
                      <button 
                            class="btn btn-info" 
                            title="Edit"
                            data-toggle="modal" 
                            data-target="#modal-edit" 
                            data-id_kalender_event="<?=$data['id_kalender_event']?>"
                            data-judul="<?=$data['judul']?>"
                            data-deskripsi="<?=$data['deskripsi']?>"
                            data-dari="<?=newDateFormatback($data['dari'])?>"
                            data-sampai="<?=newDateFormatback($data['sampai'])?>"
                            data-maps="<?=newDateFormatback($data['maps'])?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                        <a class="btn btn-danger" title="Hapus" href="proses/kalender_event/p_delete_kalender_event.php?id_kalender_event=<?=$data['id_kalender_event']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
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
    

  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<!-- Page specific script -->


        <div class="modal fade" id="modal-add">
            <div class="modal-dialog">
                <div class="modal-content">
                <form method="POST" action="proses/kalender_event/p_add_kalender_event.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data kalender_event?')" enctype="multipart/form-data">
                    <div class="modal-header">
                    <h4 class="modal-title">Tambah Data Kalender Event</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body row">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Judul</label>
                            <input type="text" class="form-control form-control-sm" name="judul" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Dari</label>
                            <input type="text" class="form-control form-control-sm datepicker" name="dari" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Sampai</label>
                            <input type="text" class="form-control form-control-sm datepicker" name="sampai" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Gambar</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="img">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Maps</label>
                            <textarea class="form-control" id="maps" name="maps" rows="3"></textarea>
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

        <div class="modal fade" id="modal-edit">
            <div class="modal-dialog">
                <div class="modal-content">
                <form method="POST" action="proses/kalender_event/p_update_kalender_event.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data kalender_event?')" enctype="multipart/form-data">
                  <input type="hidden" name="id_kalender_event"> 
                  <div class="modal-header">
                    <h4 class="modal-title">Edit Data Kalender Event</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Judul</label>
                            <input type="text" class="form-control form-control-sm" name="judul" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Dari</label>
                            <input type="text" class="form-control form-control-sm datepicker" name="dari" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Sampai</label>
                            <input type="text" class="form-control form-control-sm datepicker" name="sampai" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Gambar</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="img">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                            <small class="text-muted">kosongkan jika tidak ingin merubah gambar utama</small>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Maps</label>
                            <textarea class="form-control" id="maps" name="maps" rows="3"></textarea>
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
             <!-- /.modal -->
        <script type="text/javascript">

          $('#modal-edit').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var modal = $(this)
          modal.find("[name='id_kalender_event']").val(button.data('id_kalender_event'));
          modal.find("[name='judul']").val(button.data('judul'));
          modal.find("[name='deskripsi']").val(button.data('deskripsi'));
          modal.find("[name='dari']").val(button.data('dari'));
          modal.find("[name='sampai']").val(button.data('sampai'));
          modal.find("[name='maps']").val(button.data('maps'));
          modal.find("[name='dari']").datepicker().on('show.bs.modal', function(event) {
              // prevent datepicker from firing bootstrap modal "show.bs.modal"
              event.stopPropagation();
          });
          modal.find("[name='sampai']").datepicker().on('show.bs.modal', function(event) {
              // prevent datepicker from firing bootstrap modal "show.bs.modal"
              event.stopPropagation();
          });
          })

        </script>
        <div class="modal fade" id="modal-img">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <img id="img-modal" class="w-100">
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
            <!-- /.modal -->
             <!-- /.modal -->
        <script type="text/javascript">
          $('#modal-img').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var modal = $(this)
          modal.find("#img-modal").attr("src","../uploads/images/kalender_event/"+button.data('img'));
          })
        </script>