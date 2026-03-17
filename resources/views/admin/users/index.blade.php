@extends('admin.layouts.app')

@section('content')
<style>
  svg {
    width: 3%;
}
  </style>
        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Users List</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table class="table table-striped">

                        <thead>

                          <tr>

                            <th> Name </th> 

                            <th> Email </th> 

                            <th> Role </th>

                            <th> Created Date </th> 
                            <th> Action </th> 

                          </tr>

                        </thead>

                        <tbody>

                          @if($users)

                            @foreach($users as $user)

                              <tr>

                                <td> {{ $user->name }} </td>   
                                <td> {{ $user->email }} </td>   
                                <td> {{ ucfirst($user->role) }} </td>   
                                <td> {{ $user->created_at }} </td>   
                                <td> 
                                    <a href="{{ url('admin/users/edit/'. $user->id )}}" class="btn btn-primary btn-sm"><i class="mdi mdi-receipt-text-edit"></i></a>&nbsp;&nbsp;
                                    <a href="{{ url('admin/users/delete/'. $user->id)}}" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can-outline"></i></a>
                                </td>   

                              </tr>

                            @endforeach

                          @endif 

                        </tbody>

                      </table> 
                        {{ $users->links() }} 
                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>



@endsection