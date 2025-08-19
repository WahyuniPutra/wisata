<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Rules Wisata</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>
          <li class="breadcrumb-item active">Data Rules Wisata</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Rules Wisata</h3>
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
                <th>Urut</th>
                <th>Rules</th>
                <th>Created</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn,"
                SELECT a.*
                FROM `tb_rules` a
                ORDER BY a.created_at DESC");
              $no=1;
              while ($data= mysqli_fetch_array($sql)) {
                ?>
                <tr>
                  <td class="text-center"><?=$no++?></td>
                  <td><?=$data['number']?></td>
                  <td><?=substr($data['rules'],0,100)?>...</td>
                  <td><?=newDateTime($data['created_at'])?></td>

                  <td class="text-right">
                    <div class="btn-group" role="group" aria-label="Basic example">
                      <button 
                            class="btn btn-info" 
                            title="Edit"
                            data-toggle="modal" 
                            data-target="#modal-edit" 
                            data-id_rules="<?=$data['id_rules']?>"
                            data-number="<?=$data['number']?>"
                            data-rules="<?=$data['rules']?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                        <a class="btn btn-danger" title="Hapus" href="proses/rules/p_delete_rules.php?id_rules=<?=$data['id_rules']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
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
                <form method="POST" action="proses/rules/p_add_rules.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data rules?')" enctype="multipart/form-data">
                    <div class="modal-header">
                    <h4 class="modal-title">Tambah Data Rules Wisata</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body row">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Number</label>
                            <input type="text" class="form-control form-control-sm" name="number" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Rules Wisata</label>
                            <textarea class="form-control" id="rules" name="rules" rows="3"></textarea>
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
                <form method="POST" action="proses/rules/p_update_rules.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data rules?')" enctype="multipart/form-data">
                  <input type="hidden" name="id_rules"> 
                  <div class="modal-header">
                    <h4 class="modal-title">Edit Data Rules Wisata</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body row">
                  <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Number</label>
                            <input type="text" class="form-control form-control-sm" name="number" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlTextarea1">Rules Wisata</label>
                            <textarea class="form-control" id="rules" name="rules" rows="3"></textarea>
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
          modal.find("[name='id_rules']").val(button.data('id_rules'));
          modal.find("[name='number']").val(button.data('number'));
          modal.find("[name='rules']").val(button.data('rules'));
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
          modal.find("#img-modal").attr("src","../uploads/images/rules/"+button.data('img'));
          })
        </script>