<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin\District;
use App\Models\Admin\Division;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $website = Website::latest()->first();
        $districts = District::all();
        $divisions = Division::all();
        return view('backend.pages.location.district', compact('districts', 'divisions','website'));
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

    // get district against division name-----------------
    public function get_district_front(Request $request)
    {
        return $div_id = $request->div_id;

        if (!$div_id) {
            $html = '<option value="">'.'Select One'.'</option>';
        } else {
            $html = '<option value="">'.'Select One'.'</option>';
            $districts = District::where('div_id',$div_id)->get();
            foreach ($districts as $district) {
                $html .= '<option value="'.$district->id.'">'.$district->dis_name.'</option>';
            }
        }
        return response()->json(['html' => $html]);
    }

    // get district against division name-----------------
    public function get_district(Request $request)
    {
        $div_id = $request->div_id;

        if (!$div_id) {
            $html = '<option value="">'.'Select One'.'</option>';
        } else {
            $html = '<option value="">'.'Select One'.'</option>';
            $districts = District::where('div_id',$div_id)->get();
            foreach ($districts as $district) {
                $html .= '<option value="'.$district->id.'">'.$district->dis_name.'</option>';
            }
        }
        return response()->json(['html' => $html]);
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
            'div_id' => 'required',
            'dis_name' => 'required|max:100',
        ],[
            'dis_name.required'=> 'Please give a unique district name.'
        ]);

        $district = new District();

        $district->div_id = $request->input('div_id');
        $district->dis_name = Str::ucfirst($request->input('dis_name'));
        $district->slug = Str::slug($request->input('dis_name'));

        $district->save();

        return redirect()->back()->with('message','District added Successfully');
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
            'dis_name' => 'required|max:100',
        ],[
            'dis_name.required'=> 'Please give a unique district name.'
        ]);

        $data = array();

        $data['div_id'] = $request->input('div_id');
        $data['dis_name'] = Str::ucfirst($request->input('dis_name'));
        $data['slug'] = Str::slug($request->input('dis_name'));

        $update = DB::table('districts')->where('id', $id)->update($data);

        if($update){
            return redirect()->back()->with('message','District updated Successfully!');
        }else{
            return redirect()->back()->with('error','District dose not updated Successfully!');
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
        //
    }
}
