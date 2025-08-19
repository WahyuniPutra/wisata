<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Member</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>
          <li class="breadcrumb-item active">Data Member</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Member</h3>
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
                <th>Nama</th>
                <th>Kode</th>
                <th>Jenis Kelamin</th>
                <th>HP</th>
                <th>Username</th>
                <th>Type</th>
                <th>Class</th>
                <th>Saldo/Limit</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn,"
                SELECT a.*,b.nama_class
                FROM `tb_member` a
                LEFT JOIN tb_class b ON a.kode_class = b.kode_class
                WHERE a.is_deleted='0'
                ORDER BY a.created_at DESC");
              $no=1;
              while ($data= mysqli_fetch_array($sql)) {
                ?>
                <tr>
                  <td class="text-center"><?=$no++?></td>
                  <td><?=$data['nama']?></td>
                  <td><?=$data['kode_member']?></td>
                    <td><?=$data['jk']?></td>
                    <td>+62<?=$data['hp']?></td>
                    <td><?=$data['username']?></td>
                    <td><?=$data['type_member']=="0"?"Credit":"Debit"?></td>
                    <td><?=$data['nama_class']?></td>
                    <td class="<?=$data['type_member']=="0"?"text-danger":"text-success"?> text-right">Rp<?=number_format($data['saldo_limit'],0,",",".")?></td>
                    <td class="text-center"><?=$data['status']=="0"?'<span class="badge badge-pill badge-secondary">Tidak Aktif</span>
                      ':'<span class="badge badge-pill badge-success">Aktif</span>
                      '?>
                    </td>

                    <td class="text-right">
                      <button 
                          class="btn btn-primary <?=$data['type_member']=="0"?"d-none":""?>" 
                          title="Topup"
                          data-toggle="modal" 
                          data-target="#modal-topup" 
                          data-kode_member="<?=$data['kode_member']?>"
                          data-nama="<?=$data['nama']?>"
                          data-saldo_limit="<?=$data['saldo_limit']?>"
                      >
                        <i class="fas fa-donate"></i>
                      </button>
                      <div class="btn-group" role="group" aria-label="Basic example">
                        <a class="btn btn-success <?=$data['status']==0?"":"d-none"?>" href="proses/member/p_aktif_member.php?kode_member=<?=$data['kode_member']?>&st=1" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }" title="Publish">
                            <i class="fas fa-check fa-sm fa-fw text-light"></i>
                        </a>
                        <a class="btn btn-secondary <?=$data['status']==1?"":"d-none"?>" href="proses/member/p_aktif_member.php?kode_member=<?=$data['kode_member']?>&st=0" onclick = "if (! confirm('Apakah Anda Yakin?')) { return false; }" title="Archive">
                            <i class="fas fa-times fa-sm fa-fw text-light"></i>
                        </a>
                        <button 
                            class="btn btn-info" 
                            title="Edit"
                            data-toggle="modal" 
                            data-target="#modal-edit" 
                            data-kode_member="<?=$data['kode_member']?>"
                            data-nama="<?=$data['nama']?>"
                            data-jk="<?=$data['jk']?>"
                            data-hp="<?=$data['hp']?>"
                            data-username="<?=$data['username']?>"
                            data-type_member="<?=$data['type_member']?>"
                            data-kode_class="<?=$data['kode_class']?>"
                            data-saldo_limit="<?=$data['saldo_limit']?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                        <a class="btn btn-danger" href="proses/member/p_hapus_member.php?kode_member=<?=$data['kode_member']?>" onclick = "if (! confirm('Apakah Anda Yakin akan menghapus?')) { return false; }">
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


        <div class="modal fade" id="modal-add">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                <form method="POST" action="proses/member/p_add_member.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan menambah data member?')" enctype="multipart/form-data">
                    <div class="modal-header">
                    <h4 class="modal-title">Tambah Data Member</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body row">
                        <?php 
                        $token = "";
                        $codeAlphabet= "0123456789ABCDEFGHJKLMNOPQRSTUVWXYZ";
                        $alp = strlen($codeAlphabet) - 1;
                        for ($i=0; $i < 5; $i++) {
                            $token .= $codeAlphabet[mt_rand(0, $alp)];
                        }
                        $kode_member = 'M'.$token;
                        ?>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Kode</label>
                            <input type="text" class="form-control form-control-sm" value="<?=$kode_member?>" name="kode_member" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Nama</label>
                            <input type="text" class="form-control form-control-sm" name="nama" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                            <select class="form-control form-control-sm" name="jk" required>
                                <option value="">Pilih Type Member</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">HP</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">+62</span>
                                </div>
                                <input type="text" class="form-control form-control-sm" name="hp" maxlength="12" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1" required>
                            </div>
                        </div>
                        

                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Type</label>
                            <select class="form-control form-control-sm" name="type_member" required>
                                <option value="">Pilih Type Member</option>
                                <option value="1">Debit</option>
                                <option value="0">Kredit</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Saldo/Limit</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp</span>
                                </div>
                                <input type="number" class="form-control form-control-sm" name="saldo_limit" maxlength="9" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1" required>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Class</label>
                            <select class="form-control form-control-sm" name="kode_class" required>
                                <option value="">Pilih Class Member</option>
                                <?php 
                                $s=mysqli_query($conn,"SELECT * FROM `tb_class`");
                                while ($dd = mysqli_fetch_assoc($s)) {
                                ?>
                                <option value="<?=$dd['kode_class']?>"><?=$dd['nama_class']?></option>
                                <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Username</label>
                            <input type="text" class="form-control form-control-sm" name="username" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Password</label>
                            <input type="text" class="form-control form-control-sm" name="password" required>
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
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                <form method="POST" action="proses/member/p_update_member.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data member?')" enctype="multipart/form-data">
                    <div class="modal-header">
                    <h4 class="modal-title">Edit Data Kategori</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body row">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Kode</label>
                            <input type="text" class="form-control form-control-sm" name="kode_member" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Nama</label>
                            <input type="text" class="form-control form-control-sm" name="nama" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Jenis Kelamin</label>
                            <select class="form-control form-control-sm" name="jk" required>
                                <option value="">Pilih Type Member</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">HP</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">+62</span>
                                </div>
                                <input type="text" class="form-control form-control-sm" name="hp" maxlength="12" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1" required>
                            </div>
                        </div>
                        

                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Type</label>
                            <select class="form-control form-control-sm" name="type_member" required>
                                <option value="">Pilih Type Member</option>
                                <option value="1">Debit</option>
                                <option value="0">Kredit</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Saldo/Limit</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp</span>
                                </div>
                                <input type="text" class="form-control form-control-sm" name="saldo_limit" maxlength="6" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1" required>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleFormControlSelect1">Class</label>
                            <select class="form-control form-control-sm" name="kode_class" required>
                                <option value="">Pilih Class Member</option>
                                <?php 
                                $s=mysqli_query($conn,"SELECT * FROM `tb_class`");
                                while ($dd = mysqli_fetch_assoc($s)) {
                                ?>
                                <option value="<?=$dd['kode_class']?>"><?=$dd['nama_class']?></option>
                                <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Username</label>
                            <input type="text" class="form-control form-control-sm" name="username" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Password</label>
                            <input type="text" class="form-control form-control-sm" name="password">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin merubah password</small>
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
                modal.find("[name='kode_member']").val(button.data('kode_member'));
                modal.find("[name='nama']").val(button.data('nama'));
                modal.find("[name='jk']").val(button.data('jk'));
                modal.find("[name='hp']").val(button.data('hp'));
                modal.find("[name='username']").val(button.data('username'));
                modal.find("[name='type_member']").val(button.data('type_member'));
                modal.find("[name='kode_class']").val(button.data('kode_class'));
                modal.find("[name='saldo_limit']").val(button.data('saldo_limit'));
                // modal.find('#tgl_lahir').datepicker().on('show.bs.modal', function(event) {
                //     // prevent datepicker from firing bootstrap modal "show.bs.modal"
                //     event.stopPropagation();
                // });
                })

            </script>
            <div class="modal fade" id="modal-topup">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                <form method="POST" action="proses/member/p_topup_member.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update data member?')" enctype="multipart/form-data">
                    <div class="modal-header">
                    <h4 class="modal-title">Topup</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body row">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Kode</label>
                            <input type="text" class="form-control form-control-sm" name="kode_member" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Nama</label>
                            <input type="text" class="form-control form-control-sm" name="nama" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1">Saldo/Limit</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Rp</span>
                                </div>
                                <input type="text" class="form-control form-control-sm" name="saldo_limit" maxlength="7" onkeypress="return hanyaAngka(event)" aria-describedby="basic-addon1" readonly>
                            </div>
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
                modal.find("[name='kode_member']").val(button.data('kode_member'));
                modal.find("[name='nama']").val(button.data('nama'));
                modal.find("[name='saldo_limit']").val(button.data('saldo_limit'));
                // modal.find('#tgl_lahir').datepicker().on('show.bs.modal', function(event) {
                //     // prevent datepicker from firing bootstrap modal "show.bs.modal"
                //     event.stopPropagation();
                // });
                })

            </script>