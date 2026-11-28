<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\addemp;
use App\Models\addcust;
use App\Models\customer;
use App\Models\employee;
use App\Models\addservice;
use App\Models\addvehicle;
use App\Models\createordercustomer;
use App\Models\vehiclecustomer;
use App\Models\vehiclecustomer1;

use App\Models\order;
use App\Models\orderservice;

//use App\Models\Orderservicce;


use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    //
    public function index()
    {
        return 'Hello, World!';
    }

    public function addemployee(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => ['required', 'email', 'max:255', 'unique:addemps,email'],
                'first_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
                'last_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
                'phone' => ['required', 'max:15', 'unique:addemps,phone'],
                'manager_admin' => ['required', 'in:manager,admin,employee'],

            ],
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please fill all required fields correctly',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = addemp::create($validator->validated());

        return response()->json([
            'message' => 'Registered successfully',
            'data' => $user,
        ], 201);
    }
    public function addemployees(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:addemps,email'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:10', 'unique:addemps,phone'],
            'manager_admin' => ['required', 'in:manager,admin,employee'],
        ], [
            'email.required' => 'Email is required',
            'email.unique' => 'This email is already registered',
            'first_name.required' => 'First name is required',
            'last_name.required' => 'Last name is required',
            'phone.required' => 'Phone is required',
            'phone.unique' => 'This phone number is already registered',
            'manager_admin.required' => 'Please select manager, admin, or employee',
        ]);

        $data['active'] = 'yes';
        $data['added_date'] = now()->format('Y-m-d');
        addemp::create($data);

        return back()->with('success', 'Registered successfully');
    }

    public function addcustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customeremail' => ['required', 'email', 'max:255', 'unique:addcusts,customeremail'],
            'customerfirst_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'customerlast_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'customerphone' => ['required', 'max:15', 'unique:addcusts,customerphone'],
        ]);
        $data['active'] = 'yes';
        $data['added_date'] = now()->format('Y-m-d');

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please fill all required fields correctly',
                'errors' => $validator->errors(),
            ], 422);
        }

        addcust::create($validator->validated());

        return response()->json([
            'message' => 'Registered successfully',
        ], 201);
    }

    public function addcustomerview(Request $request)
    {
        $data = $request->validate([
            'customeremail' => ['required', 'email', 'max:255', 'unique:addcusts,customeremail'],
            'customerfirst_name' => ['required', 'string', 'max:255'],
            'customerlast_name' => ['required', 'string', 'max:255'],
            'customerphone' => ['required', 'string', 'max:15', 'unique:addcusts,customerphone'],
        ], [
            'customeremail.required' => 'Email is required',
            'customeremail.unique' => 'This email is already registered',
            'customerfirst_name.required' => 'First name is required',
            'customerlast_name.required' => 'Last name is required',
            'customerphone.required' => 'Phone is required',
            'customerphone.unique' => 'This phone number is already registered',
        ]);

        addcust::create($data);

        return back()->with('success', 'Registered successfully');
    }

    public function getemployees()
    {
        $employees = addemp::all();

        return response()->json([
            'message' => 'Employees fetched successfully',
            'data' => $employees,
        ], 200);
    }


    public function getemployeeview()
    {
        $employees = addemp::all();

        return view('employee', compact('employees'));
    }

    public function getcustomersapi()
    {
        $customers = addcust::all();

        return response()->json([
            'message' => 'Customers fetched successfully',
            'data' => $customers,
        ], 200);
    }

    public function getcustomerview(Request $request)
    {
        $search = $request->input('search');

        $customersview = addcust::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customerfirst_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('customerlast_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('customeremail', 'LIKE', '%' . $search . '%')
                        ->orWhere('customerphone', 'LIKE', '%' . $search . '%');
                });
            })
            ->get();

        return view('customers', compact('customersview'));
    }

    public function editemployee($id)
    {
        $employeeedit = addemp::findOrFail($id);

        return view('editemployee', compact('employeeedit'));
    }

    public function updateemployee(Request $request, $id)
    {
        $employeeupdate = addemp::findOrFail($id);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:10', 'unique:addemps,phone,' . $id],
            'manager_admin' => ['required', 'in:manager,admin,employee'],
        ]);

        $employeeupdate->update($data);

        return redirect()->route('employee')->with('success', 'Employee updated successfully');
    }

    public function deleteemployee($id)
    {
        $employeedelate = addemp::findOrFail($id);

        $employeedelate->delete();

        return back()->with('success', 'Employee deleted successfully');
    }

    public function editcustomer($id)
    {
        $customeredit = addcust::findOrFail($id);

        return view('editcustomer', compact('customeredit'));
    }

    public function updatecustomer(Request $request, $id)
    {
        $customerupdate = addcust::findOrFail($id);

        $datacustomer = $request->validate([
            'customerfirst_name' => ['required', 'string', 'max:255'],
            'customerlast_name' => ['required', 'string', 'max:255'],
            'customerphone' => ['required', 'string', 'max:10', 'unique:addcusts,customerphone,' . $id],
        ]);

        $customerupdate->update($datacustomer);

        return redirect()->route('customer')->with('success', 'Customer updated successfully');
    }

    public function deletecustomer($id)
    {
        $customerdelete = addcust::findOrFail($id);

        $customerdelete->delete();

        return back()->with('success', 'Customer deleted successfully');
    }

    public function addserviceapi(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'service_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
                'service_description' => ['required', 'string', 'max:6000'],

            ],
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please fill all required fields correctly',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = addservice::create($validator->validated());

        return response()->json([
            'message' => 'Service added successfully',
            'data' => $user,
        ], 201);
    }

    public function addserviceview(Request $request)
    {
        $data = $request->validate([
            'service_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'service_description' => ['required', 'string', 'max:6000'],
        ], [
            'service_name.required' => 'Service name is required',
            'service_name.unique' => 'This service name is already registered',
            'service_description.required' => 'Service description is required',

        ]);

        $data['active'] = 'yes';
        $data['added_date'] = now()->format('Y-m-d');
        addservice::create($data);

        return back()->with('success', 'Service added  successfully');
    }

    public function getservices()
    {
        $services = addservice::all();

        return view('addservice', compact('services'));
    }

    public function editservice($id)
    {
        $editservices = addservice::findOrFail($id);

        return view('editservice', compact('editservices'));
    }

    public function updateservice(Request $request, $id)
    {
        $serviceupdate = addservice::findOrFail($id);

        $dataservice = $request->validate([
            'service_name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:255'],
            'service_description' => ['required', 'string', 'max:6000'],
        ]);

        $serviceupdate->update($dataservice);

        return redirect()->route('addservice')->with('success', 'Service updated successfully');
    }

    public function deleteservice($id)
    {
        $servicedelete = addservice::findOrFail($id);

        $servicedelete->delete();

        return back()->with('success', 'Service deleted successfully');
    }

    public function addvehicleapi(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'vehicle_year' => ['required', 'integer'],
                'vehicle_make' => ['required', 'string', 'max:255'],
                'vehicle_model' => ['required', 'string', 'max:255'],
                'vehicle_type' => ['required', 'string', 'max:255'],
                'vehicle_mileage' => ['required', 'integer'],
                'vehicle_tag' => ['required', 'string', 'max:255'],
                'vehicle_serial' => ['required', 'string', 'max:255'],
                'vehicle_color' => ['required', 'string', 'max:255'],




            ],
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please fill all required fields correctly',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = addvehicle::create($validator->validated());

        return response()->json([
            'message' => 'Vehicle added successfully',
            'data' => $user,
        ], 201);
    }

    public function addvehicleview(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'integer'],
            'vehicle_year' => ['required', 'integer'],
            'vehicle_make' => ['required', 'string', 'max:255'],
            'vehicle_model' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'vehicle_mileage' => ['required', 'integer'],
            'vehicle_tag' => ['required', 'string', 'max:255'],
            'vehicle_serial' => ['required', 'string', 'max:255'],
            'vehicle_color' => ['required', 'string', 'max:255'],
        ], [
            'vehicle_year.required' => 'vehicle_year is required',
            'vehicle_make.required' => 'vehicle_make is required',
            'vehicle_model.required' => 'vehicle_model is required',
            'vehicle_type.required' => 'vehicle_type is required',
            'vehicle_mileage.required' => 'vehicle_mileage is required',
            'vehicle_tag.required' => 'vehicle_tag is required',
            'vehicle_serial.required' => 'vehicle_serial is required',
            'vehicle_color.required' => 'vehicle_color is required',
        ]);

        $data['active'] = 'yes';
        $data['added_date'] = now()->format('Y-m-d');
        addvehicle::create($data);

        return back()->with('success', 'Vehicle added successfully');
    }

    public function editvehicle($id)
    {
        $vehicleedit = addvehicle::findOrFail($id);

        return view('editvehicle', compact('vehicleedit'));
    }

     public function updatevehicle(Request $request, $id)
    {
        $vehicleupdate = addvehicle::findOrFail($id);

        $datavehicle = $request->validate([
            'customer_id' => ['required', 'integer'],
            'vehicle_year' => ['required', 'integer'],
            'vehicle_make' => ['required', 'string', 'max:255'],
            'vehicle_model' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'vehicle_mileage' => ['required', 'integer'],
            'vehicle_tag' => ['required', 'string', 'max:255'],
            'vehicle_serial' => ['required', 'string', 'max:255'],
            'vehicle_color' => ['required', 'string', 'max:255'],
        ]);

        $vehicleupdate->update($datavehicle);

return redirect()
    ->route('order.customer.profile', $vehicleupdate->customer_id)
    ->with('success', 'Vehicle updated successfully');    }

    //public function getcreateordercustomer(Request $request){
      //  $customerupdate = Addcust::findOrFail($id);

    //$datacustomer = $request->validate([
       // 'customerfirst_name' => ['required', 'string', 'max:255'],
       // 'customerlast_name' => ['required', 'string', 'max:255'],
      //  'customeremail' => ['required', 'email', 'max:255', 'unique:addcusts,customeremail,' . $id],            'customerphone' => ['required', 'string', 'max:10', 'unique:addcusts,customerphone,' . $id],
     //   ]);

      //  $customerupdate->update($datacustomer);

      //  return redirect()->route('customer')->with('success', 'Customer updated successfully');
 //  }

    public function getcreateordercustomer(Request $request)
    {
        $search = $request->input('search');

        $customersviews = addcust::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customerfirst_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('customerlast_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('customeremail', 'LIKE', '%' . $search . '%')
                        ->orWhere('customerphone', 'LIKE', '%' . $search . '%');
                });
            })
            ->get();

        return view('ordercustomer', compact('customersviews'));
    }

    public function createorderss(Request $request)
    {
        $selectedCustomer = null;

        $customersviews = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $customersviews = $customersviews
                ->where('customerfirst_name', 'like', "%{$search}%")
                ->orWhere('customerlast_name', 'like', "%{$search}%")
                ->orWhere('customeremail', 'like', "%{$search}%")
                ->orWhere('customerphone', 'like', "%{$search}%");
        }

        $customersviews = $customersviews->get();

        if ($request->filled('customer_id')) {
            $selectedCustomer = addcust::find($request->customer_id);
        }

        return view('ordercustomer', compact('customersviews', 'selectedCustomer'));
    }

  public function showAddVehiclePage()
{
    $customersss = addvehicle::findOrFail();

    return view('addvehicle', compact('customersss'));
}

   // public function getvehiclecustomer(Request $request)
  //  {
      //  $search1 = $request->input('search');

        //$vehicleviews = addvehicle::query()
          //  ->when($search1, function ($query) use ($search1) {
            //    $query->where(function ($q) use ($search1) {
              //      $q->where('vehicle_year', 'LIKE', '%' . $search1 . '%')
                //        ->orWhere('vehicle_make', 'LIKE', '%' . $search1 . '%')
                  //      ->orWhere('vehicle_model', 'LIKE', '%' . $search1 . '%')
                    //    ->orWhere('vehicle_tag', 'LIKE', '%' . $search1 . '%')
                      //  ->orWhere('vehicle_serial', 'LIKE', '%' . $search1 . '%')
                        //  ->orWhere('vehicle_color', 'LIKE', '%' . $search1 . '%')
                         // ->orWhere('vehicle_mileage', 'LIKE', '%' . $search1 . '%');


               // });
         ///   })
           // ->get();

       // return view('ordervehiclecustomer', compact('vehicleviews'));
    //}
    public function getvehiclecustomer(Request $request)
{
    $customer_id = $request->customer_id;
    $customersss = addcust::findOrFail($customer_id);

    $search1 = $request->input('search');

    $vehicleviews = addvehicle::query()
        ->when($search1, function ($query) use ($search1) {
            $query->where(function ($q) use ($search1) {
                $q->where('vehicle_year', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_make', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_model', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_tag', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_serial', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_color', 'LIKE', '%' . $search1 . '%')
                    ->orWhere('vehicle_mileage', 'LIKE', '%' . $search1 . '%');
            });
        })
        ->get();

    return view('ordervehiclecustomer', compact('vehicleviews', 'customersss'));
}

      public function createvehicleorderss(Request $request)
    {
        $selectedCustomer = null;

        $vehicleviews = vehiclecustomer1::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $vehicleviews = $vehicleviews
                ->where('vehicle_year', 'like', "%{$search}%")
                ->orWhere('vehicle_make', 'like', "%{$search}%")
                ->orWhere('vehicle_model', 'like', "%{$search}%")
                ->orWhere('vehicle_tag', 'like', "%{$search}%")
                ->orWhere('vehicle_serial', 'like', "%{$search}%")
                ->orWhere('vehicle_color', 'like', "%{$search}%")
                ->orWhere('vehicle_mileage', 'like', "%{$search}%");
        }

        $vehicleviews = $vehicleviews->get();

        if ($request->filled('customer_id')) {
            $selectedCustomer =addvehicle::find($request->customer_id);
        }

        return view('ordercvehiclecustomer', compact('vehicleviews', 'selectedCustomer'));
    }

    public function orderVehicleProfile($customer_id, $vehicle_id)
{
    $customersss = addcust::findOrFail($customer_id);
    $vehiclesss = addvehicle::findOrFail($vehicle_id);

    return view('customerprofile1', compact('customersss', 'vehiclesss'));
}

public function orderVehicleProfile1($customer_id, $vehicle_id)
{
    $customersss = addcust::findOrFail($customer_id);
    $vehiclesss = addvehicle::findOrFail($vehicle_id);

    return view('customerprofile1', compact('customersss', 'vehiclesss'));
}

public function storeOrder(Request $request)
{
    $data = $request->validate([
        'customer_id' => ['required', 'integer'],
        'vehicle_id' => ['required', 'integer'],

        'services' => ['required', 'array'],
        'services.*' => ['integer'],
        'order_status' => ['required', 'in:Received,In progress,Completed'],

    ]);

    $order = order::create([
        'customer_id' => $data['customer_id'],
        'vehicle_id' => $data['vehicle_id'],

        'order_date' => now()->format('Y-m-d'),
        'received_by' => 'Admin',
'order_status' => $data['order_status'],
    ]);

   foreach ($data['services'] as $service_id) {
    orderservice::create([
        'order_id' => $order->id,
        'service_id' => $service_id,
    ]);
}

    return redirect()->route('createorderss')
        ->with('success', 'Order submitted successfully');
}


    public function index2()
    {
$orders = Order::with(['customer', 'vehicle', 'orderServices.service'])
            ->orderBy('id', 'desc')
            ->get();

        return view('order', compact('orders'));
    }

   public function show($id)
{
    $order = Order::with(['customer', 'vehicle', 'orderServices.service'])->findOrFail($id);

    return view('order-show', compact('order'));
}

 


    public function edit($id)
{
    $order = order::with(['customer', 'vehicle', 'orderServices.service'])->findOrFail($id);

    $customers = addcust::all();
    $vehicles = addvehicle::all();
    $services = addservice::all();

    $selectedServices = $order->orderServices->pluck('service_id')->toArray();

    return view('order-edit', compact(
        'order',
        'customers',
        'vehicles',
        'services',
        'selectedServices'
    ));
}

public function updateOrder(Request $request, $id)
{
    $data = $request->validate([
        'customer_id' => ['required', 'integer'],
        'vehicle_id' => ['required', 'integer'],
        'services' => ['required', 'array'],
        'services.*' => ['integer'],
        'order_status' => ['required', 'string', 'max:255'],
    ]);

    $order = order::findOrFail($id);

    $order->update([
        'customer_id' => $data['customer_id'],
        'vehicle_id' => $data['vehicle_id'],
        'order_status' => $data['order_status'],
    ]);

    orderservice::where('order_id', $order->id)->delete();

    foreach ($data['services'] as $service_id) {
        orderservice::create([
            'order_id' => $order->id,
            'service_id' => $service_id,
        ]);
    }

    return redirect()->route('orders.index')
        ->with('success', 'Order updated successfully');
}

public function adminLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'phone' => 'required',
    ]);

    $employee = addemp::where('email', $request->email)
        ->where('phone', $request->phone)
        ->whereIn('manager_admin', ['manager', 'admin'])
        ->first();

    if (!$employee) {
        return back()->with('error', 'Only manager/admin can login with correct email and phone.');
    }

    session([
        'admin_id' => $employee->id,
        'admin_name' => $employee->first_name,
        'admin_role' => $employee->manager_admin,
    ]);

    return redirect()->route('admin');
}

public function adminLogout()
{
    session()->forget(['admin_id', 'admin_name', 'admin_role']);

    return redirect()->route('home');
}


}
