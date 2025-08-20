@extends('templates.main')
@section('title')
How indoor play benefits child development | Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<link rel="stylesheet" href="/assets/css/singleblog.css" />
@endsection
@section('body')
<x-header />

<section class="main-single-blog my-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-8">
                <div class="main-content">
                    <h1>How indoor play benefits child development</h1>
                    <img src="/assets/imgs/blogs/1/1.jpg" alt="1" width="100%" class="featured-imgs">

                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus fugit sequi omnis fugiat
                        voluptatibus numquam, cumque, quam odio deleniti officia iste, odit animi perspiciatis ea dicta
                        quasi excepturi laboriosam minima!
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus fugit sequi omnis fugiat
                        voluptatibus numquam, cumque, quam odio deleniti officia iste, odit animi perspiciatis ea dicta
                        quasi excepturi laboriosam minima!
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus fugit sequi omnis fugiat
                        voluptatibus numquam, cumque, quam odio deleniti officia iste, odit animi perspiciatis ea dicta
                        quasi excepturi laboriosam minima!
                    </p>
                    <ul>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                    </ul>
                    <h2>Secondary Heading</h2>
                    <img src="/assets/imgs/blogs/1/1.jpg" alt="1" width="100%"
                        style="height:550px;object-fit: cover;object-position: top">
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus fugit sequi omnis fugiat
                        voluptatibus numquam, cumque, quam odio deleniti officia iste, odit animi perspiciatis ea dicta
                        quasi excepturi laboriosam minima!
                    </p>
                    <ol>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                        <li>First</li>
                    </ol>
                    <h3>Sub Heading</h3>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus fugit sequi omnis fugiat
                        voluptatibus numquam, cumque, quam odio deleniti officia iste, odit animi perspiciatis ea dicta
                        quasi excepturi laboriosam minima!
                    </p>
                    <br><br>
                </div>
            </div>
            <div class="col-12 col-xl-4 mt-md-5 mt-xl-0">
                <div class="sidebar">
                    
                    <h2 class="m-0">Recent Blogs</h2><br>
                    <div class="recents-blogs d-flex mt-2">
                        <div class="left">
                            <img src="/assets/imgs/blogs/1/1.jpg" alt="1" width="100%">
                        </div>
                        <div class="right">
                            <h3>How indoor play benefits child development</h3>
                            <p class="date"><i class="fa-solid fa-clock"></i> 12 August, 2025</p>
                        </div>
                    </div>
                    <div class="recents-blogs d-flex mt-2">
                        <div class="left">
                            <img src="/assets/imgs/blogs/1/1.jpg" alt="1" width="100%">
                        </div>
                        <div class="right">
                            <h3>How indoor play benefits child development</h3>
                            <p class="date"><i class="fa-solid fa-clock"></i> 12 August, 2025</p>
                        </div>
                    </div>
                     <br><br>
                    <h2 class="m-0">Social Networks</h2>
                    <div class="social-sidebar">
                        <div class="scards mt-4 mb-4">
                            <a href="https://www.instagram.com/jumpoline.in/" target="_blank">
                            <div class="left">
                                <i class="fa-brands fa-square-instagram insta"></i>
                            </div>
                            <div class="right">
                                <p>Instagram</p>
                            </div>
                            </a>
                        </div>

                         <div class="scards mt-4 mb-4">
                            <a href="https://www.youtube.com/@jumpolinetrampolinepark" target="_blank">
                            <div class="left">
                                <i class="fa-brands fa-youtube yts"></i>
                            </div>
                            <div class="right">
                                <p>Youtube</p>
                            </div>
                            </a>
                        </div>

                        <div class="scards">
                            <a href="https://www.facebook.com/jumpoline.in" target="_blank">
                            <div class="left">
                                <i class="fa-brands fa-square-facebook fb"></i>
                            </div>
                            <div class="right">
                               <p>Facebook</p>
                            </div>
                            </a>
                        </div>
                       
                        <div class="scards">
                            <a href="https://maps.app.goo.gl/JX3W5arUYkyR7SZH7" target="_blank">
                            <div class="left">
                                <i class="fa-solid fa-location-dot location"></i>
                            </div>
                            <div class="right">
                                <p>Location</p>
                            </div>
                            </a>
                        </div>
                    </div>
                    

                </div>
            </div>
        </div>
    </div>
</section>

<br><br><br><br>
<x-footer />
@endsection