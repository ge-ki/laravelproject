<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit customer</title>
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




<div class="divs12">


    <div class="div31111">
        <h5 class="h1111">Edit Order:</h5>
        <h7 class="h144"></h7>
    </div>

    @if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
    
   <form action="{{ route('orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="customer_id" value="{{ $order->customer_id }}">
    <input type="hidden" name="vehicle_id" value="{{ $order->vehicle_id }}">

    <input type="text" name="customerfirst_name" class="input1"
        value="{{ old('customerfirst_name', $order->customer->customerfirst_name) }}"
        placeholder="Customer First Name" required>

    <input type="text" name="customerlast_name" class="input1"
        value="{{ old('customerlast_name', $order->customer->customerlast_name) }}"
        placeholder="Customer Last Name" required>

    <input type="text" name="customerphone" class="input1"
        value="{{ old('customerphone', $order->customer->customerphone) }}"
        placeholder="Customer Phone" required>

    <input type="text" name="customeremail" class="input1"
        value="{{ old('customeremail', $order->customer->customeremail) }}"
        placeholder="Customer Email" required>

    <input type="text" name="vehicle_make" class="input1"
        value="{{ old('vehicle_make', $order->vehicle->vehicle_make) }}"
        placeholder="Vehicle Make" required>

    <input type="text" name="vehicle_model" class="input1"
        value="{{ old('vehicle_model', $order->vehicle->vehicle_model) }}"
        placeholder="Vehicle Model" required>

    <input type="text" name="vehicle_year" class="input1"
        value="{{ old('vehicle_year', $order->vehicle->vehicle_year) }}"
        placeholder="Vehicle Year" required>

    <input type="text" name="vehicle_type" class="input1"
        value="{{ old('vehicle_type', $order->vehicle->vehicle_type) }}"
        placeholder="Vehicle Type" required>

    <input type="text" name="vehicle_mileage" class="input1"
        value="{{ old('vehicle_mileage', $order->vehicle->vehicle_mileage) }}"
        placeholder="Vehicle Mileage" required>

    <input type="text" name="vehicle_tag" class="input1"
        value="{{ old('vehicle_tag', $order->vehicle->vehicle_tag) }}"
        placeholder="Vehicle Tag" required>

    <input type="text" name="vehicle_serial" class="input1"
        value="{{ old('vehicle_serial', $order->vehicle->vehicle_serial) }}"
        placeholder="Vehicle Serial" required>

    <input type="text" name="vehicle_color" class="input1"
        value="{{ old('vehicle_color', $order->vehicle->vehicle_color) }}"
        placeholder="Vehicle Color" required>

    <label>Services</label>
    @foreach ($services as $service)
        <div>
            <input
                type="checkbox"
                name="services[]"
                value="{{ $service->id }}"
                {{ in_array($service->id, $selectedServices) ? 'checked' : '' }}
            >
            {{ $service->service_name }} - {{ $service->service_description }}
        </div>
    @endforeach

    <label>Order Status</label>
    <select name="order_status" required>
        <option value="Received" {{ $order->order_status == 'Received' ? 'selected' : '' }}>Received</option>
        <option value="In progress" {{ $order->order_status == 'In progress' ? 'selected' : '' }}>In progress</option>
        <option value="Completed" {{ $order->order_status == 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>

    <button type="submit" class="btn1">UPDATE ORDER</button>
</form>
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