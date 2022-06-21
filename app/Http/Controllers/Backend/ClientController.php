<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client;
use App\Models\Admin\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $clients = Client::latest()->get();
        return view('backend.pages.client.client-list', compact('website','clients'));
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
        $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|max:100',
        ],[
            'name.required'=> 'Please give a name.',
            'phone.required'=> 'Please give a phone number.',
        ]);

        $client = new Client();

        $client->name = Str::ucfirst($request->input('name'));
        $client->phone = $request->input('phone');
        $client->email = $request->input('email');
        $client->address = $request->input('address');
        $client->nid_no = $request->input('nid_no');

        $image = $request->file('image');

        if(isset($image)){
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/client/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $client->image = $image_url;
        }

        $client->save();
        return redirect()->back()->with('message','Client added Successfully');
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
        //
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
        $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|max:100',
        ],[
            'name.required'=> 'Please give a name.',
            'phone.required'=> 'Please give a phone number.',
        ]);

        $client = Client::find($id);

        $client->name = Str::ucfirst($request->input('name'));
        $client->phone = $request->input('phone');
        $client->email = $request->input('email');
        $client->address = $request->input('address');
        $client->nid_no = $request->input('nid_no');

        $image = $request->file('image');

        if(isset($image)){
            if(file_exists($client->image)){
                unlink($client->image);
            }
            $image_name = Str::random(20);
            $image_ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name.'.'.$image_ext;
            $image_upload_path = 'backend/img/client/';
            $image_url = $image_upload_path.$image_full_name;
            $image_success = $image->move($image_upload_path, $image_full_name);
            $client->image = $image_url;
        }

        $client->save();
        return redirect()->back()->with('message','Client added Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client = Client::find($id);
        $old_image = $client->image;
        if(file_exists($old_image)){
            unlink($old_image);
        }

        $client->delete();

        return redirect()->back()->with('message','Client deleted Successfully!');
    }
}
