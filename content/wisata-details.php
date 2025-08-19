<?php 
$sql = mysqli_query($conn,"
SELECT a.*
FROM tb_wisata a
WHERE a.id_wisata=$_GET[id]");
$data= mysqli_fetch_array($sql);
?>
    <!-- Ulasanals Section -->
    <section id="wisfav" class="section light-background" style="margin: 0;">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <!-- <p>Happy Customers</p> -->
            <h1>WISATA</h1>
        </div><!-- End Section Title -->

        <div class="container px-xs-3" data-aos="fade-up" style="padding: 0 !important;">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card w-100">
                        <img src="uploads/images/wisata/<?=$data['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 50vh;object-fit: cover;">
                        <div class="card-body">
                            <h4 class=" text-center"><?=$data['judul']?></h4>
                            <p class="card-text"><?=$data['deskripsi']?></p>
                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                             <?php
                            $se=mysqli_query($conn,
                            "SELECT AVG(a.rating) rerata,COUNT(a.rating) jml
                            FROM tb_rating a
                            WHERE a.id_wisata = '$_GET[id]'
                            ");
                            $de=mysqli_fetch_assoc($se);
                                ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Kategori:<?php 
                                        if($data['kategori_wisata']=='0'){
                                            echo " Wisata Alam";
                                        }elseif($data['kategori_wisata']=='1'){
                                            echo " Wisata Kuliner";
                                        }else{
                                            echo " Wisata Sejarah";
                                        }
                                        ?></strong>
                                    </div>
                                    <div class="col-md-6">
                                        <table style="width: auto;float: right;">
                                            <tr>
                                                <td>Rating rata-rata :</td><td><div class="rating text-warning"><?=round($de['rerata']);?></div> </td><td><span>(<?=$de['jml']?> Rating)</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                


                        </div>
                    </div>
                    <div class="card my-3">
                        <div class="card-header"><h5>Rating & Ulasan</h5></div>
                        <div class="card-body">
                        <?php 
                            $st = mysqli_query($conn,
                                "SELECT a.*
                                FROM tb_rating a
                                WHERE a.id_wisata = '$_GET[id]'
                                ");
                                $nt=1;
                                while ($dt= mysqli_fetch_array($st)) {
                            ?>
                            <div class="card my-2">
                                <div class="card-body text-right" style="padding-bottom:0 !important;">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <strong><?=$dt['email'];?></strong>
                                        </div> 
                                        <div class="col-md-5"  style="text-align:right !important;">
                                            <div class="rating text-warning"><?=$dt['rating'];?></div>
                                        </div> 
                                    </div> 
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="my-1"><?=$dt['ulasan'];?></p>
                                        </div> 
                                    </div> 
                                    <div class="row">
                                        <div class="col-md-12" style="text-align:right !important;">
                                            <small class="text-muted"><?=newDateTime($dt['created_at'])?></small>
                                        </div> 
                                    </div> 
                                </div>
                            </div>
                            <?php }?>
                            <?php 
                            
                            $sss=mysqli_query($conn,
                            "SELECT a.*
                            FROM tb_rating a
                            WHERE a.id_wisata = '$_GET[id]' AND a.ip='$ip'
                            ");
                            $c=mysqli_num_rows($sss);
                            if($c==0){
                            ?>
                            <div class="card my-4">
                                <div class="card-body">
                                    <h5 class="text-center">Beri Rating & Ulasan</h5>
                                    <form action="proses/rating/add_rating.php?id_wisata=<?=$_GET['id']?>" method="post" onsubmit = "if (! confirm('Apakah anda yakin akan memberi rating dan ulasan?')) { return false; }">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Email</label>
                                            <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" required>
                                            <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
                                        </div>
                                        <div class="form-group my-3">
                                            <label for="exampleFormControlTextarea1">Ulasan</label>
                                            <textarea class="form-control" name="ulasan" id="exampleFormControlTextarea1" rows="3" required></textarea>
                                        </div>
                                        <div class="form-group my-3">
                                            <label for="exampleFormControlTextarea1">Rating</label>
                                            <p class="text-right">
                                                <input type="number" name="rating" id="rating" class="rating text-warning" style="font-size:100px !important;" required/>
                                            </p>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary btn-block w-100" style="color:#fff;">
                                            Kirim Ulasan dan Rating
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php 
                            }else{
                                ?>
                            <div class="alert alert-info text-center" role="alert">
                            Anda sudah memberikan rating pada wisata ini</div>
                            <?php
                            }
                            ?>
                            
                        </div>
                    </div>
                    <h3 class="text-center mt-5">GALLERY WISATA</h3>
                    <div class="pictures">
                        <?php 
                        $sg = mysqli_query($conn,
                            "SELECT a.*
                            FROM tb_gallery_wisata a
                            WHERE a.id_wisata = '$_GET[id]'
                            ORDER BY rand()
                            ");
                            $no=1;
                            while ($dg= mysqli_fetch_array($sg)) {
                        ?>
                        <img src="uploads/images/gallery/<?=$dg['img']?>" alt="" />
                        <?php }?>
                        
                    </div>
                    <div class="py-5" >
                        <br><br><br>
                        <h3 class="text-center"  style="margin-top:150px !important;">REKOMENDASI KEGIATAN YANG BISA DILAKUKAN</h3>


                        <div class="swiffy-slider slider-item-show4 slider-nav-square ">
                            <ul class="slider-container">
                                <?php 
                                $sk = mysqli_query($conn,
                                    "SELECT a.*
                                    FROM tb_rekomen_kegiatan_wisata a
                                    WHERE a.id_wisata = '$_GET[id]'
                                    ORDER BY rand()
                                    ");
                                    $no=1;
                                    while ($d= mysqli_fetch_array($sk)) {
                                        ?>
                                <li>
                                    <div class="card w-100 mt-2">
                                        <img src="uploads/images/rekomendasi_kegiatan/<?=$d['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title text-center" style="font-size:15px;"><?=$d['judul']?></h5>
                                            <p style="font-size:10px;"><?=$d['kegiatan']?></p>
                                            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                    </div>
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
                <div class="col-md-4">
                    <h3 class="text-center">LOKASI</h3>
                    <iframe src="<?=$data['maps']?>"  height="450" style="border:0;width:100%" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <!-- Ulasanals Section -->
                    <section id="wisfav" class="section light-background" style="margin: 0;">
                        <!-- Section Title -->
                        <h3 class="text-center">FASILITAS</h3>
                        <div class="container" data-aos="fade-up" style="padding: 0 !important;">
                            <div class="row justify-content-center">
                                <?php 
                                $s = mysqli_query($conn,
                                    "SELECT a.*
                                    FROM tb_fasilitas_wisata a
                                    WHERE a.id_wisata = '$_GET[id]'
                                    ORDER BY rand()
                                    ");
                                    $no=1;
                                    while ($d= mysqli_fetch_array($s)) {
                                        ?>
                                <div class="col-lg-6 col-sm-4  px-2">
                                        <div class="card w-100 mt-2">
                                            <img src="uploads/images/fasilitas/<?=$d['img']?>" class="card-img-top" alt="..." style="display: block;width: 100%;height: 15vh;object-fit: cover;">
                                            <div class="card-body">
                                                <h5 class="card-title text-center" style="font-size:15px;"><?=$d['fasilitas']?></h5>
                                                <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                            </div>
                                        </div>
                                </div>
                                <?php }?>
                            </div>
                    </section><!-- /Ulasanals Section -->
                </div>
                
            </div>
        </div>
    </section><!-- /Ulasanals Section -->


	

    
	<script>
		// waiting for loading page
		$(window).on('load', function(){
			$('.pictures').tjGallery();
		})
    </script>