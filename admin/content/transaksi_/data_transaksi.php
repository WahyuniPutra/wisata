
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Transaksi</h3>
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
            <table id="example2" class="table table-sm table-bordered table-hover table-striped">
              <thead>
                <tr class="text-center">
                  <th>No</th>
                  <th>Nama Produk</th>
                  <th>Waktu</th>
                  <th>Member</th>
                  <th>Kode Transaksi</th>
                  <th>SKU</th>
                  <th>Nomor Pelanggan</th>
                  <th>Harga Member <smal>(Rp)</smal></th>
                  <th>Harga Asli <smal>(Rp)</smal></th>
                  <th>Profit <smal>(Rp)</smal></th>
                  <th>Status</th>
                  <th>Lunas</th>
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
                    "SELECT a.*,b.nama FROM tb_transaksi a
                    LEFT JOIN tb_member b ON a.created_by = b.kode_member
                    WHERE a.is_deleted=0 $w ORDER BY a.created_at DESC");
                $no=1;
                while ($data= mysqli_fetch_array($sql)) {
                    if($data['rc']=='00'){
                        $st = '<span class="badge badge-success">Berhasil</span>';
                    }elseif($data['rc']=='03'){
                        $st = '<span class="badge badge-warning">Panding</span>';
                    }else{
                        $st = '<span class="badge badge-danger">Gagal</span>';
                    }
                  ?>
                  <tr>
                    <td class="text-center"><?=$no++?></td>
                    <td><?=$data['product_name']?> <small>(<?=$data['category']."-".$data['brand']?>)</small></td>
                    <td><?=newDateTime($data['created_at'])?></td>
                    <td><?=$data['nama']?> (<?=$data['created_by']?>)</td>
                    <td><?=$data['kode_transaksi']?></td>
                    <td><?=$data['bayer_sku_code']?></td>
                    
                    <td><?=$data['customer_no']?></td>
                    <td class="text-right"><?=number_format($data['price_member'],0,",",".")?></td>
                    <td class="text-right"><?=number_format($data['price'],0,",",".")?></td>
                    <td class="text-right"><?=number_format(($data['price_member']-$data['price']),0,",",".")?></td>
                    <td class="text-center"><?=$st?></td>
                    <td class="text-center"><?=$data['paid_off']=="0"?'<span class="badge badge-secondary">Belum Lunas</span>':'<span class="badge badge-info">Lunas</span>'?></td>
                    <td class="text-right">
                      <div class="btn-group" role="group" aria-label="Basic example">
                        <!-- <button 
                        class="btn btn-info btn-xs" 
                        title="Edit"
                        data-toggle="modal" 
                        data-target="#modal-edit" 
    
                        data-kode_transaksi="<?=$data['kode_transaksi']?>"
                        data-kode_kecamatan="<?=$data['kode_kecamatan']?>"
                        data-nama_transaksi="<?=$data['nama_transaksi']?>"
    
                        >
                        <i class="fa fa-edit"></i>
                      </button> -->
                        <?php 
                        if($data['paid_off']=='0' AND $data['rc']=='00'){
                        ?>
                        <a class="btn btn-info btn-xs" title="Lunas" href="proses/transaksi/p_lunas_data_transaksi.php?kode_transaksi=<?=$data['kode_transaksi']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
                            <i class="fas fa-check fa-sm fa-fw text-light"></i>
                        </a>
                        <?php 
                        }
                        ?>
                      
                      <a class="btn btn-danger btn-xs" title="Hapus Data " href="proses/transaksi/p_hapus_data_transaksi.php?kode_transaksi=<?=$data['kode_transaksi']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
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


</body>
</html>

    <script type="text/javascript">
      $("#selmember").change(function(){
        var kode_member = $("#selmember").val();
        window.location = "?menu=transaksi&content=data_transaksi&kode="+kode_member;
      })
      $("#selmember").val("<?=isset($_GET['kode'])?$_GET['kode']:'all'?>")
    </script>