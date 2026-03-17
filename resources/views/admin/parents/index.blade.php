@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Parents List</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table class="table table-striped">

                        <thead>

                          <tr>

                            <th> First Name </th>
                            <th> Last Name </th> 
                            <th> Email </th> 
                            <th> Phone </th> 
                            <th> School  Name</th> 

                          </tr>

                        </thead>

                        <tbody>

                          @if($parents)

                            @foreach($parents as $parent)

                              <tr>

                                <td> {{ $parent->first_name }} </td> 
                                <td> {{ $parent->last_name }} </td> 
                                <td> {{ $parent->email }} </td> 
                                <td> {{ $parent->phone }} </td> 
                                <td> {{ $parent->school->campaign_name }} </td> 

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