<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Backend\Employe_histories;
use App\Models\Backend\Employed;

class EmployedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $employeds = Employed::orderBy('id', 'ASC')->get();
        return view('backend.pages.employed.index', compact('employeds','website'));
    }

    public function store(Request $request)
    {
            $request->validate([

        'employee_id' => 'required|unique:employeds,employee_id',

        'name' => 'required|string|max:255',

        'email' => 'nullable|email|unique:employeds,email',

        'phone' => 'required|unique:employeds,phone',

          'nid' => [
            'required',
            'unique:employeds,nid',
            'regex:/^(\d{10}|\d{17})$/'
        ],

        'dob' => 'required|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),

        'joining_date' => 'required|date',

        'address' => 'nullable|string',

        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'status' => 'required',

    ], [

        'employee_id.required' => 'Employee ID is required.',
        'employee_id.unique' => 'This Employee ID already exists.',

        'name.required' => 'Employee name is required.',

        'email.email' => 'Enter a valid email address.',
        'email.unique' => 'This email already exists.',

        'phone.required' => 'Phone number is required.',
        'phone.unique' => 'This phone number already exists.',

        'nid.required' => 'NID is required.',
        'nid.unique' => 'This NID already exists.',
        'nid.regex' => 'NID must be 10 or 17 digits only.',

        'dob.required' => 'Date of birth is required.',
        'dob.before_or_equal' => 'Employee must be at least 18 years old.',

        'joining_date.required' => 'Joining date is required.',

        'photo.image' => 'File must be an image.',
        'photo.mimes' => 'Photo must be JPG, JPEG, PNG or WEBP.',
        'photo.max' => 'Photo size must be less than 2MB.',
    ]);

        $employeds = new Employed();

        $employeds->employee_id = $request->input('employee_id');
        $employeds->name = $request->input('name');
        $employeds->email = $request->input('email');
        $employeds->phone = $request->input('phone');
        $employeds->gender = $request->input('gender');
        $employeds->nid = $request->input('nid');
        $employeds->dob = $request->input('dob');
        $employeds->joining_date = $request->input('joining_date');
        $employeds->address = $request->input('address');
        $employeds->status = $request->input('status');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/employee/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $employeds->image = $image_url;
        }

        $employeds->save();
        return redirect()->back()->with('message','Employee added Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function show($id)
    {
        $website = Website::latest()->first();

        $employees = Employed::with('designation')->findOrFail($id);

        $histories = Employe_histories::with([
            'designation',
            'zone',
            'branch'
        ])
        ->where('employee_id', $id)
        ->latest()
        ->get();

        return view(
            'backend.pages.employed.view',
            compact(
                'employees',
                'website',
                'histories'
            )
        );
    }
    public function edit($id)
    {
        $website = Website::latest()->first();
        $employee = DB::table('employeds')->where('id', $id)->first();

        return view('backend.pages.employed.edit', compact('employee','website'));
    }

    public function update(Request $request, $id)
    {
        $employeds = Employed::findOrFail($id);

        $request->validate([
            'employee_id' => 'required',
            'name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'required',
            'nid' => 'nullable',
            'dob' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // update fields
        $employeds->employee_id = $request->employee_id;
        $employeds->name = $request->name;
        $employeds->email = $request->email;
        $employeds->phone = $request->phone;
        $employeds->gender = $request->gender;
        $employeds->nid = $request->nid;
        $employeds->dob = $request->dob;
        $employeds->joining_date = $request->joining_date;
        $employeds->address = $request->address;
        $employeds->status = $request->status ?? 1;

        // image update logic
        if ($request->hasFile('image')) {

            // old image delete (optional but best practice)
            if ($employeds->image && file_exists(public_path($employeds->image))) {
                unlink(public_path($employeds->image));
            }

            $image = $request->file('image');
            $imageName = Str::random(20) . '.' . $image->getClientOriginalExtension();

            $uploadPath = 'backend/img/employee/';

            $image->move(public_path($uploadPath), $imageName);

            $employeds->image = $uploadPath . $imageName;
        }


        $employeds->save();

        return redirect()->back()->with('message', 'Employee Update successfully');
    }

    public function destroy($id)
    {
        $employeds = Employed::find($id);
        $employeds->delete();

        return redirect()->back()->with('error','Employee deleted Successfully!');
    }
}
