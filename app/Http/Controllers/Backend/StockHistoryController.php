<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Website;
use App\Models\Backend\StockHistory;
use Carbon\Carbon;

class StockHistoryController extends Controller
        {
            /**
             * Display a listing of the resource.
             *
             * @return \Illuminate\Http\Response
             */
            public function index(Request $request)
                {
                    $query = StockHistory::with('product')->latest();

            // ✅ Month Filter (priority)
            if ($request->filled('month')) {

                $date = Carbon::parse($request->month());

                $query->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month);
            }

            // ✅ Date Range Filter (fallback)
            elseif ($request->from && $request->to) {

                $query->whereBetween('created_at', [
                    Carbon::parse($request->from)->startOfDay(),
                    Carbon::parse($request->to)->endOfDay()
                ]);
            }

            $histories = $query->get();

            // ✅ Monthly Summary (same)
            $monthlyReport = StockHistory::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
                                ->groupBy('month')
                                ->orderBy('month','ASC')
                                ->get();

            return view('backend.pages.report.edit_report_stock', compact('histories','monthlyReport'));
        }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function reset(Request $request)
    {
       // Start query with product relation
        $query = StockHistory::with('product')->latest();

        // ✅ Month filter
        if ($request->filled('month')) {
            $date = Carbon::parse($request->month);
            $query->whereYear('created_at', $date->year)
                  ->whereMonth('created_at', $date->month);
        }
        // ✅ Date range filter fallback
        elseif ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->from)->startOfDay(),
                Carbon::parse($request->to)->endOfDay()
            ]);
        }

        $histories = $query->get();

        // ✅ Monthly summary
        $monthlyReport = StockHistory::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
                            ->groupBy('month')
                            ->orderBy('month','ASC')
                            ->get();

        return view('backend.pages.report.edit_report_stock', compact('histories', 'monthlyReport'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
