<?php 
$d= mysqli_fetch_array(mysqli_query($conn,
    "SELECT a.*
    FROM `tb_wisata` a
    WHERE a.id_wisata = '$_GET[id]'
    "))
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Rekomendasi Kegiatan <?=$d['judul']?></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>
          <li class="breadcrumb-item"><a href="index.php?menu=wisata&content=data_wisata">Data Wisata</a></li>
          <li class="breadcrumb-item active">Data Rekomendasi Kegiatan</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Rekomendasi Kegiatan</h3>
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
                <th>Image</th>
                <th>Created</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn,"
                SELECT a.*
                FROM `tb_rekomen_kegiatan_wisata` a
                ORDER BY a.created_at DESC");
              $no=1;
              while ($data= mysqli_fetch_array($sql)) {
                ?>
                <tr>
                  <td class="text-center"><?=$no++?></td>
                  <td><?=$data['judul']?></td>
                  <td><?=substr($data['kegiatan'],0,100)?>...</td>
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
                  <td><?=newDateTime($data['created_at'])?></td>

                  <td class="text-right">
                    <div class="btn-group" role="group" aria-label="Basic example">
                      <button 
                            class="btn btn-info" 
                            title="Edit"
                            data-toggle="modal" 
                            data-target="#modal-edit" 
                            data-id_rkw="<?=$data['id_rkw']?>"
                            data-judul="<?=$data['judul']?>"
                            data-kegiatan="<?=$data['kegiatan']?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                        <a class="btn btn-danger" title="Hapus" href="proses/rekomendasi_kegiatan/p_delete_rekomendasi_kegiatan.php?id_rkw=<?=$data['id_rkw']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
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
                <form method="POST" action="proses/rekomendasi_kegiatan/p_add_rekomandasi_kegiatan.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data rekomendasi_kegiatan?')" enctype="multipart/form-data">
                <input type="hidden" value="<?=$_GET['id']?>" name="id_wisata">    
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Data Rekomendasi Kegiatan</h4>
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
                            <label for="exampleFormControlTextarea1">Kegiatan</label>
                            <textarea class="form-control" id="kegiatan" name="kegiatan" rows="3"></textarea>
                        </div>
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

        <div class="modal fade" id="modal-edit">
            <div class="modal-dialog">
                <div class="modal-content">
                <form method="POST" action="proses/rekomendasi_kegiatan/p_update_rekomendasi_kegiatan.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data rekomendasi kegiatan?')" enctype="multipart/form-data">
                  
                    <input type="hidden" name="id_rkw"> 
                  <div class="modal-header">
                    <h4 class="modal-title">Edit Data Rekomendasi Kegiatan</h4>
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
                            <label for="exampleFormControlTextarea1">Kegiatan</label>
                            <textarea class="form-control" id="kegiatan" name="kegiatan" rows="3"></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Gambar</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="img">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                            <small class="text-muted">kosongkan jika tidak ingin merubah gambar utama</small>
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
          modal.find("[name='id_rkw']").val(button.data('id_rkw'));
          modal.find("[name='judul']").val(button.data('judul'));
          modal.find("[name='kegiatan']").val(button.data('kegiatan'));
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
          modal.find("#img-modal").attr("src","../uploads/images/rekomendasi_kegiatan/"+button.data('img'));
          })
        </script>