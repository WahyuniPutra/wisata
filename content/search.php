
    <!-- Testimonials Section -->
    <section id="wisfav" class="section light-background" style="margin: 0;">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <!-- <p>Happy Customers</p> -->
        <h1>Cari Wisata : <?=$_GET['key']?></h1>
      </div><!-- End Section Title -->

      <div class="container px-xs-3" data-aos="fade-up" style="padding: 0 !important;">
        <div class="row justify-content-center">
        <?php
                $batas = 12;
                $halaman = isset($_GET['halaman'])?(int)$_GET['halaman'] : 1;
                $halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;  

                $previous = $halaman - 1;
                $next = $halaman + 1;

                $d = mysqli_query($conn,"
                SELECT a.*
                FROM tb_wisata a
                WHERE a.judul LIKE '%$_GET[key]%' OR  a.deskripsi LIKE '%$_GET[key]%'
                ORDER BY a.created_at DESC");
                $jumlah_data = mysqli_num_rows($d);
                $total_halaman = ceil($jumlah_data / $batas);

                $sql = mysqli_query($conn,"
                SELECT a.*
                FROM tb_wisata a
                WHERE a.judul LIKE '%$_GET[key]%' OR  a.deskripsi LIKE '%$_GET[key]%'
                ORDER BY a.created_at DESC 
                LIMIT $halaman_awal, $batas");
                $nomor = $halaman_awal+1;
                $no=1;
                while ($data= mysqli_fetch_array($sql)) {
                ?>
            <div class="col-lg-3 col-sm-6 p-2">
                <a href="index.php?content=wisata-details&id=<?=$data['id_wisata']?>">
                    <div class="card w-100">
                        <img src="uploads/images/wisata/<?=$data['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 24vh;object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center"><?=$data['judul']?></h5>
                            <p class="card-text"><?=substr($data['deskripsi'],0,200)?>...</p>
                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                            <div class="modal-footer">
                                <p class="text-right">
                                    <?php 
                                    if($data['kategori_wisata']=="0"){
                                        echo "Wisata Alam";
                                    }elseif($data['kategori_wisata']=="1"){
                                        echo "Wisata Kuliner";
                                    }else{
                                        echo "Wisata Sejarah";
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php
            }
            ?>
            
        </div>
        <nav>
                  <ul class="pagination justify-content-center">
                    <li class="page-item <?=$halaman==1?'disabled':''?>">
                        <a class="page-link" href="index.php?content=alam&halaman=<?php echo $halaman-1 ?>" class="page-link" >Sebelumnya</a>
                      </li>
                      <li class="page-item <?=$halaman==1?'disabled':''?>">
                       <a class="page-link " href="index.php?content=alam&halaman=1">Awal</a>
                      </li>
                      <?php 
                      for($x=1;$x<=$total_halaman;$x++){
                        if($x<$halaman-2 OR $x>$halaman+2){
                          $dsp = "d-none";
                        }else{
                          $dsp = "";
                        }
                        if($x==$halaman){
                          $act="active";
                          $dsb="disabled";
                        }else{
                          $act="";
                          $dsb="";
                        }
                      ?> 
                      <li class="page-item <?=$dsp?> <?=$act?>" ><a class="page-link" href="index.php?content=alam&halaman=<?php echo $x ?>"><?php echo $x; ?></a></li>
                      <?php
                      }
                      ?>     
                      <li class="page-item <?=$halaman==$total_halaman?'d-none':''?>">
                       <a class="page-link" href="index.php?content=alam&halaman=<?=$total_halaman?>">Akhir</a>
                      </li>   
                      <li class="page-item <?=$halaman==$total_halaman?'disabled':''?>">
                        <a class="page-link " href="index.php?content=alam&halaman=<?php echo $halaman+1 ?>" class="page-link" >Selanjutnya</a>
                      </li>
                  </ul>
              </nav>
    </section><!-- /Testimonials Section -->
  
    <!-- Testimonials Section -->
    <section id="wisfav" class="section light-background" style="margin: 0;">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <!-- <p>Happy Customers</p> -->
        <h2>Rekomendasi Wisata</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" style="padding: 0 !important;">
        <div class="row justify-content-center">
            <?php 
            $s = mysqli_query($conn,
                "SELECT a.*
                FROM tb_wisata a
                ORDER BY rand()
                LIMIT 5
                ");
                $no=1;
                while ($d= mysqli_fetch_array($s)) {
                    ?>
            <div class="col-lg-2 col-sm-3  px-2">
                <a href="">
                    <div class="card w-100 mt-2">
                        <img src="uploads/images/wisata/<?=$d['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center" style="font-size:15px;"><?=$d['judul']?></h5>
                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                        </div>
                    </div>
                </a>
            </div>
            <?php }?>
        </div>
    </section><!-- /Testimonials Section -->