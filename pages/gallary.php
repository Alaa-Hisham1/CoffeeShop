<?php
// include config
require_once __DIR__ .'/../includes/config.php';

// Include header
require_once __DIR__.'/../includes/header.php';
?>

<div class="light-box d-none">
        <div class="choosen-img">
            <i class="fa-solid fa-xmark"></i>
            <!-- <img src="image/alexandru-stavrica.jpg" alt=""> -->
        </div>
        <div class="arrow">
            <i class="fa-solid fa-arrow-left left"></i>
            <i class="fa-solid fa-arrow-right right"></i>
        </div>
    </div>
    <div class="head">
        <h1>Gallery</h1>
        <p>Awesome gallery showcasing our artisan bakings.</p>
    </div>
    <div class="gallary pb-5">
        <div class="container ">
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/1.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            </div>
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo ">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/2.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            </div>
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/3.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            </div>
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/4.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            
            </div>
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/5.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            </div>
            <div class="item sm-100 m-50 lg-33 ">
                <div class="photo">
                <i class="fa-solid fa-magnifying-glass"></i>
                <img src="<?= ASSETS ?>images/6.jpg" alt="">
                </div>
                <div class="txt">
                    <h4 class="text-center">Price : 20$</h4>
                </div>
            </div>
        </div>
        
    </div>
    

    <?php
// Include footer
require_once __DIR__.'/../includes/footer.php';
?>