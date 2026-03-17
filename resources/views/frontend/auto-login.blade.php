@extends('parent.layouts.app')



@section('content')



<section class="reg-banner">

    <div class="container-fluid"></div>

</section>



<section class="map-sec">

    <div class="container">

        <div>

            <p>Redirecting to Payment page......</p>
            <form id="auto_login_form" action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="password" value="{{ $password }}"> 
                <button type="submit" id="dashbaord_redirect_button" style="display: none;">Redirect to dashboard</button>
            </form>
            <script>
                document.getElementById('auto_login_form').submit();
            </script>           
        </div> 

</div>

</section>
 

@endsection