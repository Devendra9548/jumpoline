@extends('templates.main')
@section('title')
Ticket Booking | Welcome to Jumpoline
@endsection
@section('header')
<link rel="stylesheet" href="/assets/css/activities.css" />
<link rel="stylesheet" href="/assets/css/ticket.css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


<style>

</style>
@endsection
@section('body')
<x-header />

<section class="first-section">
    <div style="position:relative">
        <picture>
            <source srcset="/assets/imgs/banners/2mb.jpeg" media="(max-width: 768px)">
            <img src="/assets/imgs/banners/2.jpeg" alt="Main Banner" width="100%">
        </picture>
    </div>
</section>

<section class="ticket-section mt-5">
    <div class="container">
        <form action="" id="bookNowForm" method="POST">
            @csrf
            <div class="row">
                <div class="mainheading">
                    <h2 class="text-center">Book Ticket</h2>
                    <hr class="hrline">
                </div>
                <div class="col-12 col-md-12 col-xl-4">
                    <div class="sameall left first" data-aos="fade-left">
                        <div class="option" onclick="getactivity('one', 1)">
                            <input type="radio" class="currentticket" id="regular" name="ticket" value="Softplay"
                                checked>
                            <label for="regular">Softplay <span class="icon icon-left">▶</span>
                                <span class="icon icon-down">▼</span></label>
                        </div>
                        <div class="option" onclick="getactivity('one', 2)">
                            <input type="radio" class="currentticket" id="picnic" name="ticket" value="Trampoline">
                            <label for="picnic">Trampoline <span class="icon icon-left">▶</span><span
                                    class="icon icon-down">▼</span></label>
                        </div>
                        <div class="option" onclick="getactivity('two', 3)">
                            <input type="radio" class="currentticket" id="midnight" name="ticket"
                                value="Trampoline + Ropeway + Spiral Zip Line">
                            <label for="midnight">Trampoline+Ropeway+Spiral Zip Line <span
                                    class="icon icon-left">▶</span><span class="icon icon-down">▼</span></label>
                        </div>
                        <div class="option" onclick="getactivity('four', 4)">
                            <input type="radio" class="currentticket" id="midnights" name="ticket"
                                value="All Games Full Access">
                            <label for="midnights">All Games Full Access<span class="icon icon-left">▶</span><span
                                    class="icon icon-down">▼</span></label>
                        </div>
                        <div class="option" onclick="getactivity('zero', 5)">
                            <input type="radio" class="currentticket" id="midnig" name="ticket"
                                value="Trampoline + Ropeway + Spiral Zip Line">
                            <label for="midnig">Trampoline+Ropeway+Spiral Zip Line <span
                                    class="icon icon-left">▶</span><span class="icon icon-down">▼</span></label>
                        </div>

                    </div>
                </div>
                <div class="col-12 col-md-12 col-xl-4">
                    <div class="sameall center" data-aos="fade-top">
                        <div class="mb-4">
                            <label for="date" class="form-label">Date of Visit:</label>
                            <input onchange="getticketdate(this.value)" type="text" class="form-control" id="date"
                                name="pickupdate" placeholder="Select date" required>
                        </div>

                        <div class="mb-4 mt-3">
                            <label for="activity" class="form-label">Duration:</label>
                            <select onchange="gettickettime(this.value)" class="form-select"
                                aria-label="Default select example" name="duration" required>
                                <option id="tzero" value="zero">N/A</option>
                                <option id="tone" value="30 Min" selected>30 Min</option>
                                <option id="ttwo" value="60 Min">60 Min</option>
                                <option id="tthree" value="90 Min">90 Min</option>
                                <option id="tfour" value="1 Hour">1 Hour</option>
                                <option id="tfive" value="2 Hours">2 Hours</option>
                            </select>
                        </div>

                        <div class="mt-3">
                            {{-- For Adults --}}
                            <label>No of Visitors</label>
                            <p class="submessage">You can select upto 10 tickets</p>
                            <ul>
                                <li class="py-3 pb-1 li-maker" style="display: flex;align-items: center;">
                                    <div class="main-fees-card">
                                        <span class="dot">Rs. <span id="sprice" class="text-white">500</span></span>

                                    </div>
                                    <div class="number-input">
                                        <input type="number" id="quantity" class="input-box" value="1" min="1"
                                            name="noofvisit" readonly required>
                                        <button type="button" class="btn minus minus11">-</button>
                                        <button type="button" class="btn plus">+</button>
                                    </div>
                                </li>
                            </ul>



                        </div>

                    </div>
                </div>
                <div class="col-12 col-md-12 col-xl-4">
                    <div class="sameall right third" data-aos="fade-right">
                        <div class="checkout">
                            <!-- <h3 class="text-center mb-4 h3-first">Enter Promo Code</h3>
                            <div class="promo-label">
                                <input type="text" placeholder="PROMO CODE">
                                <button type="button">Apply</button>
                            </div> -->
                            <h3 class="text-center mt-1 mb-2">SUMMARY</h3>
                            <ul>
                                <li class="d-flex justify-content-between">
                                    <div class="data-left">
                                        <span class="tdot">.</span>Date of Visit
                                    </div>
                                    <div class="data-right" id="datevisit"></div>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <div class="data-left">
                                        <span class="tdot">.</span>Duration
                                    </div>
                                    <div class="data-right" id="timevisit">30 MIN</div>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <div class="data-left">
                                        <span class="tdot">.</span>Total Visitors
                                    </div>
                                    <div class="data-right" id="totalvisitors">
                                        1
                                    </div>
                                    <input type="hidden" value="1" name="totalvisitorsVal" id="totalvisitorsVal">
                                </li>
                                <li class="d-flex justify-content-between">
                                    <div class="data-left">
                                        <span class="tdot">.</span>Tickets Price:
                                    </div>
                                    <div class="data-right">
                                        ₹ <span id="totalPriceCal">500</span>
                                        <input type="hidden" value="500" id="totalPriceCalval" name="totalPriceCalval">
                                    </div>
                                </li>
                            </ul>
                            <p class="total-price">TOTAL PRICE: ₹ <span id="finalPrice" class="fw-bold">500</span></p>
                            <input type="hidden" id="finalPriceVal">
                            <p style="font-size:14px">Inclusive of all taxes.</p>
                            <input type="submit" value="Place Order" class="btn-orange-2">
                            <img src="/assets/imgs/spinner.gif" alt="" width="26px" id="CtSpinner">
                            <p id="messagehere">Thank you for your Booking.</p>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</section>

{{-- 
<section class="second-section">
    <div class="container">
        <div class="row">
            <div class="col-7 py-5">
                <h1>Let’s Party, Jumpoline Style!</h1>
                <p class="pt-2">Planning a party? Jumpoline has the perfect indoor party venue in Gurugram that combines
                    fun, food, and zero-stress planning.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="content-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-12 col-xl-4">
                <table class="tleft">
                    <tr>
                        <th>Events</th>
                    </tr>
                    <tr class="tr-pink" data-value="Trampoline" onmouseover="showactivity(this)">
                        <td>Trampoline</td>
                    </tr>
                    <tr data-value="SoftPlay" onmouseover="showactivity(this)">
                        <td>Soft Play</td>
                    </tr>
                    <tr data-value="TrampolineSoftPlay" onmouseover="showactivity(this)">
                        <td>Trampoline & Soft Play</td>
                    </tr>
                    <tr data-value="TrampolineRopeWay" onmouseover="showactivity(this)">
                        <td>Trampoline + Rope Way
                            Course+Spiral Zip Line</td>
                    </tr>
                    <tr data-value="AllTrampolineGames" onmouseover="showactivity(this)">
                        <td>All Trampoline
                            Games Full Access</td>
                    </tr>
                    <tr data-value="SpiralZipLine" onmouseover="showactivity(this)">
                        <td>Spiral Zip Line</td>
                    </tr>
                    <tr data-value="RopeWayCourse" onmouseover="showactivity(this)">
                        <td>Rope Way Course</td>
                    </tr>
                    <tr data-value="ArcadeGames" onmouseover="showactivity(this)">
                        <td>Arcade Games
                            (1 coin @100)</td>
                    </tr>
                </table>
            </div>
            <div class="col-12 col-md-12 col-xl-8 right-clms">
                <table id="Trampoline" class="mb-2 other-activities">
                    <tr>
                        <th colspan="5">Trampoline</th>
                    </tr>
                    <tr>
                        <td>Days</td>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>Weekdays</td>
                        <td>₹450</td>
                        <td>₹550</td>
                        <td>₹650</td>
                        <td>₹250</td>
                    </tr>
                    <tr rowspan="2">
                        <td>Weekends/Special Days</td>
                        <td>₹500</td>
                        <td>₹750</td>
                        <td>₹900</td>
                        <td>₹300</td>
                    </tr>

                </table>

                <table id="SoftPlay" class="mb-2 other-activities">
                    <tr>
                        <th colspan="5">Soft Play</th>
                    </tr>
                    <tr>
                        <td>Days</td>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>Weekdays</td>
                        <td>₹450</td>
                        <td>₹500</td>
                        <td>₹600</td>
                        <td>₹200</td>
                    </tr>
                    <tr rowspan="2">
                        <td>Weekends/Special Days</td>
                        <td>₹500</td>
                        <td>₹600</td>
                        <td>₹700</td>
                        <td>₹250</td>
                    </tr>
                </table>

                <table id="TrampolineSoftPlay" class="mb-2 other-activities">
                    <tr>
                        <th colspan="5">Trampoline & Soft Play</th>
                    </tr>
                    <tr>
                        <td>Days</td>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                        <td>Add on 30 Min</td>
                    </tr>
                    <tr>
                        <td>Weekdays</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr rowspan="2">
                        <td>Weekends/Special Days</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>

                <table id="TrampolineRopeWay" class="mb-2 other-activities">
                    <tr>
                        <th colspan="4">Trampoline + Rope Way Course+Spiral Zip Line</th>
                    </tr>
                    <tr>
                        <td>Days</td>
                        <td>30 MIN</td>
                        <td>60 MIN</td>
                        <td>90 MIN</td>
                    </tr>
                    <tr>
                        <td>2 Rides</td>
                        <td>₹600</td>
                        <td>₹1050</td>
                        <td>₹1200</td>
                    </tr>
                </table>

                <table id="AllTrampolineGames" class="mb-2 other-activities">
                    <tr>
                        <th colspan="3">All Trampoline Games Full Access</th>
                    </tr>
                    <tr>
                        <td>Time</td>
                        <td>1:45 Hrs</td>
                        <td>2:30 Hrs + Combo Meal</td>
                    </tr>
                    <tr>
                        <td>Price</td>
                        <td>₹1199</td>
                        <td>₹2000</td>
                    </tr>
                </table>

                <table id="SpiralZipLine" class="mb-2 other-activities">
                    <tr>
                        <th colspan="2">Spiral Zip Line</th>
                    </tr>
                    <tr>
                        <td>1 Ride</td>
                        <td>₹125</td>
                    </tr>
                    <tr>
                        <td>3 Rides</td>
                        <td>₹300</td>
                    </tr>
                </table>

                 <table id="RopeWayCourse" class="mb-2 other-activities">
                    <tr>
                        <th colspan="2">Rope Way Course</th>
                    </tr>
                    <tr>
                        <td>30 MIN</td>
                        <td>₹200</td>
                    </tr>
                    
                </table>

                <table id="ArcadeGames" class="mb-2 other-activities">
                    <tr>
                        <th colspan="2">Arcade Games (1 coin @100)</th>
                    </tr>
                    <tr>
                        <td>10 Coins</td>
                        <td>₹550</td>
                    </tr>
                    <tr>
                        <td>25 Coins</td>
                        <td>₹1250</td>
                    </tr>
                     <tr>
                        <td>35 Coins</td>
                        <td>₹1575</td>
                    </tr>
                </table>

                 <table class="shoes-table">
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
        </div>
    </div>
</section>

--}}
<br><br><br><br>


<script>

var currentactiviyvalue=500;

function showactivity(element) {
    const currentVar = element.dataset.value;

    document.querySelectorAll('.other-activities').forEach(el => {
        el.style.display = "none";
    });

    const target = document.getElementById(currentVar);
    if (target) {
        target.style.display = "table";
    }
}
</script>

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
document.addEventListener("DOMContentLoaded", function() {
    const inputBox = document.getElementById("quantity");
    const minusBtn = document.querySelector(".minus");
    const plusBtn = document.querySelector(".plus");
    
    plusBtn.addEventListener("click", function() {
        inputBox.value = parseInt(inputBox.value) + 1;
        var originprice = currentactiviyvalue*inputBox.value;
        document.querySelector("#sprice").innerHTML=originprice; 
        document.querySelector("#finalPrice").innerHTML=originprice; 
        document.querySelector("#finalPrice").innerHTML=originprice; 

        document.querySelector("#totalPriceCal").innerHTML=originprice
        document.querySelector("#totalPriceCalval").value=originprice 
        document.querySelector("#totalvisitors").innerHTML=inputBox.value; 
        document.querySelector("#totalvisitorsVal").innerHTML=inputBox.value; 
    });

    minusBtn.addEventListener("click", function() {
        if (parseInt(inputBox.value) > 1) {
            inputBox.value = parseInt(inputBox.value) - 1;
            var originprice = currentactiviyvalue*inputBox.value;
            document.querySelector("#sprice").innerHTML=originprice; 
            document.querySelector("#finalPrice").innerHTML=originprice; 
            document.querySelector("#finalPrice").innerHTML=originprice; 
            document.querySelector("#totalPriceCal").innerHTML=originprice;
            document.querySelector("#totalPriceCalval").value=originprice; 
            document.querySelector("#totalvisitors").innerHTML=inputBox.value; 
            document.querySelector("#totalvisitorsVal").innerHTML=inputBox.value; 
        }
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const options = document.querySelectorAll(".option");

    options.forEach(option => {
        const input = option.querySelector("input[type='radio']");
        const iconLeft = option.querySelector(".icon-left");
        const iconDown = option.querySelector(".icon-down");

        function updateIcons() {
            options.forEach(opt => {
                const leftIcon = opt.querySelector(".icon-left");
                const downIcon = opt.querySelector(".icon-down");
                if (leftIcon && downIcon) {
                    leftIcon.style.display = "none";
                    leftIcon.style.background = '#0A5383';
                    downIcon.style.display = "flex";
                }
            });

            if (iconLeft && iconDown) {
                if (input.checked) {
                    iconLeft.style.display = "flex";
                    iconDown.style.display = "none";
                    iconDown.style.background = '#0A5383';
                }
            }
        }

        updateIcons();
        input.addEventListener("change", updateIcons);
    });
});
</script>

<script>
function getticketdate(x) {
    document.querySelector("#datevisit").innerHTML = x;
}

function gettickettime(x) {
    document.querySelector("#timevisit").innerHTML = x;
    let checkedRadio = document.querySelector(".currentticket:checked");
    var activity = checkedRadio.value;

    if(x == '30 Min' && activity == 'Softplay') {
        document.querySelector("#sprice").innerHTML=500;  
        document.querySelector("#finalPrice").innerHTML=500; 
        document.querySelector("#totalPriceCal").innerHTML=500;  
        document.querySelector("#totalPriceCalval").value=500;      
        currentactiviyvalue=500;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '60 Min' && activity == 'Softplay') {
        document.querySelector("#sprice").innerHTML=600; 
        document.querySelector("#finalPrice").innerHTML=600; 
        document.querySelector("#totalPriceCal").innerHTML=600;  
        document.querySelector("#totalPriceCalval").value=600; 
        currentactiviyvalue=600;  
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '90 Min' && activity == 'Softplay') {
        document.querySelector("#sprice").innerHTML=700;  
        document.querySelector("#finalPrice").innerHTML=700; 
        document.querySelector("#totalPriceCal").innerHTML=700;  
        document.querySelector("#totalPriceCalval").value=700;  
        currentactiviyvalue=700;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '30 Min' && activity == 'Trampoline') {
        document.querySelector("#sprice").innerHTML=500;  
        document.querySelector("#finalPrice").innerHTML=500; 
        document.querySelector("#totalPriceCal").innerHTML=500;  
        document.querySelector("#totalPriceCalval").value=500;  
        currentactiviyvalue=500;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '60 Min' && activity == 'Trampoline') {
        document.querySelector("#sprice").innerHTML=750;  
        document.querySelector("#finalPrice").innerHTML=750; 
        document.querySelector("#totalPriceCal").innerHTML=750;  
        document.querySelector("#totalPriceCalval").value=750;  
        currentactiviyvalue=750;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '90 Min' && activity == 'Trampoline') {
        document.querySelector("#sprice").innerHTML=900;  
        document.querySelector("#finalPrice").innerHTML=900; 
        document.querySelector("#totalPriceCal").innerHTML=900;  
        document.querySelector("#totalPriceCalval").value=900;  
        currentactiviyvalue=900;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '60 Min' && activity == 'Trampoline + Ropeway + Spiral Zip Line') {
        document.querySelector("#sprice").innerHTML=1050;  
        document.querySelector("#finalPrice").innerHTML=1050; 
        document.querySelector("#totalPriceCal").innerHTML=1050;  
        document.querySelector("#totalPriceCalval").value=1050;  
        currentactiviyvalue=1050;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '90 Min' && activity == 'Trampoline + Ropeway + Spiral Zip Line') {
        document.querySelector("#sprice").innerHTML=1200;  
        document.querySelector("#finalPrice").innerHTML=1200; 
        document.querySelector("#totalPriceCal").innerHTML=1200;  
        document.querySelector("#totalPriceCalval").value=1200;  
        currentactiviyvalue=1200;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '1 Hour' && activity == 'All Games Full Access') {
        document.querySelector("#sprice").innerHTML=1199;  
        document.querySelector("#finalPrice").innerHTML=1199; 
        document.querySelector("#totalPriceCal").innerHTML=1199;  
        document.querySelector("#totalPriceCalval").value=1199;  
        currentactiviyvalue=1199;
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }
    if(x == '2 Hours' && activity == 'All Games Full Access') {
        document.querySelector("#sprice").innerHTML=2000;  
        document.querySelector("#finalPrice").innerHTML=2000; 
        document.querySelector("#totalPriceCal").innerHTML=2000;  
        document.querySelector("#totalPriceCalval").value=2000; 
        currentactiviyvalue=2000; 
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }

    if(x == 'zero' && activity == 'Trampoline + Ropeway + Spiral Zip Line') {
        document.querySelector("#sprice").innerHTML=300;  
        document.querySelector("#finalPrice").innerHTML=300; 
        document.querySelector("#totalPriceCal").innerHTML=300;  
        document.querySelector("#totalPriceCalval").value=300; 
        currentactiviyvalue=300; 
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }

    
}

function getactivity(a,x) {
    if(x==1){
        currentactiviyvalue=500;
    }
    if(x==2){
        currentactiviyvalue=500;
    }
    if(x==3){
        currentactiviyvalue=1050;
    }
    if(x==4){
        currentactiviyvalue=1199;
    }
    if(x==5){
        currentactiviyvalue=300;
    }
    
    if (a == 'one') {
        document.querySelector("#tone").style.display = "block";
        document.querySelector("#ttwo").style.display = "block";
        document.querySelector("#tthree").style.display = "block";
        document.querySelector("#tfour").style.display = "none";
        document.querySelector("#tfive").style.display = "none";
        document.querySelector("#tzero").style.display = "none";
        document.querySelector("#tone").selected = true;
        document.querySelector("#sprice").innerHTML=500;  
        document.querySelector("#finalPrice").innerHTML=500; 
        document.querySelector("#totalPriceCal").innerHTML=500;  
        document.querySelector("#totalPriceCalval").value=500;  
        currentactiviyvalue=500;
        document.querySelector("#timevisit").innerHTML = "30 Min";
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
        
    }
    if (a == 'two') {
        document.querySelector("#tone").style.display = "none";
        document.querySelector("#ttwo").style.display = "block";
        document.querySelector("#tthree").style.display = "block";
        document.querySelector("#tfour").style.display = "none";
        document.querySelector("#tfive").style.display = "none";
        document.querySelector("#tzero").style.display = "none";
        document.querySelector("#ttwo").selected = true;
        document.querySelector("#sprice").innerHTML=1050;  
        document.querySelector("#finalPrice").innerHTML=1050; 
        document.querySelector("#totalPriceCal").innerHTML=1050;  
        document.querySelector("#totalPriceCalval").value=1050;  
        currentactiviyvalue=1050;
        document.querySelector("#timevisit").innerHTML = "60 Min";
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }

    if (a == 'four') {
        document.querySelector("#tone").style.display = "none";
        document.querySelector("#ttwo").style.display = "none";
        document.querySelector("#tthree").style.display = "none";
        document.querySelector("#tfour").style.display = "block";
        document.querySelector("#tfive").style.display = "block";
        document.querySelector("#tzero").style.display = "none";
        document.querySelector("#tfour").selected = true;
        document.querySelector("#sprice").innerHTML=1199;  
        document.querySelector("#finalPrice").innerHTML=1199; 
        document.querySelector("#totalPriceCal").innerHTML=1199;  
        currentactiviyvalue=1199;
        document.querySelector("#totalPriceCalval").value=1199;  
        document.querySelector("#timevisit").innerHTML = "1 Hour";
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
    }

    if (a == 'zero') {
        document.querySelector("#tone").style.display = "none";
        document.querySelector("#ttwo").style.display = "none";
        document.querySelector("#tthree").style.display = "none";
        document.querySelector("#tfour").style.display = "none";
        document.querySelector("#tfive").style.display = "none";
        document.querySelector("#tzero").selected = true;
        document.querySelector("#sprice").innerHTML=300;  
        document.querySelector("#finalPrice").innerHTML=300; 
        document.querySelector("#totalPriceCal").innerHTML=300;  
        document.querySelector("#totalPriceCalval").value=300;  
        currentactiviyvalue=300;
        document.querySelector("#timevisit").innerHTML = "N/A";
        document.querySelector("#quantity").value = 1;
        document.querySelector("#totalvisitors").innerHTML=1; 
        document.querySelector("#totalvisitorsVal").innerHTML=1; 
        
    }

}
</script>

<script>
$(document).ready(function() {
    $("#bookNowForm").submit(function(event) {
        event.preventDefault();

        // Check if all required fields are filled
        let isValid = true;
        $("#bookNowForm input, #bookNowForm textarea, #bookNowForm select").each(function() {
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
            url: "/booking-success",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                document.querySelector("#CtSpinner").style.display = "none";
                if (res == true) {
                    $("#bookNowForm")[0].reset();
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