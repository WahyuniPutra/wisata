<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
      <img src="../assets/img/logo.jpeg" alt="PPOB | ITEDO" class="brand-image">
      
      <span class="brand-text " style="font-size: 25px;">EXPLORE</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <!-- <div class="image">
          <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div> -->
        <!-- <div class="info ml-2">
          <h3 class="text-light"><i class="fas fa-wallet"></i> <small> Rp</small><span id="saldo"></span></h3>
        </div> -->
        <marquee style="color:#fff;">Selamat Datang</marquee>
      </div>

      <!-- SidebarSearch Form -->
      <!-- <div class="form-inline mt-2">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> -->
 
      <!-- Sidebar Menu -->
      <nav class=" mt-2">
        <ul class="nav nav-child-indent nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="?menu=home&content=home" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Beranda
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?menu=wisata&content=data_wisata" class="nav-link">
              <i class="nav-icon fas fa-plane-departure"></i>
              <p>
                Wisata
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?menu=kalender_event&content=data_kalender_event" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Kalender Event
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?menu=rules&content=data_rules" class="nav-link">
              <i class="nav-icon fas fa-tasks"></i>
              <p>
                Rules Wisata
              </p>
            </a>
          </li>
          <!-- <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-dollar-sign"></i>
              <p>
                Topup
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="?menu=topup&content=tiket_topup" class="nav-link">
                  <i class="fas fa-receipt nav-icon"></i>
                  <p>Tiket Topup</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="?menu=member&content=data_member" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Member
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-boxes"></i>
              <p>
                Produk
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="?menu=produk&content=data_pulsa" class="nav-link">
                  <i class="fas fa-phone nav-icon"></i>
                  <p>Pulsa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?menu=produk&content=data_data" class="nav-link">
                  <i class="fas fa-wifi nav-icon"></i>
                  <p>Data</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?menu=produk&content=data_tlpsms" class="nav-link">
                  <i class="fas fa-comments-dollar nav-icon"></i>
                  <p>Tlp & SMS</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?menu=produk&content=data_masaaktif" class="nav-link">
                  <i class="fas fa-hourglass-half nav-icon"></i>
                  <p>Masa Aktif</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?menu=produk&content=data_listrik" class="nav-link">
                  <i class="far fa-lightbulb nav-icon"></i>
                  <p>Listrik</p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-hand-holding-usd"></i>
              <p>
                Tagihan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="?menu=tagihan&content=data_tagihan" class="nav-link">
                  <i class="fas fa-file-invoice nav-icon"></i>
                  <p>Data Tagihan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="?menu=tagihan&content=tagihan_dibayar" class="nav-link">
                  <i class="fas fa-donate nav-icon"></i>
                  <p>Tagihan Dibayar</p>
                </a>
              </li>
            </ul>
          </li> -->
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <script>
    function getSaldo(){
      $.ajax({ 
            url:  '../parsing/ambil_saldo.php',
            type: "post",
            // data:{kode_member:button.data('kode_member')},
            dataType: "text",
            async : 'false',
            success: function(saldo)
            {
              $("#saldo").html(saldo);
            }
      })
    }
    setInterval(function() {getSaldo();}, 2000);
    
  </script>