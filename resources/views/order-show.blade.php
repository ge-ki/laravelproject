<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
        <link rel="stylesheet" href="{{url('css/header.css')}}">
       <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
 <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>
         <link rel="stylesheet" href="{{url('css/header.css')}}">
       <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
         <link rel="stylesheet" href="{{url('css/employee.css')}}">
                  <link rel="stylesheet" href="{{url('css/dashboard.css')}}">
</head>
<body>
   <header>
<div class="div1">
    <h5 class="h51">Welcome Admin</h5>
</div>
<div class="div2">
    <ul class="ul1">
<img src="{{ url('Images/logo.png') }}" alt="Admin Image" class="img1">        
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
<section class="section12">

<div class="divs13">

 <div class="div71"> <h3 class="h31">ADMIN MENU</h3></div>
 <div class="divdashboard7">
<div class="div72">
    <h3 class="h32">
        <a href="{{ route('admin') }}" class="h32">Dashboard</a>
    </h3>
</div>
<div class="div72">
    <h3 class="h32">
        <a href="{{ route('orders.index') }}" class="h32">Orders</a>
    </h3>
</div>

<div class="div72">
    <h3 class="h32">
        <a href="{{ route('orders.create') }}" class="h32">New Order</a>
    </h3>
</div>

<div class="div72">
    <h3 class="h32">
        <a href="{{ route('employees.create') }}" class="h32">Add employee</a>
    </h3>
</div>

<div class="div72">
    <h3 class="h32">
        <a href="{{ route('employee') }}" class="h32">Employees</a>
    </h3>
</div>

<div class="div72">
    <h3 class="h32">
        <a href="{{ route('add.customer.page') }}" class="h32">Add customer</a>
    </h3>
</div>

<div class="div72">
    <h3 class="h32">
        <a href="{{ route('customer') }}" class="h32">Customers</a>
    </h3>
</div>
<div class="div72">
    <h3 class="h32">
        <a href="{{ route('addservice') }}" class="h32">Services</a>
    </h3>
</div>
</div>
        
</div>

<div class="divs12 divshow">

<section class="ordershow">
<div class="divshow">
    <div class="div31111">
        <h5 class="h1111">Customer Information</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">
            Customer full name:
            {{ $order->customer->customerfirst_name }} {{ $order->customer->customerlast_name }}
        </h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Customer email: {{ $order->customer->customeremail }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Customer phone: {{ $order->customer->customerphone }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle Information</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle year: {{ $order->vehicle->vehicle_year }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle make: {{ $order->vehicle->vehicle_make }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle model: {{ $order->vehicle->vehicle_model }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle type: {{ $order->vehicle->vehicle_type }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle mileage: {{ $order->vehicle->vehicle_mileage }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle tag: {{ $order->vehicle->vehicle_tag }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle serial: {{ $order->vehicle->vehicle_serial }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
        <h5 class="h1111">Vehicle color: {{ $order->vehicle->vehicle_color }}</h5>
        <h7 class="h144"></h7>
    </div>

    <div class="div31111">
    <h5 class="h1111">Service Information</h5>
    <h7 class="h144"></h7>
</div>

@foreach ($order->orderServices as $orderService)
    <div class="div31111">
        <h5 class="h1111">
            Service name: {{ $orderService->service?->service_name ?? 'No service name' }}
        </h5>
    </div>

    <div class="div31111">
        <h5 class="h1111">
            Service description: {{ $orderService->service?->service_description ?? 'No description' }}
        </h5>
    </div>
@endforeach

</div>
</section>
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

</body>
</html>