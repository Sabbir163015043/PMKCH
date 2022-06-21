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
        $users = DB::table('users')
                ->join('roles', 'users.role_id', 'roles.id')
                ->select('users.*', 'roles.name as role_name')
                ->get()->sortBy("id");
        $roles = Role::all()->where('id', '!=', '3');

        return view('backend.pages.usermanage.user', compact('users', 'roles', 'website'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|min:3|max:50',
            'username' => 'required|min:3|max:50',
            'email' => 'required|unique:users',
            'phone' => 'required|unique:users',
            'role_id' => 'required',
            'password' => 'required',
        ]);

        $user = new User();
        $user->name = Str::ucfirst($request->input('name'));
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->role_id = $request->input('role_id');
        $user->status = '0';
        $user->password = Hash::make($request->input('password'));
        $user->phone = $request->input('phone');

        $image = $request->file('image');

        if ($image) {
            $image_name = Str::random(20);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$ext;
            $upload_path = 'backend/img/user/';
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path, $image_full_name);
            if ($success) {
                $user->image = $image_url;
                $user_insert = $user->save();
                if ($user_insert) {
                    return redirect()->route('admin.user')->with('message','User added Successfully');
                }else{
                    return redirect()->route('admin.user')->with('error','User dose not added!');
                }
            }else{
                return redirect()->route('admin.user')->with('error','Image not store to folder!');
            }
        }else{
            $user_insert = $user->save();
            if ($user_insert) {
                return redirect()->route('admin.user')->with('message','User added Successfully');
            }else{
                return redirect()->route('admin.user')->with('error','User dose not added!');
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $website = Website::latest()->first();
        $user = DB::table('users')->where('id', $id)->first();
        $roles = Role::all()->where('id', '!=', '3');
        return view('backend.pages.usermanage.useredit', compact('user', 'website', 'roles'));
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
            'name' => 'required|min:3|max:50',
            'email' => 'required',
        ]);

        $data = array();

        $data['name'] = Str::ucfirst($request->input('name'));
        $data['username'] = $request->input('username');
        $data['email'] = $request->input('email');
        $data['phone'] = $request->input('phone');
        $data['role_id'] = $request->input('role_id');

        $image = $request->file('image');
        // Update----------------
        if ($image) {
            $image_name = Str::random(20);
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$ext;
            $upload_path = 'backend/img/user/';
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path, $image_full_name);
            if ($success) {
                $data['image'] = $image_url;
                $old_img = DB::table('users')->where('id', $id)->first();
                $old_img_path = $old_img->image;
                if($old_img_path){
                    $old_img_dlt = unlink($old_img_path);
                    if ($old_img_dlt) {
                        $update_user = DB::table('users')->where('id', $id)->update($data);
                        if ($update_user) {
                            return redirect()->route('admin.user')->with('message','User upadated Successfully!');
                        }else{
                            return redirect()->route('admin.user')->with('error','User dose not updated!');
                        }
                    }else{
                        return redirect()->route('admin.user')->with('error','Old image dose not deleted!');
                    }
                }else{
                    $update_user = DB::table('users')->where('id', $id)->update($data);
                    if ($update_user) {
                        return redirect()->route('admin.user')->with('message','User upadated Successfully!');
                    }else{
                        return redirect()->route('admin.user')->with('error','User dose not updated!');
                    }
                }
            }else{
                return redirect()->route('admin.user')->with('error','Image not store to folder!');
            }
        }else{
            $update_user = DB::table('users')->where('id', $id)->update($data);
            if ($update_user) {
                return redirect()->route('admin.user')->with('message','User upadated Successfully!');
            }else{
                return redirect()->route('admin.user')->with('error','User dose not updated!');
            }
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
                return redirect()->route('admin.user')->with('message','User deleted Successfully!');
            }else{
                return redirect()->route('admin.user')->with('error','Have some errors!!');
            }
        }
    }
}
