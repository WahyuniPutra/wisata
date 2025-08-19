
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button" data-enable-remember="true"><i class="fas fa-bars"></i></a>
    </li>
    <!-- <li class="nav-item d-none d-sm-inline-block">
      <h3>Users</h3>
    </li> -->
    <!-- <li class="nav-item d-none d-sm-inline-block">
      <a href="index3.html" class="nav-link">Home</a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="#" class="nav-link">Contact</a>
    </li> -->
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">



    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>
      <!-- <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li> -->
      <li class="nav-item dropdown <?=$profile?>">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-user"></i>
          <!-- <span class="badge badge-warning navbar-badge">15</span> -->
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-header">Profile</span>
          <div class="dropdown-divider"></div>
          <p class="dropdown-item">
            <i class="fas fa-address-card mr-2"></i> Username
            <span class="float-right text-muted text-sm"><?=$_SESSION['data_admin']['username']?></span>
          </p>
          <div class="dropdown-divider"></div>
          <a href="javascript:void(0)" class="dropdown-item dropdown-footer" data-toggle="modal" data-target="#exampleModal">Ganti Usernam & Password</a>
        </div>
      </li>
      <li class="nav-item <?=$logout?>">
        <a class="nav-link" href="proses/auth/p_logout.php" role="button" onclick="return confirm('Apakah anda yakin ingin keluar?')">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Modal Profile -->
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form method="POST" action="proses/profile/p_update_profile.php" target="_SELF" onSubmit="return confirm('Apakah anda yakin akan meng-update profile?')" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Ganti Usernam & Password</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Username</label>
              <input type="hidden" name="id_admin" value="<?=$_SESSION['data_admin']['id_admin']?>">
              <input type="text" class="form-control form-control-sm" value="<?=$_SESSION['data_admin']['username']?>" id="username" name="username" >
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Password</label>
              <input type="text" class="form-control form-control-sm" value="<?=$_SESSION['data_admin']['password']?>" id="password" name="password">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <!-- <a href="javascript:void(0)" type="button" class="btn btn-primary" id="edit"><i class="fa fa-edit"></i> Edit</a>
            <a href="javascript:void(0)" class="btn btn-danger d-none" id="batal"><i class="fa fa-window-close"></i> Batal</a> -->
            <button type="submit" class="btn btn-primary" id="save"><i class="fa fa-save"></i> Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>