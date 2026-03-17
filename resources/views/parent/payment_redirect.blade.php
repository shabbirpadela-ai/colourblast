@extends('parent.layouts.app')



@section('content')



<section class="reg-banner">

    <div class="container-fluid"></div>

</section>



<section class="map-sec">

    <div class="container">

        <div>

            <p>Redirecting to Payment page......</p>
            <form id="payment_redirect_form" action="{{ route('payment') }}" method="POST">
                @csrf
                <input type="hidden" name="campaign_name" value="{{ $event->event_name }}">
                <input type="hidden" name="total_amount" value="{{ $total_amount }}">
                <input type="hidden" name="donation_id" value="{{ $donation_id }}">
                <input type="hidden" name="payment_type" value="donation">
                <button type="submit" id="payment_redirect_button" style="display: none;">Redirect to Payment</button>
            </form>
            <script>
                document.getElementById('payment_redirect_form').submit();
            </script>           
        </div> 

</div>

</section>
 

@endsection