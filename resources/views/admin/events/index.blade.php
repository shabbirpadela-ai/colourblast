@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Events List</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table class="table table-striped">

                        <thead>

                          <tr>

                            <th> Event Logo </th>

                            <th> Event Name </th>

                            <th> Event Date</th>

                            <th> Event URL </th>

                            <th> Fundraising Goal </th>
                            
                            <th> Registration Start Date </th>

                            <th> Registration Close Date </th>

                            <!-- <th> Action </th>  -->

                          </tr>

                        </thead>

                        <tbody>

                          @if($events)

                            @foreach($events as $event)

                              <tr>

                                <td class="py-1"> <img src="{{ $event->logo_path ?? '' }}" alt="image" /></td>

                                <td> {{ $event->event_name }} </td>

                                <td> {{ $event->event_date }} </td>

                                <td> {{ $event->url }} </td>

                                <td> ${{ $event->fundraising_goal }} </td>

                                <td> {{ $event->registration_start_date }} </td>

                                <td> {{ $event->registration_close_date }} </td> 

                                <!-- <td> 

                                    <a href="{{ url('admin/school/view/'. $event->id )}}" class="btn btn-primary btn-sm"><i class="mdi mdi-receipt-text-eye"></i></a>&nbsp;&nbsp;

                                    <a href="{{ url('admin/school/delete/'. $event->id)}}" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can-outline"></i></a>

                                </td> -->

                              </tr>

                            @endforeach

                          @endif 

                        </tbody>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>



@endsection