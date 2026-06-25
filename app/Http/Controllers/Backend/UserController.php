<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Role;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Backend\Zone_Branch;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();

        $users = User::with('zone', 'branch', 'role')
                    ->where('id', '!=', 1)
                    ->latest()
                    ->get();

        $roles = Role::all();

        $zones = Zone_Branch::whereNull('parent_zone')->where('status', '1')->get();

        $branches = Zone_Branch::whereNotNull('parent_zone')->where('status', '1')->get();

        return view('backend.pages.usermanage.user',
            compact(
                'users',
                'roles',
                'website',
                'zones',
                'branches'
            )
        );
    }

    public function store(Request $request)
        {
            $validatedData = $request->validate([

                'name' => 'required|min:3|max:50',
                'username' => 'required|min:3|max:50',
                'email' => 'required|unique:users',
                'phone' => 'required|unique:users',
                'role_id' => 'required',
                'password' => 'required',
                'zone_id' => 'required',
                'branch_id' => 'required',

            ]);

            $user = new User();

            $user->name = Str::ucfirst($request->name);

            $user->username = $request->username;

            $user->email = $request->email;

            $user->role_id = $request->role_id;

            $user->status = 0;

            $user->password = Hash::make($request->password);

            $user->phone = $request->phone;

            $user->zone_id = $request->zone_id;

            $user->branch_id = $request->branch_id;
            $user->employe_id = $request->employe_id;

            $user->b_code = $request->b_code;

            $user->specility = $request->specility;

            $user->designation = $request->designation;


            // IMAGE UPLOAD
            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $image_name = Str::random(20);

                $ext = strtolower($image->getClientOriginalExtension());

                $image_full_name = $image_name . '.' . $ext;

                $upload_path = 'backend/img/user/';

                $image_url = $upload_path . $image_full_name;

                $image->move($upload_path, $image_full_name);

                $user->image = $image_url;
            }

            $user->save();

            return redirect()
                    ->route('admin.user')
                    ->with('message', 'User added Successfully');
        }


    public function edit($id)
    {
        $website = Website::latest()->first();
        $user = DB::table('users')->where('id', $id)->first();
        $zones = Zone_Branch::whereNull('parent_zone')
            ->where('status', '1')
            ->get();

        $branches = Zone_Branch::whereNotNull('parent_zone')
            ->where('status', 1)
            ->get(['id', 'branch_name', 'branch_code', 'parent_zone']);
        $roles = Role::all();
        return view('backend.pages.usermanage.useredit', compact('user', 'website', 'roles','zones','branches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([

            'name'     => 'required|min:3|max:50',
            'email'    => 'required',
            'password' => 'nullable|confirmed|min:6',

        ]);

        $data = array();

        $data['name']        = Str::ucfirst($request->name);
        $data['username']    = $request->username;
        $data['email']       = $request->email;
        $data['phone']       = $request->phone;
        $data['role_id']     = $request->role_id;

        $data['zone_id']     = $request->zone_id;
        $data['branch_id']   = $request->branch_id;

        $data['specility']   = $request->specility;
        $data['designation'] = $request->designation;
        $data['employe_id'] = $request->employe_id;

        /*
        |--------------------------------------------------------------------------
        | Branch Code Auto Save
        |--------------------------------------------------------------------------
        */

        $branch = DB::table('zone__branches')
                    ->where('id', $request->branch_id)
                    ->first();

        $data['b_code'] = $branch->b_code ?? null;


        /*
        |--------------------------------------------------------------------------
        | Password Update
        |--------------------------------------------------------------------------
        */

        if ($request->password != null) {

            $data['password'] = Hash::make($request->password);

        }


        /*
        |--------------------------------------------------------------------------
        | Image Upload
        |--------------------------------------------------------------------------
        */

        $image = $request->file('image');

        if ($image) {

            $image_name = Str::random(20);

            $ext = strtolower($image->getClientOriginalExtension());

            $image_full_name = $image_name.'.'.$ext;

            $upload_path = 'backend/img/user/';

            $image_url = $upload_path.$image_full_name;

            $success = $image->move($upload_path, $image_full_name);

            if ($success) {

                $data['image'] = $image_url;

                $old_img = DB::table('users')
                            ->where('id', $id)
                            ->first();

                if ($old_img->image && file_exists($old_img->image)) {

                    unlink($old_img->image);

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Update User
        |--------------------------------------------------------------------------
        */

        $update_user = DB::table('users')
                        ->where('id', $id)
                        ->update($data);

        if ($update_user) {

            return redirect()
                    ->route('admin.user')
                    ->with('message', 'User Updated Successfully!');

        } else {

            return redirect()
                    ->route('admin.user')
                    ->with('error', 'User Does Not Updated!');

        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $old_img = DB::table('users')->where('id', $id)->first();
        $old_img_path = $old_img->image;
        if($old_img_path){
            unlink($old_img_path);
            $delete = DB::table('users')->where('id', $id)->delete();
            if($delete){
                return redirect()->route('admin.user')->with('message','User deleted Successfully!');
            }else{
                return redirect()->route('admin.user')->with('error','Have some errors!!');
            }
        }else{
            $delete = DB::table('users')->where('id', $id)->delete();
            if($delete){
                return redirect()->route('admin.user')->with('warning','User deleted Successfully!');
            }else{
                return redirect()->route('admin.user')->with('error','Have some errors!!');
            }
        }
    }
}
