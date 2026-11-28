<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle</title>
   <link rel="stylesheet" href="{{url('css/header.css')}}">
       <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
       <link rel="stylesheet" href="{{url('css/addservice.css')}}">
         <link rel="stylesheet" href="{{url('css/addvehicle.css')}}">
         <link rel="stylesheet" href="{{url('css/createorder.css')}}">
                  <link rel="stylesheet" href="{{url('css/dashboard.css')}}">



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

<section class="section12">

<div class="divs13">

 <div class="div71"> <h3 class="h31">ADMIN MENU</h3></div>
 <div class="divdashboard">
 <div class="div72"> <h3 class="h32">Dashboard</h3></div>
  <div class="div72"> <h3 class="h32">Orders</h3></div>
   <div class="div72"> <h3 class="h32">New Order</h3></div>
   <div class="div72"> <h3 class="h32">Add employee</h3></div>
      <div class="div72"> <h3 class="h32">Employees</h3></div>
       <div class="div72"> <h3 class="h32">Add customer</h3></div>
         <div class="div72"> <h3 class="h32">Customers</h3></div>
         <div class="div72"> <h3 class="h32">Services</h3></div>
</div>
        </div>


</section>

    <section class="section8">
      <div><h5 class="h1111">Vehicles of {{ $customervehicle->customerfirst_name }} </h5></div>
      <form method="GET" action="{{ route('add.vehicle.page')  }}">

         <div class="search-box">
        <input
            type="text"
            name="search"
value="{{ request('search') }}"
            placeholder="Search for vehicle using Vehicle year, Vehicle make, Vehicle model, Vehicle type, Vehicle mileage, Vehicle tag, Vehicle serial or Vehicle color"
        />

        <button type="submit" class="search-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
            </svg>
        </button>
    </div>
   </form>
    </section>


     <div class="divmain1" id="vehicleBox1">
       <div class="div57" >
        <button type="button" class="close-y" onclick="hideVehicleBox()">×</button>

        <div class="div31111"><h5 class="h1111">Add a new Vehicle</h5><h7 class="h144">────</h7></div>
<form action="{{ route('add.vehicle') }}" method="POST">
                @csrf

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
<a href="{{ route('add.vehicle.page', ['customer_id' => $customersss->id]) }}" class="btn122">    ADD VEHICLE
</a>
    </div>
   
</form>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
</div>
</div>


<script>
    function hideVehicleBox() {
        document.getElementById('vehicleBox1').style.display = 'none';
    }
</script>


</body>
</html>