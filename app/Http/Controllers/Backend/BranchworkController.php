<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\Works;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Backend\Zone_Branch;

class BranchworkController extends Controller
{
    public function index()
    {
        $website = Website::latest()->first();
        $works = Works::with('user.branch')
                ->where('user_id', Auth::id())
                ->orderBy('id', 'DESC')
                ->get();
        return view('backend.pages.work.index', compact('works', 'website'));
    }
    public function all(Request $request)
    {
        $website = Website::latest()->first();

        // Query Start
        $query = Works::with('user.branch');

        // From Date Filter
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        // To Date Filter
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Zone Filter
        if ($request->zone_id) {

            $query->whereHas('user.branch', function ($q) use ($request) {

                $q->where('parent_zone', $request->zone_id);

            });

        }

        // Branch Filter
        if ($request->branch_id) {

            $query->whereHas('user.branch', function ($q) use ($request) {

                $q->where('id', $request->branch_id);

            });

        }

        // Final Data
        $works = $query->orderBy('id', 'DESC')->get();

        // Zones
        $zones = Zone_Branch::whereNull('parent_zone')
                    ->where('status', 1)
                    ->get();

        // Branches
        $branches = Zone_Branch::whereNotNull('parent_zone')
                        ->where('status', 1)
                        ->get();

        return view(
            'backend.pages.work.all-work',
            compact('works', 'website', 'zones', 'branches')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'details' => 'required|max:1000'
        ]);

        $works = new Works();

        $works->user_id = $request->input('user_id');
        $works->details = $request->input('details');

        $file = $request->file('file');

        if(isset($file)){
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/img/works/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $works->file = $file_url;
        }

        $works->save();

        return redirect()->back()->with('message','Work Submitted Successfully');
    }

    public function edit($id)
    {
        $website = Website::latest()->first();
        $works = DB::table('works')->where('id', $id)->first();

        return view('backend.pages.work.edit', compact('works', 'website'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([

            'details' => 'required'
        ]);

        $works = Works::find($id);
        $works->details = $request->input('details');
        $file = $request->file('file');

        if(isset($file)){
            if(file_exists($works->file)){
                unlink($works->file);
            }
            $file_name = Str::random(20);
            $file_ext = strtolower($file->getClientOriginalExtension());
            $file_full_name = $file_name.'.'.$file_ext;
            $file_upload_path = 'backend/Issue/Work_file/';
            $file_url = $file_upload_path.$file_full_name;
            $file_success = $file->move($file_upload_path, $file_full_name);
            $works->file = $file_url;
        }


        $works->save();
        return redirect()->back()->with('warning','Daily Works updated Successfully');
    }

    public function destroy($id)
    {
        $works = Works::find($id);
        $works->delete();

        return redirect()->back()->with('error','Your Daily Works deleted Successfully!');
    }
}
