<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abe Garage</title>
     <link rel="stylesheet" href="{{ asset('css/header.css') }}">

    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

</head>
<body>
<header>
<div class="div1">
    <h5 class="h51">Welcome Admin</h5>
</div>
<div class="div2">
    <ul class="ul1">
        <li class="li1"><img src="Images/logo.png" alt="Admin Image" class="img1"></li>
        <li class="li2"><a href="/" class="aa">HOME</a></li>
        <li class="li3"><a href="{{ route('aboutus') }}" class="aa">ABOUT US</a></li>
        <li class="li4"><a href="{{ route('services') }}" class="aa">SERVICES</a></li>
        <li class="li5"><a href="{{ route('contactus') }}" class="aa">CONTACT US</a></li>
         <li class="li5"><a href="{{ route('loginadmin') }}" class="aa">ADMIN</a></li>
<li class="li7">
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="aa1">LOG OUT</button>
    </form>
</li>
    </ul>
</div>
</header>

<section class="section1">
    <div class="div3">
        <div class="div31"><h5 class="h11">Working since 1992</h5><h7 class="h14">────</h7></div>
        <div class="div32"><h2 class="h12">Tuneup Your Car</h2></div>
        <div class="div33"><h2 class="h12">to Next Level</h2></div>
        <div class="div34">
            <div class="div341"><a href="https://www.youtube.com" target="_blank" class="youtube-circle"><ion-icon name="logo-youtube" class="icon1"style="color: red;"></ion-icon></a></div>
            <div class="div342">
                <div class="div3421"><h6 class="h111">WATCH INTRO VIDEO</h6></div>
                <div class="div3422"><h6 class="h111">ABOUT US</h6></div>
            </div>
        </div>

    </div>
</section>

<section class="section2">
    <div class="div4">
    <div class="div41">
        <div class="div411">
<div class="div42"><img src="Images/vban1.jpg" alt="Experience Image" class="img2"></div>
</div>
<div class="div412">
<div class="div43"><img src="Images/vban2.jpg" alt="Experience Image" class="img2"></div>
<div class="div45">
    <div class="div461"><h4 class="h41">24</h4></div>
    <div class="div462"><h4 class="h41">YEARS</h4></div>
    <div class="div463"><h4 class="h41">EXPERIENCE</h4></div>
</div>
</div>

    </div>
    <div class="div5">
    <div class="div51"><h6 class="h42">Welcome to Our workshop</h6></div>
    <div class="div52"><h5  class="h43">We have 24 years experience</h5></div>
    <div class="div53"><h7 class="h14">────</h7></div>
    <div class="div54"><h5 class="h1122">Bring to the table win-win survival strategies to ensure proactive domination. At the </h5></div>
    <div class="div55"><h5 class="h1123">end of the day, going forward , a new normal that has envolved from generation X is </h5></div>
    <div class="div56"><h5 class="h1124">the runway heading towards a streamlined cloud solution. User generated content in </h5></div>
    <div class="div57"><h5 class="h1125">real-time will have multiple touchpoints for offshoring.</h5></div>
    <div class="div58"><h5 class="h1126">Capitalize on low hanging fruit to identify a ballpark value added activity to bet test.</h5></div>
    <div class="div59"><h5 class="h1127">Override the digital divide with additional clickthroughs from DevOps.Nanotechnology</h5></div>
    <div class="div60"><h5 class="h1128">immersion along the information highway will close the loop on focusing. </h5></div>
<div class="div61">
  <a href="#" class="about-btn">
    <span>ABOUT US</span>
    <ion-icon name="arrow-forward-outline" class="icon3"></ion-icon>
  </a>

</div>
</div>

</section>



<section class="section3">
<div class="div01">
   <div class="div011"><div class="div31"><h5 class="h43">Services we provide</h5><h7 class="h1444">────</h7></div></div> 
    <div class="div012"><h5 class="h1122">Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from </h5></div>
    <div class="div013"><h5 class="h1122">generation X is on the runway heading towards a streamlined cloud solution.</h5></div>
</div>

<div class="div017">
<div class="div016">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Performance Upgrade </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle1" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle1" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>

<div class="div018">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Transmission Services </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle2" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle2" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>

<div class="div019">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Break & Repair Service </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle3" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle3" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>
</div>


<div class="div017">
<div class="div016">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Engine Service & Repair </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle4" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle4" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>

<div class="div018">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Tyre & Wheels </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle5" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle5" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>

<div class="div019">
    <div class="div014"><h5 class="h1122">SERVICE AND REPAIR </h5></div>
    <div class="div015"><h5 class="h455">Denting & Painting </h5></div>
    <main class="content">
  
    <input type="checkbox" id="readMoreToggle6" class="read-more-toggle">

    <p class="more-text">
      This is the extra text. It appears when someone clicks the red Read more
      link with the red plus sign next to it.
    </p>

    <label for="readMoreToggle6" class="read-more-label">
      <span class="read-more-open">Read more <span class="read-more-sign">+</span></span>
      <span class="read-more-close">Read less <span class="read-more-sign">-</span></span>
    </label>
  </main>

</div>
</div>

<div>

</section>

<section class="section4">
    <div class="div6">
        <div class="div661">
                 <div class="div62"><h5  class="h4333">Quality Service And  </h5></div>
                 <div class="div62"><h5  class="h4333">Customer Satisfaction !!</h5></div>

                <div class="div63"><h5 class="h4122">Bring to the table win-win survival strategies to ensure proactive domination.  </h5></div>
                 <div class="div63"><h5 class="h4122">At the end of the day, going forward, a new normal that has evolved from</h5></div>
                 <div class="div63"><h5 class="h4122">At the end of the day, going forward, a new normal that has evolved from</h5></div>
                 <div class="div63"><h5 class="h4122">At the end of the day, going forward, a new normal that has evolved from</h5></div>
                 <div class="div63"><h5 class="h4122">Administration focuses</h5></div>





        </div>
        <div>
          <div class="div64"><img src="Images/images (2).jpg" alt="Experience Image" class="img62"></div>

        </div>
    </div>
</section>

<section class="section5">
    <div class="div71">
        <div class="div72"><h5 class="h11">Working since 1992</h5><h7 class="h14">────</h7></div>
        <div class="div73"><h2 class="h12">We are leader</h2></div>
        <div class="div74"><h2 class="h12">in Car Mechanical Work</h2></div>
        <div class="div34">
            <div class="div341"><a href="https://www.youtube.com" target="_blank" class="youtube-circle"><ion-icon name="logo-youtube" class="icon1"style="color: red;"></ion-icon></a></div>
            <div class="div342">
                <div class="div3421"><h6 class="h111">WATCH INTRO VIDEO</h6></div>
                <div class="div3422"><h6 class="h111">ABOUT US</h6></div>
            </div>
        </div>

    </div>
</section>

<section class="section6">
    <div class="div81">
      <div>
        <div class="div82"><h2 class="h12">Schedule Your Appointment Today</h2></div>
        <div class="div82"><h5 class="h11">Your Authomotive Repair & Maintenance </h5></div>
</div>

      <div class="div82"><h3>1800.456.7890</h3></div>
<div class="div61">
  <a href="#" class="contact-btn">
    <span>CONTACT US</span>
    <ion-icon name="arrow-forward-outline" class="icon51"></ion-icon>
  </a>

</div>

    </div>
</section>

<footer class="footer1">
  <div class="foot1">
    <div class="foot2">
<div class="foot4">
  <div class="location-icon" aria-label="Red location icon"></div>
  <div>
    <div>
  <div class="foot3"><h5 class="footh1">54B, Tailstoi Town 5238 MT</h5></div>
   <div class="foot3"><h5 class="footh1">La city, IA 522364</h5></div>
   </div>

</div>
    </div>

    <div class="foot4">
<div class="email-icon">
  <span></span>
  <span></span>
</div>
<div class="foot6">
  <div class="foot3"><h5 class="footh1">Email us:</h5></div>
<div class="foot3"><h5 class="footh1">contact@autorex.com</h5></div>
</div>
    </div>

    <div class="foot4">
<div class="phone-icon"></div>
<div>
  <div class="foot3"><h5 class="footh1">Call us:</h5></div>
  <div class="foot3"><h5 class="footh1">+ 1800 456 7890</h5></div>
</div>
    </div>
  </div>

  <div class="foot5">

    <div class="foot551">
<div class="foot52"><h5 class="footh2">Capitalize on low hanging fruit to identify</h5></div>
<div class="foot52"><h5 class="footh2">a ballpark value added activity to beta</h5></div>
<div class="foot52"><h5 class="footh2">test. Override the digital divide additional</h5></div>
<div class="foot52"><h5 class="footh2">clickthroughs.</h5></div>
</div>

    <div class="foot51">
<div class="foot53"><h3 class="footh3">Usefull Links</h3></div>
<div class="foot54"><h5 class="foot31">Home</h5></div>
<div class="foot54"><h5 class="foot31">About Us</h5></div>
<div class="foot54"><h5 class="foot31">Appointment</h5></div>
<div class="foot54"><h5 class="foot31">Testimonials</h5></div>
<div class="foot54"><h5 class="foot31">Contact Us</h5></div>

    </div>

    <div class="foot51">
<div class="foot53"><h3 class="footh3">Our Services</h3></div>
<div class="foot54"><h5 class="foot31">Performance Upgrade</h5></div>
<div class="foot54"><h5 class="foot31">Transmission Service</h5></div>
<div class="foot54"><h5 class="foot31">Break Repair & Service</h5></div>
<div class="foot54"><h5 class="foot31">Engine Service anad Repair</h5></div>
<div class="foot54"><h5 class="foot31">Tyre & wheels</h5></div>
    </div>

    <div class="foot51">
<div class="foot53"><h3 class="footh3">Newsletter</h3></div>
<div class="foot54"><h5 class="foot31">Get latest updates and offers</h5></div>
<div class="foot55">
  <a href="#" class="foot56"><i class="fa-brands fa-facebook-f"></i></a>
  <a href="#" class="foot56"><i class="fa-brands fa-linkedin-in"></i></a>
  <a href="#" class="foot56"><i class="fa-brands fa-twitter"></i></a>
  <a href="#" class="foot56"><i class="fa-brands fa-google-plus-g"></i></a>
</div>
    </div>
  </div>
</footer>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>