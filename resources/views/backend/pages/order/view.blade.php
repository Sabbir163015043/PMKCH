<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Invoice PMK Community Health</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<style>
		body {
		    margin: 0;
		    padding: 0;
		    box-sizing: border-box;
		    font-family: "Poppins", sans-serif;
		    font-size: 1rem;
		    font-weight: 400;
		    line-height: 1.5;
		    color: #212529;
		    background-color: #fff;
		    -webkit-text-size-adjust: 100%;
    		-webkit-print-color-adjust: exact;
		    -webkit-tap-highlight-color: transparent;
		}

		*,
		::after,
		::before {
		    box-sizing: border-box;
		}

		.m-0 {
		    margin: 0 !important;
		}

		p {
		    margin-top: 0;
		    margin-bottom: 1rem;
		}

		.table {
		    width: 100%;
		    margin-bottom: 1rem;
		    color: #212529;
		    vertical-align: top;
		    border-color: #dee2e6;
		}

		.table>thead {
		    vertical-align: bottom;
		}

		tbody,
		td,
		tfoot,
		th,
		thead,
		tr {
		    border-color: inherit;
		    border-style: solid;
		    border-width: 0;
		}

		.table>:not(caption)>*>* {
		    padding: 3px 8px;
		}

		img,
		svg {
		    vertical-align: middle;
		}

		#invoice {
		    width: 210mm;
		    background: white;
		    margin: 20px auto;
		    padding: 30px;
		    height: 297mm;
		    display: flex;
		    flex-direction: column;
		    grid-row-gap: 10px;
		    position: relative;
		}


		#invoice::after {
			content: "";
			width: 100%;
			height: 240px;
			border-top: 1px dashed #aaa;
			position: absolute;
			left: 0;
			top: 50%;
			transform: translateY(-50%);
		}

		#invoice .office-copy {
		    /* height: 50%; */
		}

		#invoice .customer-copy {
		    height: 50%;
		    padding-top: 30px;
		}

		#invoice header {
		    display: flex;
		    align-items: center;
		    padding-bottom: 8px;
		    border-bottom: 1px dotted #aaa;
		}

		#invoice .left-header {
		    flex: 0 0 auto;
		    width: 64%;
		}

		#invoice .left-header .media {
		    display: flex;
		    align-items: center;
		}

		#invoice .left-header .media .logo {
		    width: 50px;
		}

		#invoice .left-header .media .media-body {
		    margin-left: 15px;
		    flex: 1;
		    padding-left: 15px;
		    position: relative;
		}

		#invoice .left-header .media .media-body::before {
		    content: "";
		    position: absolute;
		    border-left: 1px dotted #aaa;
		    height: 36px;
		    left: 0;
		    top: 50%;
		    transform: translateY(-50%);
		}

		#invoice .left-header .media .media-body p {
		    line-height: 1.4;
		    font-size: 12px;
		    color: #222;
		    font-weight: 400;
		}

		#invoice .right-header {
		    text-align: right;
		    flex: 0 0 auto;
		    width: 36%;
		}

		#invoice .right-header .media {}

		#invoice .right-header .media .media-body {}

		#invoice .right-header .media .media-body p {
		    line-height: 1.4;
		    font-size: 12px;
		    color: #222;
		    font-weight: 400;
		}

		#invoice .right-header .media .media-body p:last-child {
		    font-weight: 500;
		}

		#invoice .right-header .media .media-body p span {
		    font-weight: 600;
		}


		#invoice .customer-info {
		    display: flex;
		    padding: 5px 0;
		}

		#invoice .customer-info .order-info {
		    flex: 0 0 auto;
		    width: 40%;
		    padding-right: 30px;
		    align-self: flex-end;
		}

		#invoice .customer-info .order-info p {
		    line-height: 1.5;
		    font-size: 13px;
		    color: #222;
		    font-weight: 400;
		    margin-bottom: 0;
		}

		#invoice .customer-info .order-info p span {
		    font-weight: 600;
		}

		#invoice .customer-info .code-area {
		    flex: 0 0 auto;
		    width: 20%;
		}

		#invoice .customer-info .code-area .inner-code-area {
		    text-align: center;
		    height: 100%;
		    display: flex;
		    flex-direction: column;
		    align-items: center;
		    justify-content: center;
		}

		#invoice .customer-info .code-area .inner-code-area .copy-to {
		    border: 1px dotted #aaa;
		    margin: 0;
		    padding: 0 5px;
		    background-color: #f5f5f5;
		    font-size: 12px;
		    color: #777;
		    text-transform: uppercase;
		    margin-bottom: 5px;
		}

		#invoice .customer-info .code-area .inner-code-area img {
		    width: 100px;
		}

		#invoice .customer-info .shipping-info {
		    flex: 0 0 auto;
		    width: 40%;
		    padding-left: 30px;
		    align-self: flex-end;
		}

		#invoice .customer-info .shipping-info p {
		    line-height: 1.5;
		    font-size: 13px;
		    color: #222;
		    font-weight: 400;
		    margin-bottom: 0;
		}

		#invoice .customer-info .shipping-info p span {
		    font-weight: 600;
		}

		#invoice table.product-table {
		    margin-top: 5px;
		    border-collapse: separate;
		    border-spacing: 0 5px;
		    vertical-align: middle;
		    width: 100%;
		    margin-bottom: 0;
		}

		#invoice table.product-table thead {
		    background-color: #b2b2b2;
		}

		#invoice table.product-table thead th {
		    font-size: 14px;
		    font-weight: 500;
		    padding: 5px 8px;
		    border: none;
		}

		#invoice table.product-table tbody {}

		#invoice table.product-table tbody tr {}

		#invoice table.product-table tbody tr td {
		    border: none;
		    font-size: 13px;
		    border-top: 1px dotted #aaa;
		    border-bottom: 1px dotted #aaa;
		}

		#invoice table.product-table tbody tr td:nth-child(1),
		#invoice table.product-table tbody tr td:nth-child(3),
		#invoice table.product-table tbody tr td:nth-child(4) {
		    text-align: center;
		}

		#invoice table.product-table tbody tr td:nth-child(1),
		#invoice table.product-table tbody tr td:nth-child(3) {
		    font-weight: 500;
		}

		#invoice table.product-table tbody tr td:last-child {
		    text-align: right;
		    padding-right: 15px;
		    border-right: 1px dotted #aaa;
		}

		#invoice table.product-table tbody tr td:first-child {
		    border-left: 1px dotted #aaa;
		}

		#invoice table.product-table tbody tr td .product-name {
		    display: -webkit-box;
		    -webkit-box-orient: vertical;
		    text-overflow: ellipsis;
		    -webkit-line-clamp: 2;
		    overflow: hidden;
		}

		#invoice table.product-table tbody tr .old-new-price del {
		    color: #777;
		}

		#invoice table.product-table tbody tr .old-new-price span {
		    color: #222;
		    font-weight: 500;
		}

		#invoice table.product-table tbody tr .total span {
		    color: #222;
		    font-weight: 500;
		}


		#invoice .userImg-totalTable {
		    display: flex;
		    align-items: center;
		}

		#invoice .userImg-totalTable .user-img {
		    flex: 0 0 auto;
		    width: 60%;
		    padding-right: 30px;
		}

		#invoice .userImg-totalTable .user-img .quotes {
		    border: 1px solid #e3e3e3;
		    padding: 10px;
		    background-color: #f5f5f5;
		    border-radius: 3px;
		    display: flex;
		    flex-direction: column;
		    grid-row-gap: 5px;
		}

		#invoice .userImg-totalTable .user-img p {
		    font-size: 13px;
		    margin: 0;
		    color: #777;
		}

		#invoice .userImg-totalTable .user-img img {
		    width: 100px;
		    aspect-ratio: 1/1;
		    object-fit: cover;
		    border-radius: 50%;
		    border: 2px solid #eee;
		}

		#invoice .userImg-totalTable .total-table-area {
		    flex: 0 0 auto;
		    width: 40%;
		}

		#invoice .userImg-totalTable .total-table {
		    width: 100%;
		    border-collapse: separate;
		    border-spacing: 0 5px;
		    vertical-align: middle;
		}

		#invoice .userImg-totalTable .total-table tbody {}

		#invoice .userImg-totalTable .total-table tbody tr {}

		#invoice .userImg-totalTable .total-table tbody tr:nth-child(3) {
		    background-color: #d9d9d9;
		}

		#invoice .userImg-totalTable .total-table tbody tr:nth-child(4) {
		    background-color: #b2b2b2;
		}

		#invoice .userImg-totalTable .total-table tbody tr td {
		    border: none;
		    font-size: 13px;
		    border-top: 1px dotted #aaa;
		    border-bottom: 1px dotted #aaa;
		    padding: 3px 8px;
		}

		#invoice .userImg-totalTable .total-table tbody tr td:first-child {
		    border-left: 1px dotted #aaa;
		}

		#invoice .userImg-totalTable .total-table tbody tr td:last-child {
		    color: #222;
		    font-weight: 500;
		    text-align: right;
		    padding-right: 12px;
		    border-right: 1px dotted #aaa;
		}

		#invoice footer {
		    margin-top: 10px;
		    border-top: 1px dotted #aaa;
		    padding-top: 5px;
		}

		#invoice footer p {
		    font-size: 13px;
		    margin: 0;
		    color: #333;
		}
        @media print {

    /* Hide Print Button */
    .button-wrapper{
        display: none !important;
    }

    body{
        margin: 0;
        padding: 0;
        background: #fff;
    }

    #invoice{
        margin: 0 auto;
        box-shadow: none !important;
    }

    @page{
        size: A4;
        margin: 8mm;
    }
}
	</style>

</head>
<body>
	<div id="invoice">
		<div class="office-copy">
			<header>
				<div class="left-header">
					<div class="media">
						<img src="{{ URL::to($website->logo) }}" class="mr-3 logo" alt="{{ $website->title }}">
						<div class="media-body">
							<p class="m-0">{{$website->address}}</p>
							<p class="m-0">Phone: {{$website->phone}}, Email: {{$website->email}}</p>
						</div>
					</div>
				</div>
				<div class="right-header">
					<div class="media">
						<div class="media-body">
							<p class="m-0">Invoice ID <span>#{{ $order->id }}</span></p>
							<p class="m-0"><?php
                                echo date('l, F j, Y');
                                ?> ({{ $order->user->name }})
                            </p>
						</div>
					</div>
				</div>
			</header>

			<section class="customer-info">
				<div class="order-info">
					<p>Order Info</p>
					<p>Order ID: <span> #{{ $order->id }}</span></p>
					<p>Placed: {{ $order->created_at->format('d M Y, h:i A') }} </p>
					<p>Total QTY: <span>{{ $order->qty }}</span></p>
					<p>Delivery: <span>{{$website->title}}</span></p>
				</div>
				<div class="code-area">
					<div class="inner-code-area">
						<p class="copy-to">Office Copy</p>
						<img src="{{ asset('frontend/assets/images/qr.png')}}" alt="{{ $website->title }}">
					</div>
				</div>
				<div class="shipping-info">
					<p>Deliver Address</p>
					<p>Name: <span>{{ $order->user->name }}</span></p>
					<p>Branch Info :
                        @if($order->user && $order->user->branch)

                                    {{ $order->user->branch->branch_name }}
                                    ({{ $order->user->branch->branch_code ?? 'N/A' }})

                                @else

                                    No Branch

                                @endif
                    </p>
					<p>Phone: <span>{{ $order->user->phone }}</span></p>
					<p>Email: {{ $order->user->email }}</p>
				</div>
			</section>

			<section class="product-list-details">
				<table class="table product-table">
					<thead>
						<tr>
							<th width="35px">SL</th>
							<th>Product</th>
							<th width="90px">Quantity</th>
							<th width="100px">Unit Price</th>
							<th width="100px">Total Price</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>1</td>
							<td><span class="product-name">
                                @if($order->product)
                                    {{ $order->product->name }}
                                @else
                                    Product Removed
                                @endif
                            </span></td>
							<td>{{ $order->qty }}</td>
							<td class="old-new-price"><del></del> <span>
                                @if($order->product)
                                    {{ $order->product->s_price }}
                                @else
                                    Product Removed
                                @endif
                                Tk.</span></td>
							<td class="total"><span>{{ $order->total_price }} Tk.</span></td>
						</tr>
					</tbody>
				</table>
				<div class="userImg-totalTable">
					<div class="user-img">
						<div class="quotes">
							<p>Thank you for your shopping in our online shop. If you have any query then contact us over the phone or via mail.</p>
							<p>Phone : {{ $website->phone }}, <br> E-mail: {{ $website->email }}</p>
						</div>
					</div>
					<div class="total-table-area">
						<table class="total-table">
							<tbody>
								<tr>
									<td>Subtotal</td>
									<td>{{ $order->total_price }} Tk.</td>
								</tr>
								<tr>
									<td>Total</td>
									<td>{{ $order->total_price }} Tk.</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>
		</div>
		<!-- End Office Copy -->
<br>
		<div class="customer-copy">
			<header>
				<div class="left-header">
					<div class="media">
						<img src="{{ URL::to($website->logo) }}" class="mr-3 logo" alt="{{ $website->title }}">
						<div class="media-body">
							<p class="m-0">{{$website->address}}</p>
							<p class="m-0">Phone: {{$website->phone}}, Email: {{$website->email}}</p>
						</div>
					</div>
				</div>
				<div class="right-header">
					<div class="media">
						<div class="media-body">
							<p class="m-0">Invoice ID <span>#{{ $order->id }}</span></p>
							<p class="m-0"><?php
                                echo date('l, F j, Y');
                                ?> ({{ $order->user->name }})
                            </p>
						</div>
					</div>
				</div>
			</header>

			<section class="customer-info">
				<div class="order-info">
					<p>Order Info</p>
					<p>Order ID: <span> #{{ $order->id }}</span></p>
					<p>Placed: {{ $order->created_at->format('d M Y, h:i A') }} </p>
					<p>Payment Status: <span>NOT PAID</span></p>
					<p>Total Product: <span>{{ $order->qty }}</span></p>
					<p>Delivery: <span>{{$website->title}}</span></p>
				</div>
				<div class="code-area">
					<div class="inner-code-area">
						<p class="copy-to">Customer Copy</p>
						<img src="{{ asset('frontend/assets/images/qr.png')}}" alt="{{ $website->title }}">
					</div>
				</div>
				<div class="shipping-info">
					<p>Deliver Address</p>
					<p>Name: <span>{{ $order->user->name }}</span></p>
					<p>Address: 61/C, Asad Avenue, Mohammadpur, Dhaka-1207, Bangladesh (HOME)</p>
					<p>Phone: <span>{{ $order->user->phone }}</span></p>
					<p>Email: {{ $order->user->email }}</p>
				</div>
			</section>

			<section class="product-list-details">
				<table class="table product-table">
					<thead>
						<tr>
							<th width="35px">SL</th>
							<th>Product</th>
							<th width="90px">Quantity</th>
							<th width="100px">Unit Price</th>
							<th width="100px">Total Price</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>1</td>
							<td><span class="product-name">@if($order->product)
                                    {{ $order->product->name }}
                                @else
                                    Product Removed
                                @endif</span></td>
							<td>{{ $order->qty }}</td>
							<td class="old-new-price"><del></del> <span>@if($order->product)
                                    {{ $order->product->s_price }}
                                @else
                                    Product Removed
                                @endif .TK</span></td>
							<td class="total"><span>{{ $order->total_price }} Tk.</span></td>
						</tr>
					</tbody>
				</table>
				<div class="userImg-totalTable">
					<div class="user-img">
						<div class="quotes">
							<p>Thank you for your shopping in our online shop. If you have any query then contact us over the phone or via mail.</p>
							<p>Phone: {{ $website->phone }}, <br>
                                 E-mail: {{ $website->email }}</p>
						</div>
					</div>
					<div class="total-table-area">
						<table class="total-table">
							<tbody>
								<tr>
									<td>Subtotal</td>
									<td>{{ $order->total_price }} Tk.</td>
								</tr>
								<tr>
									<td>Total</td>
									<td>{{ $order->total_price }} Tk.</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>
		</div>
		<!-- End Customer Copy -->

	<div class="button-wrapper" style="overflow: hidden; width: 210mm; margin: 0 auto 30px; padding: 0 30px;">
		<button style="margin-top: 15px; float: right;" onclick="window.print()">Print this page</button>
	</div>
</body>
</html>
