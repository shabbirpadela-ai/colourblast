@extends('parent.layouts.app')

@section('content')
<style>
    .table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
        line-height: 0.7;
        border-top: 1px solid #ddd;
        font-size: 15px;
        background: #00aad5;
    }
    .table{
        width: 92%;
        margin: 60px 50px 10px;
    }
    .slip-order ul {
        padding-left: 310px;
        list-style: none;
    }
    .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
        font-weight: 500;
    }

    .back_button{
        font-size: 20px;
        background: #000000;
        padding: 8px 30px;
        color: #fff;
        cursor: pointer;
        border: none;
        border-radius: 15px;
        font-family: Fatfrank3;
        text-decoration: none;
    }
    
    .topPart-print {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .pr-btns{
        display: block;
    }
</style>
<section class="order-green">
    <div class="container">
        <div class="topPart-print">
            <a class="back_button" href="{{ route('parentDashbaord') }}" target="_blank">Back</a>
            <div class="pr-btns">
                <a href="{{ route('print') }}" target="_blank"><button>Print</button></a>
                <a href="{{ route('download-pdf') }}"><button>DownloadPDF</button></a>
            </div>
        </div>
        <div class="receipt-order">
            <h2>RECEIPT</h2>
            <h2>ORDER <span>#</span> 9987</h2>
        </div>
        <div class="rec-list">
            <ul>
                <li>Billed To:</li>
                <li>Name: {{ $parent->first_name ?? "" }} {{ $parent->last_name ?? "" }}</li>
                <li>Email: {{ $parent->email ?? "" }}</li>
                <li>Phone: {{ $parent->phone ?? "" }}</li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="order-slip">
            <div class="ordslip-h">
                <h1>ORDER SUMMARY</h1>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="slip-payment">
                        <ul>
                            <li>Payment Mode: STRIPE</li>
                            <li>Transaction ID: pi_3Pf9SrFW4bAyax6d0Yj9jm52</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="slip-order">
                        <ul>
                            <li>Order Date:</li>
                            <li>{{ $parent->created_at }}</li>
                        </ul>
                    </div>
                </div>
            </div> 
            <table class="table">
                <thead>
                    <tr>
                        <td><strong>Child Name</strong></td>
                        <td><strong>Class</strong></td>
                        <td><strong>Entry Fee</strong></td>
                        <td><strong>Hat Size</strong></td>
                        <td><strong>Tshirt Size</strong></td>
                        <td><strong>Merch Amount</strong></td>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp 
                    @if($childs)
                        @foreach($childs as $child)
                            @php $subtotal = $school->child_entry_fee + $subtotal + $child->tshirt_price + $child->hat_price @endphp
                            <tr>
                                <td>{{ $child->first_name}} {{ $child->last_name }}</td>
                                <td>{{ $child->class_1_name ?? "" }}{{ $child->class_2_name ? ", " .$child->class_2_name : ""}}{{ $child->class_3_name ? ", " .$child->class_3_name : ""}}{{ $child->class_4_name ? ", " .$child->class_4_name : ""}}</td> 
                                <td>${{ $school->child_entry_fee ?? '' }}</td> 
                                <td>{{ $child->hat_size  ?? ''}}</td> 
                                <td>{{ $child->tshirt_size  ?? ''}}</td> 
                                <td>{{ $child->tshirt_price + $child->hat_price }}</td> 
                            </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td class="thick-line"></td>
                        <td class="thick-line"></td>
                        <td class="thick-line"></td>
                        <td class="thick-line"></td>
                        <td class="thick-line"></td>
                        <td class="thick-line text-center"><strong>Subtotal</strong></td>
                        <td class="thick-line">${{ $subtotal ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection