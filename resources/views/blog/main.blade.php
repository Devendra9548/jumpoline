@extends('templates.main')
@section('title')
Blogs | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<link rel="stylesheet" href="/assets/css/blogs.css" />
@endsection
@section('body')
<x-header />

<section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/1mb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/1.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section>

<section class="second-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-5 py-5">
                <h1 data-aos="fade-right">Blogs</h1>
                <p class="pt-2" data-aos="fade-left">
                    Planning a party? Jumpoline has the perfect indoor party venue in Gurugram that combines fun, food,
                    and zero-stress planning.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="main-blogs-section">

    <div class="container">
        <div class="row">

            <div class="col-12 col-md-6 col-xl-4 mb-3">
                <div class="blog-card">
                    <a href="/blogs/how-indoor-play-benefits-child-development">
                        <img src="/assets/imgs/blogs/1/1.jpg" alt="1" class="mainimg">
                        <h2>How indoor play benefits child development</h2>
                        <div class="imgcards">
                            <div class="left">
                                <img src="/assets/imgs/blogs/1/2.jpg" alt="1">
                            </div>
                            <div class="right">
                                <p class="ms-3">Prince</p>
                                <p class="ms-4">June 20, 2025</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

</section>

<br><br><br><br>
<x-footer />
@endsection