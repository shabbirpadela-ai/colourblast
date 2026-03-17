@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Students List</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table class="table table-striped">

                        <thead>

                          <tr>

                            <th> Student Name </th>
                            <th> Class 1 </th> 
                            <th> Class 2 </th> 
                            <th> Fundraising Goal </th> 
                            <th> Nickname </th> 
                            <th> Shirt <small>(Size-Qty-Price)</small></th>
                            <th> Hat <small>(Size-Qty-Price)</small></th>
                            <th> Parent Name</th>
                            <th> School Name</th>
                          </tr>

                        </thead>

                        <tbody>

                          @if($students)

                            @foreach($students as $student)

                              <tr> 

                                <td> {{ $student->first_name.' '.$student->last_name }} </td>

                                <td> {{ $student->class_1 }} </td>
                                <td> {{ $student->class_2 }} </td> 
                                <td> ${{ $student->fundraising_goal }} </td> 
                                <td> {{ $student->nickname }} </td> 
                                <td> {{ $student->tshirt_size }}-{{ $student->tshirt_qty ?? 0 }}-{{ $student->tshirt_price ?? 0 }}</td> 
                                <td> {{ $student->hat_size }}-{{ $student->hat_qty ?? 0 }}-{{ $student->hat_price ?? 0 }}</td>
                                <td> @if ($student && $student->parent) 
                                      {{ $student->parent->first_name.' '.$student->parent->last_name }}
                                      @endif 
                                  </td> 
                                <td> {{ $student->school->campaign_name }} </td> 

                                 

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