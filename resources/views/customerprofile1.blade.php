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
         <link rel="stylesheet" href="{{url('css/customer-profile.css')}}">
         <link rel="stylesheet" href="{{url('css/addservice.css')}}">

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

<div class="order-box" id="orderBox">
<a href="{{ route('createorders') }}" class="close-x" title="Close">×</a>

    
    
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

<section class="section8 vehicle-box">
<a href="{{ route('order.customer.profile', $customersss->id) }}" class="close-x1" title="Close">
    ×
</a>    
       

    <div class="div311113">
        <h5 class="h1111">
             {{ $vehiclesss->vehicle_make }} {{ $vehiclesss->vehicle_model }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="div311112">
        <h5 class="h11112">
            Vehicle color: {{ $vehiclesss->vehicle_color }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="div311112">
        <h5 class="h11112">
            Vehicle tag: {{ $vehiclesss->vehicle_tag }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    
    <div class="div311112">
        <h5 class="h11112">
            Vehicle year: {{ $vehiclesss->vehicle_year }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    
    <div class="div311112">
        <h5 class="h11112">
            Vehicle mileage: {{ $vehiclesss->vehicle_mileage }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    
    <div class="div311112">
        <h5 class="h11112">
            Vehicle serial: {{ $vehiclesss->vehicle_serial }}
        </h5>
        <h7 class="h1444"></h7>
    </div>

    <div class="divcm">
        <div class="div31111">
            <h5 class="h11112">Edit vehicle info:</h5>
            <h7 class="h1444"></h7>
        </div>

        <div class="divbtn">
          <a href="{{ route('vehicles.edit', $vehiclesss->id) }}" class="edit-btn123" title="Edit">✏️</a>
        </div>
    </div>
</section>
       

{{--<div class="divmain">
  <div class="divmain1">
       <div class="divse"><div class="div31111"><h5 class="h1111">Services we provide</h5><h7 class="h144">────</h7></div></div> 
        <div class="divsm"><h5 class="hs1">Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from </h5></div>
        <div class="divsm1"><h5 class="hs1">generation X is on the runway heading towards a streamlined cloud solution.</h5></div>
  @foreach($services as $service)
    <div class="div55">
        <div class="divsm2">
            <div class="divsm21">
                <div class="divsm22">
                    <h4 class="h41">{{ $service->service_name }}</h4>
                </div>

                <div class="divsm23">
                    <h6 class="h42">{{ $service->service_description }}</h6>
                </div>
            </div>

             <div class="divsm24">
    <input
        type="checkbox"
        name="services[]"
        value="{{ $service->id }}"
        class="service-checkbox"
    >
</div>
            </div>
        </div>
    </div>
@endforeach

    <div class="div56">
      <div class="div57">
        <div class="div31111"><h5 class="h1111">Aditional requests</h5><h7 class="h144">────</h7></div>
            <form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <input type="hidden" name="customer_id" value="{{ $customersss->id }}">
    <input type="hidden" name="vehicle_id" value="{{ $vehiclesss->id }}">

    @foreach($services as $service)
        <div class="div55">
            <h4>{{ $service->service_name }}</h4>
            <p>{{ $service->service_description }}</p>

            <input type="checkbox" name="services[]" value="{{ $service->id }}">
        </div>
    @endforeach

    <button type="submit" class="btn12">SUBMIT ORDER</button>
</form>

  


</div>
</div>
</div>

</div>

   --}}

   
<form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <input type="hidden" name="customer_id" value="{{ $customersss->id }}">
    <input type="hidden" name="vehicle_id" value="{{ $vehiclesss->id }}">

    <div class="div56 divorder">
        <div class="div57">
            <div class="div31111">
                <h5 class="h1111">Choose service</h5>
                <h7 class="h144">────</h7>
            </div>

            @foreach($services as $service)
                <div class="div55">
                    <div class="divsm2">
                        <div class="divsm21">
                            <div class="divsm22">
                                <h4 class="h41">{{ $service->service_name }}</h4>
                            </div>

                            <div class="divsm23">
                                <h6 class="h42">{{ $service->service_description }}</h6>
                            </div>
                        </div>

                        <div class="divsm24">
                            <input
                                type="checkbox"
                                name="services[]"
                                value="{{ $service->id }}"
                                class="service-checkbox"
                            >
                        </div>
                    </div>
                </div>
            @endforeach

             <label>Order Status</label>
<select name="order_status" required>
    <option value="Received" selected>Received</option>
    <option value="In progress">In progress</option>
    <option value="Completed">Completed</option>
</select>

            <div class="div59">
                <button type="submit" class="btn12">SUBMIT ORDER</button>
            </div>
        </div>
    </div>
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