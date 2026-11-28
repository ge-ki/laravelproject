<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update service</title>
        <link rel="stylesheet" href="{{url('css/header.css')}}">
       <link rel="stylesheet" href="{{url('css/addemployee.css')}}">
     <link rel="stylesheet" href="{{ asset('css/addservice.css') }}">


</head>
<body>
   <header>
<div class="div1">
    <h5 class="h51">Welcome Admin</h5>
</div>
<div class="div2">
    <ul class="ul1">
<img src="{{ url('Images/logo.png') }}" alt="Admin Image" class="img1">        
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
    <div class="div31111">
        <h5 class="h1111">Edit: Service we provided</h5>
        <h7 class="h144"></h7>
    </div>

    <form action="{{ route('service.update', $editservices->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="div58">
        <input
            type="text"
            name="service_name"
            class="input8"
            value="{{ old('service_name', $editservices->service_name) }}"
            placeholder="Service name"
            required
        >

        @error('service_name')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>


           </div>


        <div>
            <textarea
            name="service_description"
            class="input5"
            placeholder="Service description"
            required
        >
        {{ old('service_description', $editservices->service_description) }}</textarea>

        @error('service_description')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </textarea>
        </div>

        <div class="div59">
        <button type="submit" class="btn12">UPDATE</button>
    </div>
</form>


</div>

</body>
</html>