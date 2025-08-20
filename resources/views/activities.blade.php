@extends('templates.main')
@section('title')
Activities | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<style>

</style>
@endsection
@section('body')
<x-header />

<section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/activitymb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/activity.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section>
<section class="second-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-7 py-5">
                <h1 data-aos="fade-right">The Fun Never Stops!</h1>
                <p class="pt-2" data-aos="fade-left">Looking for things to do with kids or friends? You've just landed at the ultimate fun
                    zone. Explore a variety of adrenaline-pumping, joy-sparking indoor activities for all ages!
                </p>
            </div>
        </div>
    </div>
</section>
<section class="main-activities py-5">
    <div class="container bg-green">
        <div class="row row-ct">
            <div class="col-12 order-2 order-md-1 col-md-4 d-flex align-items-center justify-content-start">
                <div class="main pe-md-5" data-aos="fade-right">
                    <h2>Trampoline Arena</h2>
                    <p>Our trampoline park is a gravity-defying wonderland where kids (and kids-at-heart!) can bounce,
                        flip, and fly across a sea of trampolines.
                    </p>
                </div>
            </div>
            <div class="col-12 col-md-4 order-1 order-md-2">
                <img src="/assets/imgs/activities/1.webp" class="img-activity" alt="Trampoline Arena" width="100%">
            </div>
            <div
                class="col-12 order-3 order-md-3 col-md-4 d-flex align-items-center justify-content-start position-relative">
                <img src="/assets/imgs/activities/kiddie-ride.png" class="img-kiddie-ride" alt="Trampoline Arena"
                    width="100%">
                <img src="/assets/imgs/activities/drum.png" class="img-drum" alt="drum" width="100%">
            </div>
        </div>
        <div class="row row-ct">
            <div class="col-12 col-md-4">
                <img src="/assets/imgs/activities/arcade-games.png" class="img-arcade-games" alt="Arcade Games"
                    width="100%" id="movinggame">
            </div>
            <div class="col-12 col-md-4">
                <img src="/assets/imgs/activities/2.webp" class="img-activity" alt="Arcade Games" width="100%">
            </div>
            <div class="col-12 col-md-4 d-flex align-items-center justify-content-start">
                <div class="main ps-md-5" data-aos="fade-left">
                    <h2>Arcade Games</h2>
                    <p>Challenge your squad with our collection of classic and modern arcade games, from racing to
                        shooting, claw machines to dance-offs.</p>
                </div>
            </div>

        </div>
        <div class="row row-ct">
            <div class="col-12 col-md-4 order-2 order-md-1 d-flex align-items-center justify-content-start">
                <div class="main pe-md-5" data-aos="fade-right">
                    <h2>Soft Play Area</h2>
                    <p>Perfect for toddlers and little adventurers, our soft play area is a colorful zone filled with
                        slides, tunnels, ball pits, and giggles. Clean, cushioned, and completely toddler-friendly!</p>
                </div>
            </div>
            <div class="col-12 order-1 order-md-2 col-md-4">
                <img src="/assets/imgs/activities/3.webp" class="img-activity" alt="Soft Play Area" width="100%">
            </div>
            <div class="col-12 order-3 order-md-3 col-md-4"></div>
        </div>
        <div class="row row-ct">
            <div class="col-12 col-md-4 rr-1">
                <img src="/assets/imgs/activities/vr-exp.png" class="img-arcade-games" alt="VR Experience Zone"
                    width="100%" id="vrmoving">
            </div>
            <div class="col-12 col-md-4 rr-1">
                <img src="/assets/imgs/activities/4.webp" class="img-activity" alt="VR Experience Zone" width="100%">
            </div>
            <div class="col-12 col-md-4 d-flex align-items-center justify-content-start rr-1">
                <div class="main ps-md-5" data-aos="fade-left">
                    <h2>VR Experience Zone</h2>
                    <p>From spooky adventures to space rides, our virtual reality chairs are your ticket to immersive,
                        mind-bending fun - no passport needed.</p>
                </div>
            </div>
        </div>

        <div class="row row-ct row-ct-last">
            <div class="col-12 col-md-4 order-2 order-md-1 d-flex align-items-center justify-content-start rr-1">
                <div class="main pe-md-5" data-aos="fade-right">
                    <h2>Zipline Roller Coaster</h2>
                    <p>Strap in and scream it out on our thrilling indoor zipline roller coaster. It’s fast, fun, and
                        totally Instagram-worthy!</p>
                </div>
            </div>
            <div class="col-12 col-md-4 order-1 order-md-2">
                <img src="/assets/imgs/activities/5.webp" class="img-activity" alt="Zipline Roller Coaster"
                    width="100%">
            </div>
            <div class="col-12 col-md-4 order-3 order-md-3"></div>
        </div>

        <img src="/assets/imgs/activities/ranbo.png" class="img-ranbo" alt="ranbo" width="100%">

    </div>
</section>
<br><br><br><br>

<!-- <script>
    let count = 0;
let lastScrollY = window.scrollY;

window.addEventListener("scroll", () => {
    var scrolledPx = Math.round(window.scrollY);
    var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    var topheight=0;
    var leftins=0;
    var degreeins=0;
    var left=800;
    if(scrolledPx < 1037){
       topheight= scrolledPx*0.09;
       leftins= scrolledPx*0.1;
       degreeins= scrolledPx*0.3;
       leftins=left+leftins;
       document.querySelector(".main-activities .img-kiddie-ride").style.display="none";
    }

    if(scrolledPx > 1037){
        document.querySelector(".main-activities .img-kiddie-ride").style.display="block";
        topheight=119.42;
        degreeins=370.4;
        leftins=scrolledPx-168.2;
        document.querySelector(".main-activities .img-kiddie-ride").style.left=leftins + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.top=topheight + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.transform = "rotate(" + degreeins + "deg)";
    
    }

    if(scrolledPx > 1078){
        degreeins=370.4;
        degreeins= scrolledPx-716.6;
        document.querySelector(".main-activities .img-kiddie-ride").style.left=leftins + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.top=topheight + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.transform = "rotate(" + degreeins + "deg)";
    
    }
    
    if(scrolledPx > 1078){
        topheight=119.42;
        topheight= scrolledPx-928;
        document.querySelector(".main-activities .img-kiddie-ride").style.left=leftins + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.top=topheight + "px";
        document.querySelector(".main-activities .img-kiddie-ride").style.transform = "rotate(" + degreeins + "deg)";
    
    }

      
    console.log(scrolledPx);
    console.log(maxScroll);
    
});



</script> -->


<x-footer />
@endsection