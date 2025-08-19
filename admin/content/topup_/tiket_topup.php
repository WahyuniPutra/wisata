
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tiket Topup</h3>
        <div class="card-tools">
          <!-- <button type="button" class="btn btn-tool btn-sm text-primary" data-toggle="modal" data-target="#modal-add">
            <i class="fas fa-plus"></i>
          </button> -->
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
          <div class="form-group col-md-2">
            <label for="selmember">Member</label>
            <select class="form-control" id="selmember">
              <option value="all" <?=empty($_GET['kode'])?'selected':''?>>Semua</option>
              <?php
              $sm = mysqli_query($conn,
                  "SELECT a.* FROM tb_member a
                  WHERE a.is_deleted=0 ORDER BY a.created_at DESC");
              $no=1;
              while ($dm= mysqli_fetch_array($sm)) {
              ?>
              <option value="<?=$dm['kode_member']?>"><?=$dm['kode_member']?> | <?=$dm['nama']?></option>
              <?php }?>
            </select>
          </div>
        </div>
        <!-- <div class="table-responsive"> -->
            <table id="example2" class="table table-sm table-bordered table-hover table-striped w-100">
              <thead>
                <tr class="text-center">
                  <th>No</th>
                  <th>Member</th>
                  <th>Waktu</th>
                  <th>Kode Tiket</th>
                  <th>Metode</th>
                  <th>Nominal</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if(isset($_GET['kode'])){
                  if($_GET['kode']=='all'){
                    $w="";
                  }else{
                    $w = "AND a.created_by ='$_GET[kode]'";
                  }
                  
                }else{
                  $w="";
                }
                $sql = mysqli_query($conn,
                    "SELECT a.*,b.nama FROM tb_tiket_topup a
                    LEFT JOIN tb_member b ON a.created_by = b.kode_member
                    WHERE a.is_deleted=0 $w ORDER BY a.created_at DESC");
                $no=1;
                while ($data= mysqli_fetch_array($sql)) {
                    if($data['status']=='1'){
                        $st = '<span class="badge badge-success">Accept</span>';
                    }elseif($data['status']=='0'){
                        $st = '<span class="badge badge-warning">Panding</span>';
                    }else{
                        $st = '<span class="badge badge-danger">Batal</span>';
                    }
                  ?>
                  <tr>
                    <td class="text-center"><?=$no++?></td>
                    <td><?=$data['nama']?> (<?=$data['created_by']?>)</td>
                    <td><?=newDateTime($data['created_at'])?></td>
                    
                    <td><?=$data['kode_tiket']?></td>
                    <td><?=$data['metode']?></td>
                    <td class="text-right"><?=number_format($data['nominal'],0,",",".")?></td>
                    <td class="text-center"><?=$st?></td>
                    <td class="text-right">
                      <div class="btn-group" role="group" aria-label="Basic example">
                        <button 
                        class="btn btn-success btn-xs <?=$data['status']==1?'d-none':''?>" 
                        title="Edit"
                        data-toggle="modal" 
                        data-target="#modal-topup" 
    
                        data-kode_tiket="<?=$data['kode_tiket']?>"
                        data-kode_member="<?=$data['created_by']?>"
                        data-nama_member="<?=$data['nama']?>"
                        data-metode="<?=$data['metode']?>"
                        data-nominal="<?=$data['nominal']?>"
                        >
                        <i class="fa fa-check"></i>
                      </button>
                      <a class="btn btn-danger btn-xs" title="Hapus Data " href="proses/topupt/p_hapus_tiket_topup.php?kode_tiket=<?=$data['kode_tiket']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
                        <i class="fas fa-trash-alt fa-sm fa-fw text-light"></i>
                      </a>
                      </div>
                    </td>
                  </tr>
                  <?php
                }
                ?>
              </tbody>
                      <!-- <tfoot>
                      <tr>
                        <th>Rendering engine</th>
                        <th>Browser</th>
                        <th>Platform(s)</th>
                        <th>Engine version</th>
                        <th>CSS grade</th>
                      </tr>
                </tfoot> -->
            </table>
          <!-- </div> -->
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->


    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
    <!-- Page specific script -->
    <div class="modal fade" id="modal-topup">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
            <form method="POST" action="proses/topup/p_confirm_topup.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data member?')" enctype="multipart/form-data">
                <div class="modal-header">
                <h4 class="modal-title">Topup</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-12">
                        <label for="exampleInputEmail1">Kode Tiket</label>
                        <input type="text" class="form-control form-control-sm" name="kode_tiket" readonly>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="exampleInputEmail1">Nama Member</label>
                        <input type="hidden" name="kode_member">
                        <input type="text" class="form-control form-control-sm" name="nama_member" readonly>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="exampleInputEmail1">Metode</label>
                        <input type="text" class="form-control form-control-sm" name="metode" readonly>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="exampleInputEmail1">Nominal Topup</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon1">Rp</span>
                            </div>
                            <input type="text" class="form-control form-control-sm" name="nominal" maxlength="7" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-donate"></i> Topup</button>
                </div>
            </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <script type="text/javascript">

        $('#modal-topup').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget) // Button that triggered the modal
        var button = $(event.relatedTarget) // Button that triggered the modal
        var modal = $(this)
        modal.find("[name='kode_tiket']").val(button.data('kode_tiket'));
        modal.find("[name='kode_member']").val(button.data('kode_member'));
        modal.find("[name='nama_member']").val(button.data('nama_member'));
        modal.find("[name='metode']").val(button.data('metode'));
        modal.find("[name='nominal']").val(button.data('nominal'));
        // modal.find('#tgl_lahir').datepicker().on('show.bs.modal', function(event) {
        //     // prevent datepicker from firing bootstrap modal "show.bs.modal"
        //     event.stopPropagation();
        // });
        })

    </script>

</body>
</html>

        