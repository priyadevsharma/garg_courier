<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Garg International</title>
<style>
.table {
    margin-bottom: 0;
    width:100%;
    font-size: 10px;
    border-collapse: collapse;
    border-spacing: 0;
    display: table;
    text-indent: initial;
    white-space-collapse: collapse;
    text-wrap: wrap;
    line-height: normal;
    font-weight: normal;
    font-style: normal;
    text-align: start;
    font-variant: normal;
    font-family: 'Open Sans', sans-serif;
}
thead {
display: table-header-group;
vertical-align: middle;
border-color: inherit;
}
tr {
display: table-row;
vertical-align: inherit;
border-color: inherit;
}
.table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td {
vertical-align: middle;
padding: 6px 8px;
}

.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td {
border: 1px solid #ddd;
}

th {
text-align: left;
}

th {
display: table-cell;
font-weight: bold;
}
tbody {
display: table-row-group;
vertical-align: middle;
border-color: inherit;
}
tfoot {
display: table-footer-group;
vertical-align: middle;
border-color: inherit;
}
.align-center{
    text-align:center;
    margin:auto;
}
label{
    font-size:20px;
    font-weight:bold;
}
.contact-no{
    font-size:14px;
    display:block;
    margin-bottom:10px;
    margin-top:5px;
}
.address
{
    font-size:14px;
    display:block;
    margin-bottom:5px;
    margin-top:5px;
}
    </style>
</head>
<body>
    <div class="align-center">
        <label>Garg Enterprises </label>
        <span class="address">Shop No18, New Cloth Market, Opp. Sher-e-Punjab Market, Patiala </span>
        <span class="contact-no">Phone No :  62802-38710 </span>
    </div>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Parcel No.</th>
                <th>Company</th>
                <th>Firm Name</th>
                <th>Address</th>
                <th>City</th>
                <th>State</th>
                <th>Pay. Mode</th>
                <th>Weight</th>
                <th>Cash/COD</th>
                <th>Price</th>
                <th>Date</th>
                <th>Is Delivery</th>
            </tr>
        </thead>
        <tbody>
            <?php $total_weight = $total_cod = $total_price = 0; ?>
            @foreach($data as $record)
                <?php 
                    $total_weight+= $record->weight;
                    $total_price+= $record->price;
                    if(is_numeric($record->cash_cod)) 
                    {
                        $total_cod+= $record->cash_cod;
                    }
                ?>
            <tr>
                <td style="width:5%">{{ $loop->iteration }}</td>
                <td>{{ $record->parcel_number }}</td>
                <td>{{ $record->courier_company }}</td>
                <td>{{ $record->firm_name }}</td>
                <td>{{ $record->address }}</td>
                <td>{{ $record->city }}</td>
                <td>{{ $record->state }}</td>
                <td>{{ $record->payment_mode }}</td>
                <td>{{ $record->weight }} Kg</td>
                <td>{{ $record->cash_cod }}</td>
                <td>Rs. {{ $record->price }}</td>
                <td>{{ date('d-m-Y', strtotime($record->courier_date)) }}</td>
                <td>@if($record->is_delivery == 0) <span class="label label-warning"> No </span> @else <span class="label label-success"> Yes </span> @endif</td>
            </tr>
            @endforeach
        </tbody>
        @if(count($data)!=0)
            <tfoot>
                <tr>
                    <th colspan="8" style="text-align:right">Overall Total:</th>
                    <th>{{ $total_weight }} Kg</th>
                    <th>Rs. {{ number_format($total_cod,2) }}</th>
					<th colspan="3">Rs. {{ number_format($total_price,2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>
