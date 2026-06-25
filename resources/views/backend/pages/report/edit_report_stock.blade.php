@extends('backend.layouts.master')
@section('title','Stock History Report')

@section('back-content')

<div class="container-fluid">

    <h3 class="mb-3">Stock History Report</h3>

    <form method="GET" class="mb-3">

        <label>Month:</label>
        <input type="month" name="month" value="{{ request('month') }}" class="form-control d-inline w-auto">

        <button type="submit" class="btn btn-primary">
            Filter
        </button>

        <a href="{{ route('admin.stock.history') }}" class="btn btn-secondary ml-2">
            Reset
        </a>
    </form>

    <!-- Monthly Summary -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Monthly Edit Summary
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Month</th>
                    <th>Total Changes</th>
                </tr>
                @foreach($monthlyReport as $data)
                    <tr>
                        <td>{{ date("F", mktime(0, 0, 0, $data->month, 1)) }}</td>
                        <td>{{ $data->total }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

    <!-- Full History Table -->

    <div class="card">
        <div class="card-header bg-success text-white">
            Full Stock History
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#SL</th>
                            <th>Product Name</th>
                            <th>Old Qty</th>
                            <th>New Qty</th>
                            <th>Buying Price</th>
                            <th>Selling Price</th>
                            <th>Change</th>
                            <th>Reason</th>
                            <th>Changing Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($histories as $key => $history)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td>{{ $history->product->name ?? '' }}</td>
                                <td>{{ $history->old_qty }}</td>
                                <td>{{ $history->new_qty }}</td>
                                <td>
                                    {{ $history->old_p_price }} → {{ $history->new_p_price }}
                                </td>

                                <td>
                                    {{ $history->old_s_price }} → {{ $history->new_s_price }}
                                </td>
                                <td>
                                    @if($history->change > 0)
                                        <span class="text-success">+{{ $history->change }}</span>
                                    @else
                                        <span class="text-danger">{{ $history->change }}</span>
                                    @endif
                                </td>
                                <td>{{ $history->reason }}</td>
                                <td>{{ $history->created_at->format('d M Y, g:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

