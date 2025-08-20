<header class="mainheader">
    <div class="container py-3">
        <div class="row">
            <div class="col-6 col-md-6 col-lg-3 col-xl-2">
                <div class="mainlogo">
                    <a href="/"><img src="/assets/imgs/Jumpoline-logo.webp" alt="Jumpoline Logo" width="95%"></a>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-9 col-xl-10 d-flex align-items-center justify-content-end">
                <div class="mainnav">
                    <ul class="menus">
                        <li><a href="{{route('activities')}}">Activities</a></li>
                        <li><a href="{{route('parties')}}">Parties</a></li>
                        <li><a href="{{route('blogs')}}">Blogs</a></li>
                        <li><a href="{{route('contactus')}}">Contact Us</a></li>
                        <li class="last-li"><a class="book-now" href="{{route('ticketbooking')}}">BOOK TICKETS</a></li>
                    </ul>
                    <div class="mb-menu">
                        <a id="openmenu" href="javascript:void(0)" onclick="mbmenu()"><i class="fa-solid fa-bars"></i></a>
                        <a id="mbclose" href="javascript:void(0)" onclick="rmmbmenu()"><i class="fa-solid fa-xmark"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>