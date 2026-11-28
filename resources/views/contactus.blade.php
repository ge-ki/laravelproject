<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abe Garage</title>
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
     <link rel="stylesheet" href="{{ asset('css/aboutus.css') }}">
          <link rel="stylesheet" href="{{ asset('css/contactus.css') }}">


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

<section class="section71">
    <div class="divc">
<div class="divc1"><h3>Contact Us</h3></div>
<div class="divc2">
    <div class="divc3"><h6 class="h61">Home  </h6></div>
    <div class="divc3"><h6 class="h62"> > About Us</h6></div>
</div>
</div>
</section>


<section class="section72">

    <div class="divc4">
        <div class="divc5"><img src="Images/image44.jpg" alt="Location Image"></div>
        <div class="divc6">
<div class="divc7"><h4 class="h43">Our Address</h4></div>
<div class="divc8"><h5 class="h1122">Completely synergize resource taxing relationships </h5></div>
<div class="divc8"><h5 class="h1122">via premier niche markets. Professionally cultivate </h5></div>
<div class="divc8"><h5 class="h1122">one-to-one customer service. </h5></div>

<div class="divc9"> 
    <div class="divc10">  <div class="location-icon" aria-label="Red location icon"></div>
</div>
    <div class="divc10">
        <div class="divc11"><h4 class="h4c4">Address</h4></div>
        <div><h5 class="h1122">54B, Tailstoi Town 5238 MT, La city, IA 522364 </h5></div>
    </div>
</div>

<div class="divc9"> 
      <div class="divc10">  <div class="email-icon">
  <span></span>
  <span></span>
</div>
</div>
    <div class="divc10">
        <div class="divc11"><h4 class="h4c4">Email</h4></div>
        <div><h5 class="h1122">contact@autorex.com</h5></div>
    </div>
</div>

<div class="divc9"> 
      <div class="divc10">  <div class="phone-icon"></div>

</div>
    <div class="divc10">
        <div class="divc11"><h4 class="h4c4">Email</h4></div>
        <div><h5 class="h1122">contact@autorex.com</h5></div>
    </div>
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
  <a href="{{ route('contactus') }}" class="contact-btn" id="printContactBtn">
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

  <script>
  document.getElementById("printContactBtn").addEventListener("click", function (event) {
    event.preventDefault();
    window.print();
  });
</script>
</body>
</html>