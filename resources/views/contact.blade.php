@extends('templates.main')
@section('title')
Contact Us | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<link rel="stylesheet" href="/assets/css/contact.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection
@section('body')
<x-header />

<section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/3mb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/3.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section>

<section class="second-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-5 py-5 pb-2">
                <h1 data-aos="fade-right">Contact Us</h1>
                <p class="pt-2" data-aos="fade-right">
                    Got questions? Planning a party? Want to bounce your ideas off us? We'd love to hear from you!
            </div>
        </div>
    </div>
</section>


<section class="main-contact-us py-0">
    <div class="container py-5">
        <div class="row rowmain">


            <div class="col-12 col-md-5 left-clms ps-0">
                <div class="bluecard p-5">
                    <img src="/assets/imgs/Jumpoline-logo.webp" alt="logo" width="60%" class="mb-5"><br>
                    <div class="cu-social-cards">
                        <img src="/assets/imgs/components/phone.png" alt="phone">
                        <div class="contact-value">+91 90250 02400</div>
                    </div>
                    <div class="cu-social-cards">
                        <img src="/assets/imgs/components/email.png" alt="mail">
                        <div class="contact-value">contact@jumpoline.in</div>
                    </div>
                    <div class="cu-social-cards">
                        <img src="/assets/imgs/components/location.png" alt="location">
                        <div class="contact-value">Tulip Violet Society, Sector 69,
                            Gurgaon, Haryana 122101</div>
                    </div>
                    <br>
                    <div class="cu-social-cards">
                        <img src="/assets/imgs/components/time.png" alt="time">
                        <div class="contact-value">
                            Opening Hours: <br><br>
                            Mon-Fri: 12 PM - 8 PM<br>
                            Sat-Sun: 11 AM - 9 PM
                        </div>
                    </div>
                     <br>
                    <div class="cu-social-cards mt-5">
                        <ul class="m-0 p-0">
                            <li><a href="https://www.facebook.com/jumpoline.in" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
                            <li><a href="https://www.instagram.com/jumpoline.in/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://www.youtube.com/@jumpolinetrampolinepark" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                        </ul>
                    </div>

                    <img src="/assets/imgs/components/bigcircle.png" alt="circle" width="100%" class="bigcircle">
                    <img src="/assets/imgs/components/smallcircle.png" alt="circle" width="100%" class="smallcircle">


                </div>

            </div>


            <div class="col-12 col-md-7 right-side-forms px-5 py-5">
                <form id="partyForm" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control"  id="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="Email" id="Email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date">Preferred Date</label>
                            <input type="date" class="form-control" id="date" name="preferredDate" required>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                            <label for="partytype" id="partytype">Type of Party</label><br><br>
                            <input type="radio" name="partytype" value="Birthday Party"> Birthday Party <br class="enableds">
                            <input type="radio" name="partytype" class="ms-md-4" value="Kitty Party"> Kitty Party <br class="enableds">
                            <input type="radio" name="partytype" class="ms-md-4" value="Corporate Party and Outings"> Corporate Party and Outings
                    </div>
                     <div class="col-md-12 mb-3">
                            <label for="Message" id="Message">Message</label>
                            <input type="text" class="form-control" id="Message" name="message" placeholder="Write Your Message" required>
                     </div>
                     <button type="submit" class="btn btn-submit">Send Message</button>
                     <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner" class="text-end" style="margin-top: 30px;float: left;">
                     <p id="messagehere" class="mt-2 text-success text-center">Thank You for Your Submission.</p>
                </form>
                <img src="/assets/imgs/components/last-arrow-line.png" alt="last-arrow-line" class="lastline">
            </div>
        </div>
    </div>
</section>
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

<br><br><br><br>
<x-footer />
@endsection