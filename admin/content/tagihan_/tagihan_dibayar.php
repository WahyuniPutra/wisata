
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tagihan Dibayar</h3>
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
        <div class="table-responsive">
        <table id="example2" class="table table-sm table-bordered table-hover table-striped  order-column w-100">
          <thead>
            <tr class="text-center">
              <th>No</th>
              <th>Tanggal</th>
              <th>Kode Tagihan</th>
              <th>Member</th>
              <th>Total Tagihan </th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if(isset($_GET['kode'])){
                if($_GET['kode']=='all'){
                  $w="";
                }else{
                  $w = "AND a.kode_member ='$_GET[kode]'";
                }
                
              }else{
                $w="";
              }
            $sql = mysqli_query($conn,
                "SELECT a.*,b.nama FROM tb_tagihan a
                LEFT JOIN tb_member b ON a.kode_member = b.kode_member
                WHERE a.is_deleted=0 $w 
                ORDER BY a.tgl_bayar DESC, a.created_at DESC");
            $no=1;
            while ($data= mysqli_fetch_array($sql)) {
              ?>
                <tr>
                    <td class="text-center"><?=$no++?></td>
                    <td><?=newDate($data['tgl_bayar'])?></td>
                    <td><?=$data['kode_tagihan']?></td>
                    <td><?=$data['nama']?></td>
                    <td class="text-right"><small>Rp</small><?=number_format($data['total_bayar'],0,",",".")?></td>
                    <td class="text-center"><?=$data['status']=="0"?'<span class="badge badge-pill badge-secondary">Belum ACC</span>
                        ':'<span class="badge badge-pill badge-success">ACC</span>
                        '?>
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
<script type="text/javascript">
      $("#selmember").change(function(){
        var kode_member = $("#selmember").val();
        window.location = "?menu=tagihan&content=tagihan_dibayar&kode="+kode_member;
      })
      $("#selmember").val("<?=isset($_GET['kode'])?$_GET['kode']:'all'?>")
    </script>
</body>
</html>
    <?php
    $title = "AFF |  Data User";
    include('main/main_title.php');
    ?>
  