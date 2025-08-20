@extends('templates.main')
@section('title')
Home | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/home.css" />
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<link rel="stylesheet" type="text/css" href="/assets/slick/slick/slick.css" />
<link rel="stylesheet" type="text/css" href="/assets/slick/slick/slick-theme.css" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="/assets/slick/slick/slick.min.js"></script>

<style></style>

@endsection
@section('body')
<x-header />
<!-- <section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/4mb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/4.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section> -->

<section class="first-section">
    <div class="hero-section">
        <div class="video-wrapper" id="player">
            <video style="width:100%; height:auto;" muted autoplay loop playsinline>
                <source src="https://ucarecdn.com/36cf3517-741e-49b5-9c5c-cf3564f146bf/" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>

</section>

<section class="second-section">
    <div class="container-fluid py-5">

        <div class="row justify-content-center align-items-center mb-4 pt-5">
            <div class="col-6 col-md-6 col-xl-4 text-center order-2 order-md-2 order-xl-1">
                <img src="/assets/imgs/speaker.webp" alt="Bg" class="bg-top" width="80%">
                <img src="/assets/imgs/2.png" alt="Happy Child" class="tilted-img" width="80%" data-aos="fade-right">
            </div>
            <div class="col-12 col-md-12 col-xl-4 mb-md-3 order-1 order-md-1 order-xl-2">
                <p class="subheading" data-aos="fade-top">Welcome to Jumpoline</p>
                <h1 class="highlight" data-aos="fade-right">The Ultimate Indoor Amusement Park in Town!</h1>
                <p data-aos="fade-left">Whether you're a kid, teen, or adult, we promise unlimited fun, energy, and
                    excitement with our trampoline arena, arcade games, VR experiences, zipline roller coaster, and soft
                    play zones. Looking for the perfect birthday party venue or a fun family weekend plan? Jumpoline has
                    something for everyone.</p>
                <a href="{{route('activities')}}" class="btn btn-visit book-now" data-aos="fade-bottom">Visit Us
                    Today!</a>
            </div>
            <div class="col-6 col-md-6 col-xl-4 text-center order-3 order-md-3 order-xl-3">
                <img src="/assets/imgs/1.png" alt="Child Playing" class="tilted-img tilted-img-right" width="80%"
                    data-aos="fade-left">
                <img src="/assets/imgs/speaker.webp" alt="Bg" class="bg-down" width="80%">
            </div>
        </div>
        <div class="container">
            <div class="row stats">
                <div class="col-3 col-md-3 mb-4">
                    <h3>600</h3>
                    <p>HAPPY<br>CLIENTS</p>
                </div>
                <div class="col-3 col-md-3 mb-4">
                    <h3>110</h3>
                    <p>MENU<br>ITEMS</p>
                </div>
                <div class="col-3 col-md-3 mb-4">
                    <h3>550</h3>
                    <p>BIRTHDAY<br>PARTIES</p>
                </div>
                <div class="col-3 col-md-3 mb-4">
                    <h3>10000</h3>
                    <p>SMILES<br>CAPTURED</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="third-section">
    <h2 class="text-center py-3" data-aos="fade-right">Things To Do</h2>
    <div class="container-fluid p-0">
        <div class="panel-container" id="panelContainer">
            <div class="hover-panel active">
                <img src="/assets/imgs/activities/1.webp" alt="Trampoline Arena">
                <div class="hover-content">
                    <h3>Trampoline Arena</h3>
                    <p>Bounce, flip, and fly in our multi-level trampoline park!</p>
                </div>
            </div>

            <div class="hover-panel">
                <img src="/assets/imgs/activities/2.webp" alt="Arcade Games">
                <div class="hover-content">
                    <h3>Arcade Games</h3>
                    <p>Enjoy modern arcade machines, racing games, shooting, and more!</p>
                </div>
            </div>

            <div class="hover-panel">
                <img src="/assets/imgs/activities/3.webp" alt="Soft Play Area">
                <div class="hover-content">
                    <h3>Soft Play Area</h3>
                    <p>Safe and colorful soft play paradise for toddlers and younger kids!</p>
                </div>
            </div>

            <div class="hover-panel">
                <img src="/assets/imgs/activities/4.webp" alt="VR Chairs">
                <div class="hover-content">
                    <h3>VR Chairs</h3>
                    <p>Strap in and experience the thrill of virtual reality!</p>
                </div>
            </div>

            <div class="hover-panel">
                <img src="/assets/imgs/activities/5.webp" alt="Zipline Coaster">
                <div class="hover-content">
                    <h3>Zipline Roller Coaster</h3>
                    <p>Our indoor zipline coaster brings heart-racing fun in a safe, secure way!</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    const panels = document.querySelectorAll('.hover-panel');

    panels.forEach(panel => {
        panel.addEventListener('mouseenter', () => {
            panels.forEach(p => p.classList.remove('active'));
            panel.classList.add('active');
        });
    });
    </script>

</section>

<section class="fourth-section py-5">
    <div class="container my-0 my-md-5">
        <div class="party-section row align-items-center">

            <div class="col-12 col-md-12 col-xl-6 mb-4 mb-lg-0 order-2 order-md-2 order-xl-1 mt-md-4">
                <h2 data-aos="fade-right">Birthday Parties & Events</h2>
                <p class="mt-3 pe-0 pe-md-5" data-aos="fade-left">
                    Looking for the <strong>best birthday party venue</strong>? Jumpoline offers curated party packages
                    with customized
                    themes, decorations, food, and exclusive access to the play zones. Whether it’s a birthday bash,
                    school trip, or family celebration, we’ve got it covered.
                </p>
                <p class="mt-2 mb-0">Call now to plan the party your child will never forget!</p>

                <div class="row mt-4" data-aos="fade-right">
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Quality Food</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Decoration</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Arrangements</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Lighting</div>
                </div>

                <hr class="my-4">
                <div class="d-flex flex-wrap gap-3 text">
                    <button class="party-button" onclick="window.location='{{route('ticketbooking')}}'">Book
                        Now</button>
                    <span class="align-self-center text-primary fw-bold phone-number"><a href="tel:+919025002400">+91
                            90250 02400</a></span>
                </div>
            </div>

            <div class="col-12 col-md-12 col-xl-6 party-images order-1 order-md-1 order-xl-2">
                <img src="/assets/imgs/others/1.webp" width="100%" alt="Party Image 1" class="first"
                    data-aos="fade-right">
                <img src="/assets/imgs/others/2.webp" width="100%" alt="Party Image 2" class="second"
                    data-aos="fade-left">
            </div>

        </div>
    </div>
</section>

<section class="fourth-section fifth-section py-5">
    <div class="container my-md-5">
        <div class="party-section row align-items-center">

            <div class="col-12 col-md-12 col-xl-6 mb-4 mb-lg-0 order-2 order-md-2 ps-xl-5">
                <h2 data-aos="fade-right">Café & Lounge</h2>
                <p class="mt-3 pe-0 pe-md-5" data-aos="fade-left">
                    Take a break from the fun and grab a bite at Jumpoline Café. From kids’ favorites like fries and
                    pizzas to refreshing beverages and shakes, there’s something for every appetite. Parents can relax
                    in the dining area while kids play safely nearby.
                </p>

                <div class="row mt-4" data-aos="fade-right">
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Quality Food</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Decoration</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Arrangements</div>
                    <div class="col-6 party-feature"><i class="fas fa-check-circle"></i> Lighting</div>
                </div>

                <hr class="my-4">
                <div class="d-flex flex-wrap gap-3 text">
                    <button class="party-button" onclick="window.location='{{route('ticketbooking')}}'">Book
                        Now</button>
                    <span class="align-self-center text-primary fw-bold phone-number"><a href="tel:+919025002400">+91
                            90250 02400</a></span>
                </div>
            </div>

            <div class="col-12 col-md-12 col-xl-6 party-images order-1 order-md-1">
                <img src="/assets/imgs/others/3.jpg" width="100%" alt="Party Image 1" class="first"
                    data-aos="fade-left">
                <img src="/assets/imgs/others/4.png" width="100%" alt="Party Image 2" class="second"
                    data-aos="fade-right">
                <img src="/assets/imgs/others/ring.png" width="100%" alt="Party Image 2" class="third">
            </div>

        </div>
    </div>
</section>


<h2 class="text-center py-3" data-aos="fade-right">Book Tickets</h2>
<section class="book-ticket py-5">
    <div class="container">

        <h2 class="text-center py-3 text-white mb-3" data-aos="fade-left">Trampoline & Soft Play</h2>
        <div class="row mb-3 trampoline-row">
            <div class="col-2 col-md-2 col-rr">
                <table>
                    <tr>
                        <th>Days</th>
                    </tr>
                    <tr>
                        <td><br></td>
                    </tr>
                    <tr>
                        <td>Weekdays</td>
                    </tr>
                    <tr rowspan="2">
                        <td>Weekends/Special Days</td>
                    </tr>
                </table>
            </div>
            <div class="col-5 col-md-5">
                <table>
                    <tr>
                        <th colspan="4">Trampoline</th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr rowspan="2">
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>

                </table>
            </div>
            <div class="col-5 col-md-5 col-rr last-clms-0">
                <table>
                    <tr>
                        <th colspan="4">Soft Play</th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                </table>
            </div>
            <img src="/assets/imgs/others/top-left-drum.png" alt="drum icon" width="100%" class="firstdrum">
            <img src="/assets/imgs/others/top-right-drum.png" alt="drum icon" width="100%" class="seconddrum">
        </div>

        <div class="row trampoline-row">
            <div class="col-2 col-md-2 col-rr">
                <table>
                    <tr>
                        <th>Days</th>
                    </tr>
                    <tr>
                        <td><br></td>
                    </tr>
                    <tr>
                        <td><br></td>
                    </tr>
                </table>
            </div>
            <div class="col-5 col-md-5">
                <table>
                    <tr>
                        <th colspan="4">Trampoline & Soft Play</th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td><br></td>
                    </tr>
                </table>
            </div>
            <div class="col-5 col-md-5 last-clms-0">
                <table>
                    <tr style="height: 210.5px;">
                        <th colspan="4" rowspan="4">
                            <div class="cards d-flex align-items-center justify-content-center">
                                <div class="left">
                                    <img src="/assets/imgs/others/shoes-icon.png" alt="shoes icon">
                                </div>
                                <div class="right">
                                    <h2 class="text-center">Grip Socks are Mandatory</h2>
                                    <p class="text-center">₹100/- Per Pair</p>
                                </div>
                            </div>
                        </th>
                    </tr>
                </table>
            </div>
            <img src="/assets/imgs/others/bottom-left-drum.png" alt="drum icon" width="100%" class="thirddrum">
        </div>

        <h2 class="text-center pb-3 mt-5 text-white mb-3" data-aos="fade-bottom">Adventure</h2>
        <div class="row mb-3 adventure-row">
            <div class="col-2 col-md-2">
                <table>
                    <tr>
                        <th>Days <br><br></th>
                    </tr>
                    <tr>
                        <td>All Days</td>
                    </tr>
                    <tr rowspan="2">
                        <td>2 Rides</td>
                    </tr>
                </table>
            </div>
            <div class="col-5 col-md-5">
                <table>
                    <tr>
                        <th colspan="3">Trampoline + Rope Way Course+Spiral Zip Line</th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                    </tr>
                    <tr>
                        <td class="text-black">₹600</td>
                        <td class="text-black">₹1050</td>
                        <td class="text-black">₹1200</td>
                    </tr>

                </table>
            </div>
            <div class="col-5 col-md-5 last-clms-0">
                <table>
                    <tr>
                        <th colspan="3">All Trampoline Games <br> Full Access</th>
                    </tr>
                    <tr>
                        <td>Time</td>
                        <td>1:45 Hrs</td>
                        <td>2:30 Hrs + Combo Meal</td>
                    </tr>
                    <tr>
                        <td>Price</td>
                        <td class="text-black">₹1199</td>
                        <td class="text-black">₹2000</td>
                    </tr>
                </table>
            </div>
            <img src="/assets/imgs/others/men-sky.png" alt="mensky" width="100%" class="leftmen" data-aos="fade-right">
            <img src="/assets/imgs/others/men-sky-right.png" alt="mensky" width="100%" class="righttmen"
                data-aos="fade-left">
        </div>

        <div class="row others-rows">
            <div class="col-3 col-md-3">
                <table>
                    <tr>
                        <th colspan="2">Spiral Zip Line</th>
                    </tr>
                    <tr>
                        <td>1 Ride</td>
                        <td>3 Rides</td>
                    </tr>
                    <tr>
                        <td>1 Ride</td>
                        <td>3 Rides</td>
                    </tr>
                </table>
            </div>
            <div class="col-4 col-md-4">
                <table>
                    <tr>
                        <th colspan="2" class="h-140">Rope Way <br> Course<br></th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td class="text-black">₹200</td>
                    </tr>
                </table>
            </div>
            <div class="col-5 col-md-5 last-clms-0">
                <table>
                    <tr>
                        <th colspan="3">Arcade Games (1 coin @100)</th>
                    </tr>
                    <tr>
                        <td>10 Coins</td>
                        <td>25 Coins</td>
                        <td>35 Coins</td>
                    </tr>
                    <tr>
                        <td class="text-black">₹550</td>
                        <td class="text-black">₹1250</td>
                        <td class="text-black">₹1575</td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</section>

<section class="note-section">
    <div class="container py-3">
        <p>Note: (Parents / Care Taker Not Allowed in Trampoline Area)</p>
        <p>(No Entry allowed without Grip Socks - Kids or Adult)</p>
        <p>(Kids above 4 feet Height not Allowed in Soft Play)</p>
        <p>(Kids Below 4 feet Height not Allowed in Rope Way)</p>
    </div>
</section>

<section class="gallery-section">
    <div class="container py-5">
        <h2 class="text-center py-3" data-aos="fade-top">Gallery</h2>
        <div class="row bb-row">
            <div class="col-12 col-md-8 first-clm">
                <img src="/assets/imgs/gallery/17.webp" alt="gallery 1" width="100%" class="g-1">
                <div class="row">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <img src="/assets/imgs/gallery/11.webp" alt="gallery 1" width="100%" class="g-2">
                    </div>
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <img src="/assets/imgs/gallery/12.webp" alt="gallery 1" width="100%" class="g-3">
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <img src="/assets/imgs/gallery/18.webp" alt="gallery 1" width="100%" class="g-4">
                <img src="/assets/imgs/gallery/15.webp" alt="gallery 1" width="100%" class="g-5">
            </div>
            <img src="/assets/imgs/others/basketball.png" alt="basketball" class="bb-1" data-aos="fade-right">
            <img src="/assets/imgs/others/basketball.png" alt="basketball" class="bb-2" data-aos="fade-left">
            <img src="/assets/imgs/others/basketball.png" alt="basketball" class="bb-3" data-aos="fade-right">
        </div>
    </div>
</section>

<?php
    $yttestimonials = [
         [
            'thumbnail' => "/assets/video/2.jpg",
         ],
         [
            'thumbnail' => "/assets/video/3.jpg",
         ],
         [
            'thumbnail' => "/assets/video/4.jpg",
         ],
         [
            'thumbnail' => "/assets/video/5.jpg",
         ],
         [
            'thumbnail' => "/assets/video/6.jpg",
         ],
         [
            'thumbnail' => "/assets/video/2.jpg",
         ],
         [
            'thumbnail' => "/assets/video/3.jpg",
         ],
         [
            'thumbnail' => "/assets/video/4.jpg",
         ],
      
      
      ];

?>

<section class="yt-testimonials">
    <div class="container-fluid py-5">
        <div class="row g-4 yttestionials">
            @foreach($yttestimonials as $tt)
            <div class="col-md-3">
                <img src="{{ $tt['thumbnail'] }}" alt="" width="100%">
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center align-items-center mt-4 stories-on-insta">
            <a href="#" class="btn btn-orange" target="_blank"> <i class="fa-brands fa-instagram"></i> Stories On
                Instagram</a>
        </div>
    </div>
</section>



<?php
$testimonial=[
    [
        "name"=>"Deepika Mathur",
        "desc"=>"We celebrated my daughter's b'day - 11/11, we had an amazing time in Jumpoline.
                 Kids had fun time. Food was also delicious especially Garlic bread. The highlight of
                 evening.",
        "img"=>"/assets/imgs/others/profile.png",
        "active"=>"active",
    ],
    [
        "name"=>"Amit Verma",
        "desc"=>"We hosted our son’s birthday and everything was top-notch. Kids had a blast and the team
                 was very supportive.",
        "img"=>"/assets/imgs/others/4.png",
        "active"=>"no",
    ]
]

?>

<section class="sixth-section pb-5">
    <div class="container py-5">
        <h2 class="text-center text-white mb-4 fw-bold" data-aos="fade-right">Reviews</h2>
        <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                @foreach($testimonial as $tt)
                <div class="carousel-item {{$tt['active']}}">
                    <div class="review-card mx-auto">
                        <div class="imgscards">
                            <img src="{{$tt['img']}}" alt="{{$tt['name']}}" class="review-image" />
                            <img src="/assets/imgs/others/five-star-rating.png" alt="5 Star" class="five-star" />
                            <div class="bluecards"></div>
                        </div>
                        <div class="px-md-5">
                            <h3 class="fw-bold">{{$tt['name']}}</h3>
                            <p class="text-muted">
                                {{$tt['desc']}}
                            </p>
                            <div class="star-rating mb-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <a href="#" class="read-more">Read More →</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="mainbtns">
            <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                <i class="fa-solid fa-arrow-left-long"></i>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                <i class="fa-solid fa-arrow-right-long"></i>
            </button>
        </div>

    </div>
</section>

<section class="contact-us-section py-3">
    <div class="container py-5">
        <div class="row">

            <div class="col-lg-5 mb-4">
                <h2 data-aos="fade-right">Needs Help?<br>Let’s Get in Touch</h2>
                <p class="mt-2" data-aos="fade-left">
                    Sapien luctus lesuada sentus pharetra nisi quisque aenean eros mus magnis arcu vehicula nascetur
                    feugiat
                </p>

                <div class="d-flex align-items-center mt-5" data-aos="fade-right">
                    <div class="contact-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div class="contact-label">Phone</div>
                        <div class="contact-value">+91 1234567890</div>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-4" data-aos="fade-right">
                    <div class="contact-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value">jumpoline@help.co</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <form action="" method="POST" id="needhelpform">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="Your name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="Phone Number" name="phone" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Your email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="6" placeholder="Message" name="message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-submit">Submit</button>
                    <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
                    <p id="messagehere">Thank You for Your Submission.</p>
                </form>
            </div>
        </div>
    </div>
</section>
<x-footer />
<script async src="//www.instagram.com/embed.js"></script>

<script>
$(document).ready(function() {
    $('.instaslider').slick({
        centerMode: true,
        centerPadding: '60px',
        arrows: true,
        infinite: true,
        slidesToShow: 5,
        slidesToScroll: 3,
        responsive: [{
                breakpoint: 768,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 480,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>

<script>
$(document).ready(function() {
    $('.yttestionials').slick({
        centerMode: true,
        dots: false,
        arrows: true,
        infinite: true,
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
        ]
    });
});
</script>

<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="/assets/slick/slick/slick.min.js"></script>

<script>
function playVideo(container) {
    let iframe = document.createElement("iframe");
    iframe.setAttribute("src", "https://www.youtube.com/embed/kxh3T8B8BRk?autoplay=1&rel=0");
    iframe.setAttribute("frameborder", "0");
    iframe.setAttribute("allow", "autoplay; encrypted-media");
    iframe.setAttribute("allowfullscreen", "true");
    iframe.style.width = "100%";
    iframe.style.height = "100%";
    container.innerHTML = "";
    container.appendChild(iframe);
}
</script>

<script>
$(document).ready(function() {
    $("#needhelpform").submit(function(event) {
        event.preventDefault();

        // Check if all required fields are filled
        let isValid = true;
        $("#needhelpform input, #needhelpform textarea, #needhelpform select").each(function() {
            if ($(this).prop("required") && $(this).val().trim() === "") {
                isValid = false;
                $(this).css("border", "2px solid red");
            } else {
                $(this).css("border", "");
            }
        });

        if (!isValid) {
            alert("Please fill in all required fields.");
            return;
        }

        // Show spinner
        document.querySelector("#CtSpinner").style.display = "block";

        var formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "/needhelp-success",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                document.querySelector("#CtSpinner").style.display = "none";
                if (res == true) {
                    $("#needhelpform")[0].reset();
                    document.querySelector("#messagehere").style.display = "block";
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                } else {
                    alert("Error! " + res);
                }
            }
        });
    });
});
</script>

@endsection