@extends('templates.main')
@section('title')
Parties | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<link rel="stylesheet" href="/assets/css/parties.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>

</style>
@endsection
@section('body')
<x-header />

<section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/5mb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/5.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section>

<section class="second-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-7 pt-5">
                <h1>Let's Party, Jumpoline Style!</h1>
                <p class="pt-2">Planning a party? Jumpoline has the perfect indoor party venue in Gurugram that combines
                    fun, food, and zero-stress planning.
                </p>
            </div>
        </div>
    </div>
</section>
<br>
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave bg-white-wave-2">
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave bg-white-wave-1 bg-white-wave-3">
<section class="main-parties third-section">
    <div class="container-fluid p-0">
        <img src="/assets/imgs/parties/opt/1.png" alt="1" width="100%" class="mainimg">
        <div class="content-box ps-5">
            <h2>Birthday Parties</h2>
            <p>We offer fully managed birthday party packages with decorated party zones, cake table setups, activities,
                and
                a dedicated host. Just bring the birthday star, we'll handle the rest!</p>
            <p>Add-ons include: balloon decor, themed invites, party favors, snacks & more.</p>
        </div>
        <div class="bg-black-layer"></div>
        
    </div>
</section>
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave">
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave bg-white-wave-1">
<section class="main-parties fourth-section">
    <div class="container-fluid p-0">
        <img src="/assets/imgs/parties/opt/2.png" alt="2" width="100%" class="mainimg">
        <div class="content-box ps-5">
            <h2>Kitty Parties</h2>
            <p>Whether you're bonding over trampoline jumps or chilling at our in-house cafe, Jumpoline offers fun kitty
                party ideas like never before. Host your next gathering with games, entertainment, and delicious bites,
                all under one roof!
            </p>
        </div>
        <div class="bg-black-layer"></div>
    </div>
</section>
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave">
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave bg-white-wave-1">
<section class="main-parties fifth-section">
    <div class="container-fluid p-0">
        <img src="/assets/imgs/parties/opt/3.png" alt="3" width="100%" class="mainimg">
        <div class="content-box ps-5">
            <h2>Corporate Parties & Team Outings</h2>
            <p>Looking for a fun corporate party venue in Gurugram? Our indoor activity park is ideal for team-building
                events, employee outings, or reward days. Customizable packages and activities that bring out your
                team’s fun side!</p>
        </div>
        <div class="bg-black-layer"></div>
    </div>
</section>
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave">
<img src="/assets/imgs/parties/opt/white-line.png" alt="1" width="100%" class="bg-white-wave bg-white-wave-1">
<br><br><br><br>
<section class="contact-us-section py-3">
    <div class="container py-5">
        <div class="row">

            <div class="col-lg-5 mb-4">
                <h2>Ready to <br>Book Your Party?</h2>
                <p class="mt-2">
                    Fill the form below and our team will bounce right back with availability and packages!
                </p>

                <div class="d-flex align-items-center mt-5">
                    <div class="contact-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div class="contact-label">Phone</div>
                        <div class="contact-value"><a href="tel:++91 90250 02400">+91 90250 02400</a></div>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-4">
                    <div class="contact-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value"><a href="mailto:contact@jumpoline.in">contact@jumpoline.in</a></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 side-contact-forms">
                <form id="partyForm" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" class="form-control" placeholder="" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone">Your Phone</label>
                            <input type="text" id="phone" class="form-control" placeholder="" name="phone" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email">Your Email</label>
                            <input type="text" id="email" class="form-control" placeholder="" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date">Preferred Date</label>
                            <input type="date" id="date" class="form-control" placeholder="" name="preferredDate" required>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <label for="partytype" id="partytype">Type of Party</label><br><br>
                        <input type="radio" name="partytype" value="Birthday Party"> Birthday Party <br class="enableds">
                        <input type="radio" name="partytype" class="ms-md-4" value="Kitty Party"> Kitty Party <br class="enableds">
                        <input type="radio" name="partytype" class="ms-md-4" value="Corporate Party and Outings"> Corporate Party and Outings
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="Message">Message</label>
                        <input type="Message" id="Message" class="form-control" placeholder="" name="message" required>
                    </div>
                    <button type="submit" class="btn btn-submit">Submit</button>
                    <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
                    <p id="messagehere" class="mt-2 text-success">Thank You for Your Submission.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<br><br><br><br>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("#date", {
    dateFormat: "Y-m-d",
    minDate: "today",
    altInput: true,
    altFormat: "F j, Y",
    disableMobile: true
});

flatpickr("#time", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    time_24hr: false,
    altInput: true,
    altFormat: "h:i K",
    disableMobile: true,
    minuteIncrement: 60,

    onReady: function(selectedDates, dateStr, instance) {
        instance.set('enable', [
            "03:00",
            "04:00",
            "06:00",
            "15:00",
            "16:00",
            "18:00"
        ]);
    }
});
</script>
<script>
$(document).ready(function() {
    $("#partyForm").submit(function(event) {
        event.preventDefault();

        // Check if all required fields are filled
        let isValid = true;
        $("#partyForm input, #partyForm textarea, #partyForm select").each(function() {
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
            url: "/partybook-success",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                document.querySelector("#CtSpinner").style.display = "none";
                if (res == true) {
                    $("#partyForm")[0].reset();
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


<x-footer />
@endsection