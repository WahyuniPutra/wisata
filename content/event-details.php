<?php 
$sql = mysqli_query($conn,"
SELECT a.*
FROM tb_kalender_event a
WHERE a.id_kalender_event=$_GET[id]");
$data= mysqli_fetch_array($sql);
?>
    <!-- Testimonials Section -->
    <section id="wisfav" class="section light-background" style="margin: 0;">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <!-- <p>Happy Customers</p> -->
            <h1>EVENT</h1>
        </div><!-- End Section Title -->

        <div class="container px-xs-3" data-aos="fade-up" style="padding: 0 !important;">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card w-100">
                        <img src="uploads/images/kalender_event/<?=$data['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 50vh;object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center"><?=$data['judul']?></h5>
                            <p class="card-text"><?=$data['deskripsi']?></p>
                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                             <?php 
                             if($data['dari']==$data['sampai']){
                                echo newDateFormatback2($data['dari']);
                             }else{
                                echo newDateFormatback2($data['dari']).' s/d '.newDateFormatback2($data['sampai']);
                             }
                             ?>
                        </div>
                    </div>




                </div>
                <div class="col-md-4">
                    <h3 class="text-center">LOKASI</h3>
                    <iframe src="<?=$data['maps']?>"  height="450" style="border:0;width:100%" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <!-- Testimonials Section -->
                    <section id="wisfav" class="section light-background" style="margin: 0;">
                        <!-- Section Title -->
                        <h3 class="text-center">EVENT LAINNYA</h3>
                        <div class="container" data-aos="fade-up" style="padding: 0 !important;">
                            <div class="row">
                                <?php 
                                $s = mysqli_query($conn,
                                    "SELECT a.* FROM tb_kalender_event a ORDER BY a.dari ASC
                                    ");
                                    $no=1;
                                    while ($d= mysqli_fetch_array($s)) {
                                        ?>
                                <div class="col-lg-6 col-sm-4  px-2">
                                        <div class="card w-100 mt-2">
                                            <img src="uploads/images/kalender_event/<?=$d['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                                            <div class="card-body">
                                                <h5 class="card-title text-center" style="font-size:15px;"><?=$d['judul']?></h5>
                                                <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                            </div>
                                        </div>
                                </div>
                                <?php }?>
                            </div>
                    </section><!-- /Testimonials Section -->
                </div>
                
            </div>
        </div>
    </section><!-- /Testimonials Section -->
  
    


	

    
	<script>
		// waiting for loading page
		$(window).on('load', function(){
			$('.pictures').tjGallery();
		})
    </script>