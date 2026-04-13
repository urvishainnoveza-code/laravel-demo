<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
class CustomerController extends Controller
{
    public function customer()
    {
        $url = url('/customer');
        $title = "Customer Form";
        $customer = new \stdClass();
        $customer->name = '';
        $customer->email = '';
        $customer->password = '';
        $customer->country = '';
        $customer->state = '';
        $customer->address = '';
        $customer->dob = '';
        $customer->gender = '';
        $data = compact('url', 'title', 'customer');
        return view('customer')->with($data);
    }

    public function index()
    {
        return Customer::latest()->get();
    }

    public function customerSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:60', 'unique:customer,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'country' => ['required', 'string', 'max:50'],
            'state' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'dob' => ['required', 'date'],
            'gender' => ['required', 'in:male,female,m,f'],
        ]);

        Customer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'gender' => in_array($validated['gender'], ['female', 'f'], true) ? 'f' : 'm',
            'address' => $validated['address'],
            'state' => $validated['state'] ?? null,
            'country' => $validated['country'] ?? null,
            'dob' => $validated['dob'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/customer/view');
    }
    public function view(){
        $customers = Customer::all();
        $data=compact('customers');
        return view('customer_view')->with($data)   ;

    }
    public function delete($id){
        
       /* customer::find($id)->delete();
        return redirect('/customer/view');*/
        /*Customer::where('customer_id',$id)->delete();
        return redirect('/customer/view');*/

        $customer=Customer::find($id);
        if(!is_null($customer)){
            $customer->delete();
        }
        return redirect()->back();
    }
    public function edit($id){
        $customer=Customer::find($id);
        if(is_null($customer)){
            return redirect('customer');
        }
        else{
            $url=url('/customer/update')."/".$id;
            $title="Customer Edit Form";
        $data=compact('customer','url', 'title');
        return view('customer')->with($data);
    }}
    public function update($id,Request $request){
        $customer=Customer::find($id);
        $customer->name=$request['name'];
        $customer->email=$request['email'];
      //  $customer->password=Hash::make($request['password']);
        $customer->country=$request['country'];
        $customer->state=$request['state'];
        $customer->address=$request['address'];
        $customer->dob=$request['dob'];
$customer->gender = in_array($request['gender'], ['female', 'f'], true) ? 'f' : 'm';
        $customer->save();
        return redirect('/customer/view');

    }
}