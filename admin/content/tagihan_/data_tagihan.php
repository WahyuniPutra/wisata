
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Tagihan</h3>
        <div class="card-tools">
          <!-- <button type="button" class="btn btn-tool btn-sm text-primary" data-toggle="modal" data-target="#modal-add">
            <i class="fas fa-plus"></i>
          </button> -->
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="table-responsive">
        <table id="example2" class="table table-sm table-bordered table-hover table-striped  order-column w-100">
          <thead>
            <tr class="text-center">
              <th>No</th>
              <th>Member</th>
              <th>Status Member</th>
              <th>Total limit </th>
              <th>Sisa Limit</th>
              <th>Profit </th>
              <th>Tagihan </th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = mysqli_query($conn,
                "SELECT * FROM tb_member WHERE type_member = 0 AND is_deleted=0");
            $no=1;
            $tt=0;
            $pr=0;
            while ($data= mysqli_fetch_array($sql)) {
                $tagihan = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT sum(price_member) sum_price
                FROM tb_transaksi 
                WHERE created_by = '$data[kode_member]' AND rc='00' AND paid_off='0'"))['sum_price'];
                $tt+=$tagihan;
                $profit = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT sum(profit) sum_profit
                FROM tb_transaksi 
                WHERE created_by = '$data[kode_member]' AND rc='00' AND paid_off='0'"))['sum_profit'];
                $pr+=$profit;
              ?>
              <tr>
                <td class="text-center"><?=$no++?></td>
                  <td><?=$data['nama']?></td>
                  <td class="text-center"><?=$data['status']=="0"?'<span class="badge badge-pill badge-secondary">Tidak Aktif</span>
                      ':'<span class="badge badge-pill badge-success">Aktif</span>
                      '?>
                    </td>
                  <td class="text-right"><?=number_format($data['saldo_limit'],0,",",".")?></td>
                  <td class="text-right"><?=number_format(($data['saldo_limit']-$tagihan),0,",",".")?></td>
                  <td class="text-right"><?=number_format(($profit),0,",",".")?></td>
                  <td class="text-right bg-danger"><strong><?=number_format($tagihan,0,",",".")?></strong></td>
                  <td class="text-right">
                    <!-- <div class="btn-group" role="group" aria-label="Basic example">
                        <?php 
                        if($data['paid_off']=='0'){
                        ?>
                        <a class="btn btn-success btn-xs" title="Lunas" href="proses/transaksi/p_lunas_data_transaksi.php?kode_transaksi=<?=$data['kode_transaksi']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
                            <i class="fas fa-check fa-sm fa-fw text-light"></i>
                        </a>
                        <?php 
                        }
                        ?> -->
                    
                    <!-- <a class="btn btn-success btn-xs <?=$tagihan==0?'d-none':''?>" title="Lunasi Tagihan " href="proses/tagihan/p_lunas_tagihan.php?kode_member=<?=$data['kode_member']?>" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }">
                        <i class="fas fa-cash-register fa-sm fa-fw text-light"></i> Lunasi Tagihan
                    </a> -->
                    <button 
                          class="btn btn-info btn-xs <?=$tagihan==0?'d-none':''?>" 
                          title="Bayar Tagihan"
                          data-toggle="modal" 
                          data-target="#modal-bayar" 
                          data-kode_member="<?=$data['kode_member']?>"
                          data-nama="<?=$data['nama']?>"

                        >
                        <i class="fas fa-cash-register fa-sm fa-fw text-light"></i> Bayar 
                      </button>
                    </div>
                  </td>
                </tr>
              <?php
            }
            ?>
          </tbody>
              <tfoot>
              <tr>
                <th colspan="5" class="bg-success">Total Tagihan</th>
                <th class="text-right bg-success"><strong><?=number_format($pr,0,",",".")?></strong></th>
                <th class="text-right bg-success"><strong><?=number_format($tt,0,",",".")?></strong></th>
                <th class="text-right bg-secondary"></th>
              </tr>
            </tfoot>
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
<script>
    $('#tbltagihan').DataTable({
      stateSave: true,
      fixedColumns: {
            left: 2
        }
    });
</script>

</body>
</html>
    <?php
    $title = "AFF |  Data User";
    include('main/main_title.php');
    ?>
  <div class="modal fade" id="modal-bayar">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form id="ff" method="POST" action="proses/tagihan/p_bayar_tagihan.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin?')" enctype="multipart/form-data">
            <div class="modal-header">
              <h4 class="modal-title">Bayar Tagihan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body row">
              <div class="form-group col-md-4">
                <label for="exampleInputEmail1">Kode Member</label>
                <input type="text" class="form-control form-control-sm" name="kode_member" readonly>
              </div>
              <div class="form-group col-md-5">
                <label for="exampleInputEmail1">Nama Member</label>
                <input type="text" class="form-control form-control-sm" name="nama" readonly>
              </div>
              <div class="form-group col-md-3">
                <label for="exampleInputEmail1">Tanggal Bayar</label>
                <input type="text" class="form-control form-control-sm datepickerNew" name="tgl_bayar" value="<?=date("d/m/Y")?>">
              </div>
              <div class="col-md-12 table-responsive">
                <table id="tt" class="table table-sm table-bordered table-hover table-striped  order-column w-100">
                  <thead>
                    <tr>
                      <th>
                      <div class="icheck-primary d-inline">
                        <input type="checkbox" onClick="toggle(this)" id="all"
                        >
                        <label for="all"> All
                        </label>
                      </div>
                      </th>
                      <th>Harga</th>
                      <th>Transaksi/Produk</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
                <div class=" col-md-12 text-right">
                  <hr>
                  <label for="exampleInputEmail1">Total Pembayaran</label>
                  <h2 id="tot">0</h2>
                  <input type="hidden" name="total">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info"><i class="fas fa-cash-register fa-sm fa-fw text-light"></i> Bayar Tagihan</button>
            </div>
          </form>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
      <!-- /.modal -->
    <script type="text/javascript">

        $('#modal-bayar').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var button = $(event.relatedTarget) // Button that triggered the modal
          var modal = $(this)
          modal.find("[name='kode_member']").val(button.data('kode_member'));
          modal.find("[name='nama']").val(button.data('nama'));
          // alert(button.data('nama'))

          $.ajax({ 
            url:  '../parsing/ambil_tagihan.php',
            type: "post",
            data:{kode_member:button.data('kode_member')},
            dataType: "json",
            async : 'false',
            success: function(result)
            {
                
              var data = [];
                for ( var i=0 ; i<result.length ; i++ ) {
                    var no = i+1;
                    var tr = `<small>`+result[i].kode_transaksi+`</small></br><small>`+result[i].product_name+`</small>`;
                   
                    var sel = `
                    <div class="icheck-primary d-inline">
                        <input type="checkbox" name="ck[]"  id="ck`+no+`"
                          value="`+result[i].kode_transaksi+`,`+result[i].price_member+`"
                          onChange="myFunction()"
                        >
                        <label for="ck`+no+`">
                        </label>
                      </div>
                    `
                    data.push([sel,result[i].price_member,tr]);
                }
                $('#tt').DataTable({
                    //"bJQueryUI"     : true,
                    data                : data,
                    deferRender         : true,
                    processing          : true,
                    ordering            : false,
                    retrieve            : false,
                    paging              : true,
                    deferLoading        : 57,
                    bDestroy            : true,
                    autoWidth           : false,
                    bFilter             : true,
                    iDisplayLength      : 10,
                    responsive: true,
                    language: {
                      searchPlaceholder: 'Cari',
                      sSearch: '',
                      lengthMenu: '_MENU_',
                    },
                });
               
            },
            beforeSend: function () {

            },
            complete: function () {
                $('#tabel_produk').show();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                Command: toastr["error"]("Ajax Error !!", "Error");
            }

            
          });
        
          modal.find('[name="tgl_bayar"]').datepicker().on('show.bs.modal', function(event) {
              // prevent datepicker from firing bootstrap modal "show.bs.modal"
              event.stopPropagation();
          });
          
        })
        // function cc(){
        //       var a = $("#ff").serialize():
        //       // alert(a)
        // }
        var myFunction = function() {
          var data = $('#ff').serializeJSON()
            // alert(JSON.stringify(data))
            var tot = 0;
            var d = data.ck
            if(d==undefined){
              $('#tot').html(0)
              $('[name="total"]').val(0)
            }else{
              for ( var i=0 ; i<d.length ; i++ ) {
                // alert()
                tot +=parseInt(d[i].split(",")[1]);
              }
              $('#tot').html(tot)
              $('[name="total"]').val(tot)
            }
            
          }
          function toggle(source) {
              var checkboxes = document.querySelectorAll('#ff input[type="checkbox"]');
              for (var i = 0; i < checkboxes.length; i++) {
                  if (checkboxes[i] != source){
                      checkboxes[i].checked = source.checked;
                      myFunction();
                  }
              }
          }
      </script>