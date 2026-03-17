@extends('school.layouts.app')

@section('content')
<style>
    .header-bottom {
    padding-bottom: 350px;
    background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headL.png) no-repeat, url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headR.png) no-repeat;
    background-size: 51%;
    background-position: left top, right top;
    position: relative;
    z-index: 1;
    top: -25px;
}
.austin-center-logo {
  text-align: center;
}
.austin-center-logo img {
  width: 20%;
}
.fund-bar {
  display: flex;
  align-items: center;
}
.austin-img {
  width: 17%;
  text-align: center;
  background: #fff;
  border-radius: 50%;
}
.austin-img img {
  width: 100%;
}
.bar-box {
  width: 90%;
  margin: 0 15px;
}
.bar-star {
  width: 10%;
  text-align: center;
}
.bar-flex {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.bar-flex span {
  font-family: Jelle;
  font-weight: 400;
  text-transform: uppercase;
  white-space: nowrap;
  font-size: 15px;
  color: #fff;
}
.bar .progress {
  height: 40px;
  border-radius: 50px;
  background: #fff;
}
.cir-img {
    width: 10%;
    text-align: center;
    background: unset;
    border-radius: unset;
}
.fund3-purp .container-fluid .row .col-lg-12{
    padding: 0;
}
.prp1-h h1 {
    font-size: 125px;
}
</style>


<section class="organisation-top lead-main-top">
    <div class="container">
        <div class="organ-top-img">
            <img src="{{ $school->school_logo ?? "" }}" alt="">
        </div>
    </div>
</section>

<section class="fund3-purp">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="container-table-2">
                    <div class="toggle-purple lead-main2 lead2-class">
                        <div class="prp1">
                            <div class="prp1-h">
                                <h1>FUNDRAISER LEADER BOARD</h1>
                            </div>
                            <div class="prp1-lists">
                                @for($i =0; $i < 5; $i++)
                                    <div class="prp1-input"> 
                                        @if(isset($class_donations[$i]))
                                            <input type="text" class="prp1-i1" value="${{ $class_donations[$i]->total_amount }}" readonly>  
                                            <input type="text" class="prp1-i2" value="{{ $class_donations[$i]->first_name }} {{ substr( $class_donations[$i]->last_name, 0, 1) }}, {{ $class_donations[$i]->class_name }} " readonly>
                                        @else
                                            <input type="text" class="prp1-i1" value="$-" readonly>
                                            <input type="text" class="prp1-i2" value="Awaiting Donation" readonly> 
                                        @endif  
                                    </div>
                                @endfor 
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>

<section class="hmf-sec fund3hmf">
    <div class="container-fluid">
        <div class="hmf-back lead-main-green">
            <div class="hmf-h">
                <h1>HELP US FUNDRAISE
                </h1>
            </div>
            <div class="hmf-p">
                <p>We are fundraising this year to be able to build a new building for our senior school.
                </p>
            </div>
            <div class="hmf-btn">
                <a href="{{ url('/organisation/?id='. base64_encode($school->id))}}"><button>ORGANISATION PAGE</button></a>
            </div>
            <div class="fund-bar">
                <div class="cir-img">
                    <img src="{{ $school->school_logo ?? "" }}" alt="">
                </div>
                <div class="bar-box">
                    <div class="bar-flex">
                        <span>
                            Funds Raised ${{ $school_donation->funds_raised ?? "0" }}
                        </span>
                        <span>
                            Goal ${{ $event->fundraising_goal ?? "0" }}
                        </span>
                    </div>
                    <div class="bar">
                        <div class="progress">
                            @php
                                $goal = $event != null ? $event->fundraising_goal : 1;
                                $raised = $school_donation ? $school_donation->funds_raised : 0;
                                $percentage = $goal > 0 ? round(($raised * 100) / $goal) : 0;
                            @endphp
                            <div class="progress-bar"
                                style="width: {{ $percentage }}%; background-color:#F32085; position: relative; text-align: center; color: white; font-weight: bold;"
                                role="progressbar"
                                aria-valuenow="{{ $raised ?? '' }}"
                                aria-valuemin="0"
                                aria-valuemax="{{ $goal ?? '' }}">
                                {{ $percentage }}%
                            </div>                            
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection