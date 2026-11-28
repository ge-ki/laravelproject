<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
        <link rel="stylesheet" href="{{url('css/header.css')}}">
       <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
         <link rel="stylesheet" href="{{url('css/employee.css')}}">
        <link rel="stylesheet" href="{{url('css/customer.css')}}">
        <link rel="stylesheet" href="{{url('css/services-manage.css')}}">
         <link rel="stylesheet" href="{{url('css/addvehicle.css')}}">
         <link rel="stylesheet" href="{{url('css/createorder.css')}}">
        <link rel="stylesheet" href="{{url('css/customer-profile.css')}}">




</head>
<body>
   <header>
<div class="div1">
    <h5 class="h51">Welcome Admin</h5>
</div>
<div class="div2">
    <ul class="ul1">
        <li class="li1"><img src="Images/logo.png" alt="Admin Image" class="img1"></li>
        <li class="li2"><a href="#" class="aa">HOME</a></li>
        <li class="li3"><a href="#" class="aa">ABOUT US</a></li>
        <li class="li4"><a href="#" class="aa">SERVICES</a></li>
        <li class="li5"><a href="#" class="aa">CONTACT US</a></li>
        <li class="li6"><a href="#" class="aa">ADMIN</a></li>
        <li class="li7"><a href="#" class="aa1">LOG OUT</a></li>
    </ul>
</div>

</header> 

<div>
        <div class="div3111111"><h5 class="h11111">Create a new order</h5><h7 class="h1444">────</h7></div>
   <form method="GET" action="{{ route('createorders') }}">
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
        <table class="employee-table">
  <thead>
    <tr>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Email</th>
      <th>Phone</th>
     
    </tr>
  </thead>

  <tbody id="employeeBody">
  @foreach ($customersviews as $customersss)
    <tr>
        <td>
            <a href="{{ route('order.customer.profile', $customersss->id) }}">
                {{ $customersss->customerfirst_name }}
            </a>
        </td>

        <td>
            <a href="{{ route('order.customer.profile', $customersss->id) }}">
                {{ $customersss->customerlast_name }}
            </a>
        </td>

        <td>
            <a href="{{ route('order.customer.profile', $customersss->id) }}">
                {{ $customersss->customeremail }}
            </a>
        </td>

        <td>
            <a href="{{ route('order.customer.profile', $customersss->id) }}">
                {{ $customersss->customerphone }}
            </a>
        </td>
    </tr>
@endforeach
</tbody>
</table>


<div class="div59">
    <a href="{{ route('add.customer.page') }}" class="btn122">
        ADD NEW CUSTOMER
    </a>
</div>

</div>


<script>
  const employeeBody = document.getElementById("employeeBody");

  for (let i = 0; i <= 20; i++) {
    employeeBody.innerHTML += `
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
       
      </tr>
    `;
  }
</script>
<script>
    const searchInput = document.querySelector('input[name="search"]');

    searchInput.addEventListener('keyup', function () {
        clearTimeout(window.searchTimer);

        window.searchTimer = setTimeout(function () {
            searchInput.form.submit();
        }, 500);
    });
</script>
</body>
</html>