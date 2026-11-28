<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit customer</title>
        <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
         <link rel="stylesheet" href="{{url('css/customer-profile.css')}}">
     <link rel="stylesheet" href="{{ asset('css/header.css') }}">
     <link rel="stylesheet" href="{{url('css/employee.css')}}">
        <link rel="stylesheet" href="{{url('css/customer.css')}}">
        <link rel="stylesheet" href="{{url('css/services-manage.css')}}">
         <link rel="stylesheet" href="{{url('css/addvehicle.css')}}">
         <link rel="stylesheet" href="{{url('css/createorder.css')}}">
        <link rel="stylesheet" href="{{url('css/customer-profile.css')}}">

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
<img src="{{ asset('images/logo.png') }}" alt="Admin Image" class="img1">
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
 <div class="divdashboard6">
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




<div class="divs12">


<div class="order-box" id="orderBox">
<a href="{{ route('createorderss') }}" class="close-x" title="Close">×</a>



    
        <div class="div3111111">
        <h5 class="h11111">Create a new order</h5>
        <h7 class="h1444">────</h7>
    </div>

    <div class="div311113">
        <h5 class="h1111">
            Customer: {{ $customersss->customerfirst_name }} {{ $customersss->customerlast_name }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="div311112">
        <h5 class="h11112">
            Email: {{ $customersss->customeremail }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="div311112">
        <h5 class="h11112">
            Phone Number: {{ $customersss->customerphone }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="divcm">
        <div class="div31111">
            <h5 class="h11112">Edit customer info:</h5>
            <h7 class="h1444"></h7>
        </div>

        <div class="divbtn">
            <a href="{{ route('customers.edit', $customersss->id) }}" class="edit-btn123" title="Edit">✏️</a>
        </div>
    </div>
</div>


 <div>
      <div><h5 class="h1111">Vehicles of {{ $customersss->customerfirst_name }} </h5></div>

<form method="GET" action="{{ route('ordervehicle') }}">
    <input type="hidden" name="customer_id" value="{{ $customersss->id }}">
    <div class="search-box">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search for customers using first name, last name, email or phone number"
        />

        <button type="submit" class="search-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
            </svg>
        </button>
    </div>
</form>
</div>
     <div class="divmain1" id="vehicleBox1">
       <div class="div57" >
        <button type="button" class="close-y" onclick="hideVehicleBox()">×</button>

        <div class="div31111"><h5 class="h1111">Add a new Vehicle</h5><h7 class="h144">────</h7></div>
<form action="{{ route('add.vehicle') }}" method="POST">

                @csrf
                <input type="hidden" name="customer_id" value="{{ $customersss->id }}">

    <div class="div511">
        <input type="text" name="vehicle_year" class="input10" value="{{ old('vehicle_year') }}" placeholder="Vehicle year">
        @error('vehicle_year')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_make" class="input10" value="{{ old('vehicle_make') }}" placeholder="Vehicle make">
        @error('vehicle_make')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_model" class="input10" value="{{ old('vehicle_model') }}" placeholder="Vehicle model">
        @error('vehicle_model')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_type" class="input10" value="{{ old('vehicle_type') }}" placeholder="Vehicle type">
        @error('vehicle_type')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_mileage" class="input10" value="{{ old('vehicle_mileage') }}" placeholder="Vehicle mileage">
        @error('vehicle_mileage')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_tag" class="input10" value="{{ old('vehicle_tag') }}" placeholder="Vehicle tag">
        @error('vehicle_tag')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_serial" class="input10" value="{{ old('vehicle_serial') }}" placeholder="Vehicle serial">
        @error('vehicle_serial')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="div511">
        <input type="text" name="vehicle_color" class="input10" value="{{ old('vehicle_color') }}" placeholder="Vehicle color">
        @error('vehicle_color')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

<div class="div59">
        <button type="submit" class="btn12">ADD VEHICLE</button>
    </div>
   
</form>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
</div>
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

<style>
    .order-box {
        position: relative;
    }

    .close-x {
        position: absolute;
        top: 6px;
        right: 8px;
        border: none;
        background: transparent;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        color: #555;
    }

    .close-x:hover {
        color: red;
    }
</style>

<script>
    function closeOrderBox() {
        document.getElementById('orderBox').style.display = 'none';
    }
</script>

<script>
    function hideVehicleBox() {
        document.getElementById('vehicleBox1').style.display = 'none';
    }
</script>

<script>
    const searchInput = document.querySelector('input[name="search"]');

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            clearTimeout(window.searchTimer);

            window.searchTimer = setTimeout(function () {
                searchInput.form.submit();
            }, 500);
        });
    }
</script>

</body>
</html>