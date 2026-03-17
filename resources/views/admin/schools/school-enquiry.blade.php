@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">School Enquiry</h4> 

                    </p>

                    <div class="table-responsive">

                      <table class="table table-striped">

                        <thead>

                          <tr>

                            <th> School Club/Name </th>

                            <th> Organisation Type </th>

                            <th> No. of Paticitpants </th>

                            <th> Year Level </th>

                            <th> Address </th> 

                            <th> Street </th> 

                            <th> City </th> 

                            <th> State </th> 

                            <th> First Name </th> 

                            <th> Last Name </th> 

                            <th> Phone </th> 

                            <th> Email </th> 

                            <th> Role </th> 

                            <th> Enquiry </th> 

                          </tr>

                        </thead>

                        <tbody>

                          @if($schools) 

                            @foreach($schools as $key=>$enquiry)

                              <tr>

                                <td> {{ $enquiry->school_name ?? ''}} </td>

                                <td> {{ $enquiry->organisation_type ?? '' }} </td>

                                <td> {{ $enquiry->no_of_participants ?? '' }} </td>

                                <td> {{ $enquiry->year_level ?? '' }} </td>

                                <td> {{ $enquiry->address ?? '' }} </td>

                                <td> {{ $enquiry->street ?? '' }} </td>

                                <td> {{ $enquiry->city ?? '' }} </td>

                                <td> {{ $enquiry->state ?? '' }} </td>

                                <td> {{ $enquiry->first_name ?? '' }} </td>

                                <td> {{ $enquiry->last_name ?? '' }} </td>

                                <td> {{ $enquiry->phone ?? '' }} </td>

                                <td> {{ $enquiry->email ?? '' }} </td>

                                <td> {{ $enquiry->role ?? '' }} </td>

                                <td> {{ $enquiry->enquiry ?? '' }} </td>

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