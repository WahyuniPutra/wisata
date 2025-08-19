<?php
require "../class/Data.php";
$p=new Data();
if(empty($_GET['brand'])){
  $data = $p->getDataAll(); 
  $unique = $p->_multi_unique_array($data,'brand');
}else{
//   $br = $_GET['brand'];
  $dat = $p->getDataAll(); 
  $data = $p->_searchArray($dat,"brand",$_GET['brand']); 
  $unique = $p->_multi_unique_array($dat,'brand');
}
if(empty($data)){
    echo "<script>window.location.reload()</script>";
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Data</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>
          <li class="breadcrumb-item active">Data</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Paket Data</h3>
        <div class="card-tools">
        <div class="btn-group btn-group-sm">

<a href="?menu=produk&content=data_data" class="btn btn-info <?=empty($_GET['brand'])?'disabled':''?>">Semua</a>
<?php 
foreach ($unique as $u) {
if(isset($_GET['brand'])){
  if($_GET['brand'] == $u['brand']){
    $dsb = "disabled";
  }else{
    $dsb = "";
  }
}else{
  $dsb = "";
}
?>
<a href="?menu=produk&content=data_data&brand=<?=$u['brand']?>" class="btn btn-info <?=$dsb?>"><?=$u['brand']?></a>
<?php
}
?>
</div>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">





<br>
        <!-- <div class="table-responsive"> -->
          <table id="example2" class="table table-sm table-bordered table-hover table-striped w-100">
            <thead>
              <tr class="text-center">
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Produk</th>
                <th rowspan="2">Kode SKU</th>
                <th rowspan="2">Brand</th>
                <th rowspan="2">Deskripsi</th>
                <th rowspan="2">Data</th>
                <th colspan="5">Harga</th>
                <th rowspan="2">Status</th>
                <th rowspan="2">Proses</th>
              </tr>
              <tr class="text-center">
                <th>Asli</th>
                <th>Clasic</th>
                <th>Silver</th>
                <th>Gold</th>
                <th>Platinum</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no=1;
              foreach ($data as $d) {
                $sd = mysqli_num_rows(mysqli_query($conn,"SELECT buyer_sku_code FROM tb_produk WHERE buyer_sku_code='$d[buyer_sku_code]' AND is_deleted=0"));
                $dp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tb_produk WHERE buyer_sku_code='$d[buyer_sku_code]' AND is_deleted=0"));
                $desk = isset($dp['desk'])?$dp['desk']:"";
                ?>
                <tr>
                  
                  <td class="text-center"><?=$no++?></td>
                  <td><?=$d['product_name']?></td>
                  <td><?=$d['buyer_sku_code']?></td>
                  <td><?=$d['brand']?></td>
                    
                    <td><?=isset($dp['desk'])?$dp['desk']:""?></td>
                    <td class="text-center" style="white-space:nowrap;"><?=$sd==1?"Terdata":"Belum Diinput"?></td>
                    <td class="text-right"><?=isset($d['price'])?number_format($d['price'],0,",","."):''?></td>
                    <td class="text-right <?=$d['price']>$dp['clasic']?"bg-danger":''?>" ><?=isset($dp['clasic'])?number_format($dp['clasic'],0,",","."):''?></td>
                    <td class="text-right <?=$d['price']>$dp['silver']?"bg-danger":''?>"><?=isset($dp['silver'])?number_format($dp['silver'],0,",","."):''?></td>
                    <td class="text-right <?=$d['price']>$dp['gold']?"bg-danger":''?>"><?=isset($dp['gold'])?number_format($dp['gold'],0,",","."):''?></td>
                    <td class="text-right <?=$d['price']>$dp['platinum']?"bg-danger":''?>"><?=isset($dp['platinum'])?number_format($dp['platinum'],0,",","."):''?></td>
                    <td class="text-center"><?=empty($dp['status']) || $dp['status']==0?"Diarsipkan":"Publish"?></td>
                    <td class="text-right">
                      
                      

                      <div class="btn-group" role="group" aria-label="Basic example">
                      <a class="btn btn-success btn-xs <?=$sd==1&&$dp['status']==0?"":"d-none"?>" href="proses/produk/p_publish_produk.php?kode_produk=<?=$dp['kode_produk']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }" title="Publish">
                        <i class="far fa-paper-plane fa-sm fa-fw text-light"></i>
                      </a>
                      <a class="btn btn-warning btn-xs <?=$sd==1&&$dp['status']==1?"":"d-none"?>" href="proses/produk/p_archive_produk.php?kode_produk=<?=$dp['kode_produk']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }" title="Archive">
                        <i class="fas fa-archive fa-sm fa-fw text-dark"></i>
                      </a>
                      <button 
                        class="btn btn-primary btn-xs <?=$sd==1?"d-none":""?>" 
                        title="Tambah"
                        data-toggle="modal" 
                        data-target="#modal-add" 

                        data-buyer_sku_code="<?=$d['buyer_sku_code']?>"
                        data-product_name="<?=$d['product_name']?>"
                        data-price="<?=$d['price']?>"

                        >
                        <i class="fa fa-plus"></i>
                      </button>
                        <!-- <a class="btn btn-success btn-xs" href="?menu=data&content=data_kordinator&data=<?=$_GET['data']?>&kode_kecamatan=<?=$data['kode_kecamatan']?>&kode_desa=<?=$data['kode_desa']?>">Kordinator</a> -->
                          <button 
                          class="btn btn-info btn-xs <?=$sd==1?"":"d-none"?>" 
                          title="Edit"
                          data-toggle="modal" 
                          data-target="#modal-edit" 
                          data-kode_produk="<?=$dp['kode_produk']?>"
                          data-buyer_sku_code="<?=$d['buyer_sku_code']?>"
                          data-product_name="<?=$d['product_name']?>"
                          data-desk="<?=$dp['desk']?>"
                          data-price="<?=$d['price']?>"
                          data-clasic="<?=$dp['clasic']?>"
                          data-silver="<?=$dp['silver']?>"
                          data-gold="<?=$dp['gold']?>"
                          data-platinum="<?=$dp['platinum']?>"

                        >
                        <i class="fa fa-edit"></i>
                      </button>
                      <a class="btn btn-danger btn-xs <?=$sd==1?"":"d-none"?>" href="proses/produk/p_hapus_produk.php?kode_produk=<?=$dp['kode_produk']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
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


    </body>
    </html>
    <?php
    $title = "AFF |  Data User";
    include('main/main_title.php');
    ?>


    <div class="modal fade" id="modal-add">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="POST" action="proses/produk/p_add_produk.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data produk?')" enctype="multipart/form-data">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Produk</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body row">
              
              <div class="form-group col-md-4">
                <label for="exampleInputEmail1">Kode SKU</label>
                <input type="text" class="form-control form-control-sm" name="buyer_sku_code" readonly>
              </div>
              <div class="form-group col-md-8">
                <label for="exampleInputEmail1">Kode SKU</label>
                <input type="text" class="form-control form-control-sm" name="product_name" readonly>
              </div>
              <div class="form-group col-md-12">
                <label for="exampleInputEmail1">Keterangan</label>
                <textarea class="form-control" name="desk" rows="3"></textarea>
              </div>
              <div class="form-group col-md-12">
                <label for="exampleInputEmail1">Harga Asli</label>
                <input type="text" class="form-control form-control-sm" name="price" readonly>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Clasic</label>
                <input type="text" class="form-control form-control-sm" name="clasic" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Silver</label>
                <input type="text" class="form-control form-control-sm" name="silver" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Gold</label>
                <input type="text" class="form-control form-control-sm" name="gold" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Platinum</label>
                <input type="text" class="form-control form-control-sm" name="platinum" required>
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

        $('#modal-add').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var modal = $(this)
          modal.find("[name='buyer_sku_code']").val(button.data('buyer_sku_code'));
          modal.find("[name='product_name']").val(button.data('product_name'));
          modal.find("[name='price']").val(button.data('price'));
          // modal.find('#tgl_lahir').datepicker().on('show.bs.modal', function(event) {
          //     // prevent datepicker from firing bootstrap modal "show.bs.modal"
          //     event.stopPropagation();
          // });
        })

      </script>

    <div class="modal fade" id="modal-edit">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="POST" action="proses/produk/p_update_produk.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data desa?')" enctype="multipart/form-data">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Kategori</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body row">
              <div class="form-group col-md-4">
                <label for="exampleInputEmail1">Kode SKU</label>
                <input type="hidden" name="kode_produk">
                <input type="text" class="form-control form-control-sm" name="buyer_sku_code" readonly>
              </div>
              <div class="form-group col-md-8">
                <label for="exampleInputEmail1">Kode SKU</label>
                <input type="text" class="form-control form-control-sm" name="product_name" readonly>
              </div>
              <div class="form-group col-md-12">
                <label for="exampleInputEmail1">Keterangan</label>
                <textarea class="form-control" name="desk" rows="3"></textarea>
              </div>
              <div class="form-group col-md-12">
                <label for="exampleInputEmail1">Harga Asli</label>
                <input type="text" class="form-control form-control-sm" name="price" readonly>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Clasic</label>
                <input type="text" class="form-control form-control-sm" name="clasic" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Silver</label>
                <input type="text" class="form-control form-control-sm" name="silver" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Gold</label>
                <input type="text" class="form-control form-control-sm" name="gold" required>
              </div>
              <div class="form-group col-md-6">
                <label for="exampleInputEmail1">Harga Platinum</label>
                <input type="text" class="form-control form-control-sm" name="platinum" required>
              </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info"><i class="fas fa-edit"></i> Update</button>
            </div>
          </form>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
      <!-- /.modal -->
    <script type="text/javascript">

        $('#modal-edit').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var button = $(event.relatedTarget) // Button that triggered the modal
          var modal = $(this)
          modal.find("[name='kode_produk']").val(button.data('kode_produk'));
          modal.find("[name='buyer_sku_code']").val(button.data('buyer_sku_code'));
          modal.find("[name='product_name']").val(button.data('product_name'));
          modal.find("[name='desk']").val(button.data('desk'));
          modal.find("[name='price']").val(button.data('price'));
          modal.find("[name='clasic']").val(button.data('clasic'));
          modal.find("[name='silver']").val(button.data('silver'));
          modal.find("[name='gold']").val(button.data('gold'));
          modal.find("[name='platinum']").val(button.data('platinum'));
          // modal.find('#tgl_lahir').datepicker().on('show.bs.modal', function(event) {
          //     // prevent datepicker from firing bootstrap modal "show.bs.modal"
          //     event.stopPropagation();
          // });
        })
        


      </script>