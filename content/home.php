<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php
            $sdw=mysqli_query($conn,
            "SELECT * FROM tb_slide_dw
            ");
            $n=1;
            while($ddw=mysqli_fetch_assoc($sdw)){
              if($n++==1){
                $a = "active";
              }else{
                $a = "";
              }
          ?>
          <div class="carousel-item <?=$a?>">
            <img src="uploads/images/slide/<?=$ddw['img']?>" class="d-block w-100" alt="...">
          </div>
          <?php }?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2" data-aos="fade-up" data-aos-delay="400">
            <div class="swiper init-swiper">
              <script type="application/json" class="swiper-config">
                {
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": "auto",
                  "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                  },
                  "breakpoints": {
                    "320": {
                      "slidesPerView": 1,
                      "spaceBetween": 40
                    },
                    "1200": {
                      "slidesPerView": 1,
                      "spaceBetween": 1
                    }
                  }
                }
              </script>
              <div class="swiper-wrapper">
                <?php
                  $sst=mysqli_query($conn,
                  "SELECT a.* FROM tb_slide_tt a
                  ");
                  while($dst=mysqli_fetch_assoc($sst)){
                ?>
                <div class="swiper-slide">
                  <img src="uploads/images/slidett/<?=$dst['img']?>" alt="Image" class="img-fluid">
                </div>
                <?php }?>
                <!-- <div class="swiper-slide">
                  <img src="assets/img/tentang/taman pasuk kameloh 2.jpg" alt="Image" class="img-fluid">
                </div>
                <div class="swiper-slide">
                  <img src="assets/img/tentang/Tugu Soekarno 1.jpg" alt="Image" class="img-fluid">
                </div> -->
              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>
          <div class="col-lg-4 order-lg-1">
            <span class="section-subtitle" data-aos="fade-up">Welcome to Palangkaraya</span>
            <h1 class="mb-4" data-aos="fade-up">
              Tentang Wisata Palangkaraya
            </h1>
            <p data-aos="fade-up" style="text-align:justify;">
              <?php
                  $stt=mysqli_query($conn,
                  "SELECT a.* FROM tb_tentang a LIMIT 1
                  ");
                  $dtt=mysqli_fetch_assoc($stt);
                  echo $dtt['tentang'];
                ?>.
            </p>
            <!-- <p class="mt-5" data-aos="fade-up">
              <a href="#" class="btn btn-get-started">Get Started</a>
            </p> -->
          </div>
        </div>
      </div>
    </section><!-- /About Section -->
    <!-- Testimonials Section -->
    <section id="wisfav" class="section light-background" style="margin: 0;">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <!-- <p>Happy Customers</p> -->
        <h2>Rekomendasi Wisata Favorite</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" style="padding: 0 !important;">
        <div class="swiffy-slider slider-item-show5 slider-nav-square ">
          <ul class="slider-container">
                <?php
                  $swf=mysqli_query($conn,
                  "SELECT AVG(a.rating) rerata,b.* FROM `tb_rating` a 
                  LEFT JOIN tb_wisata b ON a.id_wisata = b.id_wisata
                  GROUP BY `id_wisata` ORDER BY AVG(a.rating) DESC
                  ");
                  while($dwf=mysqli_fetch_assoc($swf)){
                ?>


                <li>
                  <a  href="index.php?content=wisata-details&id=<?=$dwf['id_wisata']?>">
                                    <div class="card w-100 mt-2">
                                        <img src="uploads/images/wisata/<?=$dwf['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title text-center" style="font-size:15px;"><?=$dwf['judul']?></h5>
                                            <p style="font-size:10px;"><?=substr($dwf['deskripsi'],0,200)?></p>
                                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                            <div class="modal-footer">
                                              <p class="text-right w-100"  >
                                                  <div class="rating text-warning" style="text-align:justify !important;"><?=round($dwf['rerata']);?></div>
                                              </p>
                                            </div>

                                              

                                        </div>
                                    </div>
                  </a>
                </li>
                 
                <?php }?>
                </ul>

                <button type="button" class="slider-nav"></button>
                <button type="button" class="slider-nav slider-nav-next"></button>

                <div class="slider-indicators">
                    <button class="active"></button>
                    <button></button>
                    <button></button>
                </div>
        </div>
      </div>
    </section><!-- /Testimonials Section -->
    <!-- Testimonials Section -->
    <section id="kal_event" class="section" style="margin: 0;">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <!-- <p>Happy Customers</p> -->
        <h2>Kalender Event Palangka Raya</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" style="padding: 0 !important;">
        <div class="swiffy-slider slider-item-show3 slider-nav-square">
          <ul class="slider-container">
              <?php
                  $ske=mysqli_query($conn,
                  "SELECT a.* FROM tb_kalender_event a ORDER BY a.dari ASC
                  ");
                  while($dke=mysqli_fetch_assoc($ske)){
                ?>
                <li>
                  <a href="index.php?content=event-details&id=<?=$dke['id_kalender_event']?>">
                                    <div class="card w-100 mt-2">
                                        <img src="uploads/images/kalender_event/<?=$dke['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title text-center" style="font-size:15px;"><?=$dke['judul']?></h5>
                                            <p style="font-size:10px;"><?=substr($dke['deskripsi'],0,200)?></p>
                                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                            <div class="modal-footer">
                                              <p class="text-right"><?=newDateFormatback2($dke['dari'])?></p>
                                            </div>
                                        </div>
                                    </div>
                  </a>
                </li>


                <?php }?>
                </ul>

                <button type="button" class="slider-nav"></button>
                <button type="button" class="slider-nav slider-nav-next"></button>

                <div class="slider-indicators">
                    <button class="active"></button>
                    <button></button>
                    <button></button>
                </div>
          </div>
        </div>
      </div>
    </section><!-- /Testimonials Section -->
<!-- Faq Section -->
    <section id="faq" class="faq section">
      <!-- Section Title -->
      <div class="container section-title">
        <h2>Peraturan Berwisata</h2>
      </div><!-- End Section Title -->

      <div class="container" >
        <div class="accordion" id="accordionExample">
        <?php
                  $sr=mysqli_query($conn,
                  "SELECT a.* FROM tb_rules a ORDER BY a.number ASC
                  ");
                  while($dr=mysqli_fetch_assoc($sr)){
                ?>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Rules #<?=$dr['number']?>
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <?=$dr['rules']?>
              </div>
            </div>
          </div>
          <?php }?>
        </div>
      </div>
      </div>
    </section><!-- /Faq Section -->