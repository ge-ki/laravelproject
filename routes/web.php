<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Models\addcust;
use App\Models\addvehicle;
use App\Models\addservice;
use App\Models\addemp;
use App\Models\order;
use App\Models\orderservice;




Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about-us', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/contact-us', function () {
    return view('contactus');
})->name('contactus');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/add-employee', function () {
    return view('addemployee');
})->name('employees.create');

Route::get('/add-customer', function () {
    return view('addcustomer');
})->name('add.customer.page');

Route::get('/getemployee', function () {
    return view('employee');
})->name('employees.index');

Route::get('/getcustomer', function () {
    return view('customers');
});
Route::get('/editemployee', function () {
    return view('editemployee');
});
Route::get('/login', function () {
    return view('login');
})->name('loginadmin');

Route::post('/admin-login', [ApiController::class, 'adminLogin'])->name('admin.login.submit');

Route::get('/admin', function () {
    if (!session()->has('admin_id')) {
        return redirect()->route('loginadmin');
    }

    return view('admin');
})->name('admin.page');

Route::post('/admin-logout', [ApiController::class, 'adminLogout'])->name('admin.logout');

Route::get('/getvehicle', function () {
 return view('addvehicle');
});
Route::get('/createorder', function () {
    return view('createorder');
})->name('orders.create');

Route::get('/admin', function () {
    if (!session()->has('admin_id')) {
        return redirect()->route('loginadmin');
    }

    return view('admin');
})->name('admin');


Route::post('/addemployees', [ApiController::class, 'addemployees'])->name('add.employee');
Route::post('/addcustomers', [ApiController::class, 'addcustomerview'])->name('add.customer');
Route::get('/employee', [ApiController::class, 'getemployeeview'])->name('employee');
Route::get('/customer', [ApiController::class, 'getcustomerview'])->name('customer');
Route::get('/employees/{id}/edit', [ApiController::class, 'editemployee'])->name('employees.edit');
Route::put('/employees/{id}', [ApiController::class, 'updateemployee'])->name('employees.update');
Route::delete('/employees/{id}', [ApiController::class, 'deleteemployee'])->name('employees.delete');
Route::get('/customers/{id}/edit', [ApiController::class, 'editcustomer'])->name('customers.edit');
Route::put('/customers/{id}', [ApiController::class, 'updatecustomer'])->name('customers.update');
Route::delete('/customers/{id}', [ApiController::class, 'deletecustomer'])->name('customers.delete');


Route::post('/addservice', [ApiController::class, 'addserviceview'])->name('add.service');
Route::get('/getservice', [ApiController::class, 'getservices'])->name('addservice');
Route::get('/editservice/{id}/edit', [ApiController::class, 'editservice'])->name('services.edit');
Route::put('/editservice/{id}', [ApiController::class, 'updateservice'])->name('service.update');
Route::delete('/editservice/{id}', [ApiController::class, 'deleteservice'])->name('services.delete');


Route::get('/addvehicle', [ApiController::class, 'showAddVehiclePage'])
    ->name('add.vehicle.page');
Route::post('/addvehicle', [ApiController::class, 'addvehicleview'])
    ->name('add.vehicle');
 Route::get('/vehicles/{id}/edit', [ApiController::class, 'editvehicle'])->name('vehicles.edit');
Route::put('/vehicles/{id}', [ApiController::class, 'updatevehicle'])->name('vehicles.update');

Route::get('/veihclecustomer', [ApiController::class, 'getvehiclecustomer'])
    ->name('ordervehicle');
Route::get('/ordervehicle', function () {
    return view('ordervehiclecustomer');
})->name('ordervehicle');

//Route::get('/order-vehicle-profile/{customer_id}/{vehicle_id}', [ApiController::class, 'orderVehicleProfile'])
  //  ->name('order.vehicle.profile');

//Route::get('/order-vehicle-profile/{id}', function ($id) {
 // $vehiclesss = addvehicle::findOrFail($id);
//$customersss = addcust::findOrFail($id);

  //return view('customerprofile1', compact('vehiclesss'));
//})->name('order.vehicle.profile');

//Route::get('/order-vehicle-profile/{customer_id}/{vehicle_id}', function ($customer_id, $vehicle_id) {
   // $customersss = addcust::findOrFail($customer_id);
   // $vehiclesss = addvehicle::findOrFail($vehicle_id);

    //return view('customerprofile1', compact('customersss', 'vehiclesss'));
//})->name('order.vehicle.profile');

Route::get('/order-vehicle-profile/{vehicle_id}', function ($vehicle_id) {
    $vehiclesss = addvehicle::findOrFail($vehicle_id);
    $customersss = addcust::findOrFail($vehiclesss->customer_id);
    $services = addservice::all();

    return view('customerprofile1', compact('customersss', 'vehiclesss', 'services'));
})->name('order.vehicle.profile');

Route::post('/orders/store', [ApiController::class, 'storeOrder'])
    ->name('orders.store');
//Route::get('/order-vehicle-profile/{id}', function ($id) {
  //  $vehiclesss = addvehicle::findOrFail($id);
    //$customersss = addcust::findOrFail($vehiclesss->customer_id);

    //return view('customerprofile1', compact('vehiclesss', 'customersss'));
//})->name('order.vehicle.profile1');
//Route::get('/order-vehicle-profile/{id}', function ($id) {
  //  $vehiclesss = addvehicle::findOrFail($id);
    //$customersss = addcust::findOrFail($vehiclesss->customer_id);

    //return view('customerprofile1', compact('vehiclesss', 'customersss'));
//})->name('order.vehicle.profile');
//Route::get('/order-vehicle-profile/{customer_id}/{vehicle_id}', [ApiController::class, 'orderVehicleProfile1'])
    //->name('order.vehicle.profile');




Route::get('/createordercustomer', [ApiController::class, 'getcreateordercustomer'])
    ->name('createorders');
//Route::get('/createorders', [ApiController::class, 'createorderss'])->name('createorders');

Route::get('/createorders', function () {
    $customersviews = addcust::all();
    $services = addservice::all();

    return view('ordercustomer', compact('customersviews', 'services'));
})->name('createorderss');

Route::get('/order-customer-profile/{id}', function ($id) {
    $customersss = addcust::findOrFail($id);

    return view('customerprofile', compact('customersss'));
})->name('order.customer.profile');

Route::get('/order', [ApiController::class, 'index2'])->name('orders.index');
Route::get('/order/{id}', [ApiController::class, 'show'])->name('orders.show');
Route::get('order/{id}/edit', [ApiController::class, 'edit'])->name('orders.edit');
Route::put('/order/{id}', [ApiController::class, 'updateOrder'])->name('orders.update');


