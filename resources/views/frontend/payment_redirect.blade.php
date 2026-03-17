@extends('frontend.layouts.app')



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
                <input type="hidden" name="campaign_name" value="{{ $school->campaign_name }}">
                <input type="hidden" name="school_id" value="{{ $school->id }}">
                <input type="hidden" name="parent_id" value="{{ $Parent->id }}">
                <input type="hidden" name="total_amount" value="{{ $total_amount }}">
                <input type="hidden" name="payment_type" value="registration">

                <button type="submit" id="payment_redirect_button" style="display: none;">Redirect to Payment</button>
            </form>
            <script>
                document.getElementById('payment_redirect_form').submit();
            </script>           
        </div> 

</div>

</section>
 

@endsection