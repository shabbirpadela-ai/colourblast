@extends('frontend.layouts.app')

@section('content')

<section class="st-sec">
    <div class="container">
        <h1 class="st-h" title="Student Parent Registration"></h1>
    </div>
</section>

<section class="close-sec">
    <div class="container">
        <h1 class="close-h">Registrations are now Closed ({{ \Carbon\Carbon::parse($school->registration_end_date)->format('F j, Y') }})
        </h1>
    </div>
</section>

@endsection