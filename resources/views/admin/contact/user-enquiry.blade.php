@extends('admin.layouts.app')

@section('content')
        <div class="content-wrapper">
            <div class="row"> 
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">User Enquiry</h4> 
                    </p>
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th> Organisation Name </th>
                            <th> First Name </th> 
                            <th> Last Name </th> 
                            <th> Phone </th> 
                            <th> Email </th> 
                            <th> Registered First Name </th> 
                            <th> Registered Last Name </th>
                            <th> Enquiry </th> 
                          </tr>
                        </thead>
                        <tbody>
                          @if($user) 
                            @foreach($user as $key=>$enquiry)
                              <tr>
                                <td> {{ $enquiry->org_name ?? ''}} </td>
                                <td> {{ $enquiry->first_name ?? '' }} </td>
                                <td> {{ $enquiry->last_name ?? '' }} </td>
                                <td> {{ $enquiry->phone ?? '' }} </td>
                                <td> {{ $enquiry->email ?? '' }} </td>
                                <td> {{ $enquiry->reg_first_name ?? '' }} </td>
                                <td> {{ $enquiry->reg_last_name ?? '' }} </td>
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