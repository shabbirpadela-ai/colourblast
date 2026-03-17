@extends('admin.layouts.app')

@section('content')
        <div class="content-wrapper">
            <div class="row"> 
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">General Enquiry</h4> 
                    </p>
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th> Name </th>
                            <th> Phone </th>
                            <th> Email</th> 
                            <th> Enquiry </th> 
                          </tr>
                        </thead>
                        <tbody>
                          @if($general) 
                            @foreach($general as $key=>$enquiry)
                              <tr>
                                <td> {{ $enquiry->name ?? ''}} </td>
                                <td> {{ $enquiry->phone ?? '' }} </td>
                                <td> {{ $enquiry->email ?? '' }} </td>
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