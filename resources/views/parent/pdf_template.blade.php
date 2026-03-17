<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receipt</title>
<style>
    @import url("https://fonts.googleapis.com/css2?family=Anton&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap");
    body {
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #6BBE45; /* Green background */
        color: #000;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/fat-frank-heavy.otf);
      font-family: Fatfrank1;
      font-weight: 400;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/fonnts.com-FatFrank_Heavy-1.otf);
      font-family: Fatfrank2;
      font-weight: 500;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/fonnts.com-FatFrank_Heavy-1.ttf);
      font-family: Fatfrank3;
      font-weight: 600;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/Jellee-Roman.otf);
      font-family: Jelle;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/Montserrat-Italic-VariableFont_wght.ttf);
      font-family: Montserrat-i;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/Montserrat-VariableFont_wght.ttf);
      font-family: Montserrat;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/OpenSans-Italic-VariableFont_wdthwght.ttf);
      font-family: OpenSans-i;
    }
    
    @font-face {
      src: url(https://initialdemo.com/colourBlast/public/fonts/OpenSans-VariableFont_wdthwght.ttf);
      font-family: OpenSans;
    }
    
    @font-face {
      font-family: "Have Heart Two";
      src: url("https://initialdemo.com/colourBlast/public/fonts/have-heart-two.otf") format("opentype");
      font-weight: normal;
      font-style: normal;
    }

    .container {
        width: 80%;
        margin: 30px auto;
        background-color: #6BBE45;
        padding: 30px;
        border-radius: 10px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #fff;
        padding-bottom: 10px;
        color: #fff;
        font-family: 'Segoe UI', sans-serif;
    }

    .header h2 {
        color: white;
        font-family: "Have Heart Two";
        font-size: 100px;
        font-weight: 300;
        margin: 0;
    }

    .header .order-number {
        color: white;
        font-family: "Have Heart Two";
        font-size: 100px;
        font-weight: 300;
    }
    
    .order-number span{
        font-family: sens,serif;
        font-size: 45px;
        font-weight: 900;
        padding-right: 4px;
    }

    .billed-to {
        margin-top: 20px;
        color: #fff;
        line-height: 1.8;
    }
    
    .billed-to p{
        color: #333;
        font-weight: 700;
        list-style: none;
        font-size: 25px;
        margin: 0;
    }

    /*.summary-section {*/
    /*    background-color: #00AEEF; */
    /*    color: #fff;*/
    /*    margin-top: 30px;*/
    /*    border-radius: 8px;*/
    /*    padding: 25px;*/
    /*}*/
    
    .summary-section{
        background-image: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/order-summary.png);
        background-repeat: no-repeat;
        background-size: 100% 100%;
        width: 100%;
        padding: 20px;
        margin-top: 50px;
    }

    .summary-section h3 {
        text-align: center;
        font-family: "Have Heart Two";
        font-size: 140px;
        color: #fff;
        font-weight: 400;
        line-height: 0;
        margin: 0px 0 115px;
    }

    .summary-details {
        display: flex;
        justify-content: space-between;
        font-size: 15px;
        margin-bottom: 20px;
    }
    
    .summary-details div{
        color: #333;
        font-weight: 700;
        list-style: none;
        font-size: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: transparent;
        color: #000;
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 8px 10px;
        text-align: left;
        border-bottom: 1px solid #ccc;
        font-size: 14px;
    }

    th {
        background-color: #634583;
        font-weight: bold;
        color: #fff;
        border-bottom: none;
    }
    
    td{
        font-weight: 600 !important;
        font-size: 16px;
    }

    .subtotal {
        text-align: right;
        font-weight: bold;
        padding: 10px 0;
        color: #fff;
        font-size: 18px;
    }

    .footer {
        text-align: center;
        color: #fff;
        margin: 30px 0 40px;
        font-size: 65px;
        font-family: "Have Heart Two";
        font-weight: 400;
        line-height: 0;
    }
    .topPart-print {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .pr-btns{
        display: block;
    }
    .back_button {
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
    .pr-btns button {
        font-size: 20px;
        background: #f83d96;
        padding: 8px 40px;
        color: #fff;
        cursor: pointer;
        border: none;
        border-radius: 15px;
        font-family: Fatfrank3;
    }
</style>
</head>
<body>

<div class="container">
    <div class="topPart-print">
        <a class="back_button" href="{{ route('parentDashbaord') }}" target="_blank">Back</a>
            <div class="pr-btns">
                <a href="{{ route('print') }}" target="_blank"><button>Print</button></a>
                <a href="{{ route('download-pdf') }}"><button>DownloadPDF</button></a>
            </div>
    </div>
    <!-- Header -->
    <div class="header">
        <h2>RECEIPT</h2>
        <div class="order-number">ORDER <span>#</span>9987</div>
    </div>

    <!-- Billed Info -->
    <div class="billed-to">
        <p><strong>Billed To:</strong></p>
        <p>Name: {{ $parent->first_name ?? "" }} {{ $parent->last_name ?? "" }}</p>
        <p>Email: {{ $parent->email ?? "" }}</p>
        <p>Phone: {{ $parent->phone ?? "" }}</p>
    </div>

    <!-- Order Summary -->
    <div class="summary-section">
        <h3>ORDER SUMMARY</h3>
        <div class="summary-details">
            <div>
                <p>Payment Mode: <strong>STRIPE</strong></p>
                <p>Transaction ID: <strong>pi_3Pf9SrFW4bAyax6d0Yj9jm52</strong></p>
            </div>
            <div style="text-align:right;">
                <p>Order Date:</p>
                <p><strong>{{ $parent->created_at }}</strong></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Child Name</th>
                    <th>Class</th>
                    <th>Entry Fee</th>
                    <th>Hat Size</th>
                    <th>Tshirt Size</th>
                    <th>Merch Amount</th>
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
            </tbody>
        </table>

        <p class="subtotal">Subtotal: ${{ $subtotal ?? 0 }}</p>
    </div>

    <div class="footer">
        Thank you for your order!
    </div>
</div>

</body>
</html>
