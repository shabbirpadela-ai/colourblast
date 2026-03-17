@extends('admin.layouts.app')



@section('content')     

<style>
  .required_error {
    color: red;
    font-size: smaller;
  }
</style>



        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Edit User</h4> 



                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    @if ($errors->any())
                      <div class="alert alert-danger"> 
                        @foreach ($errors->all() as $error)
                            {{ $error }} <br>
                        @endforeach 
                      </div>
                  @endif


                    <form class="forms-sample" method="POST" action="{{ url('/admin/users/update') }}" enctype="multipart/form-data">

                      @csrf

                      <div class="form-group">

                        <label for="First Name">First Name</label>

                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required="required" value="{{ $name ? $name[0] : old('first_name') }}">

                      </div>

                      <div class="form-group">

                        <label for="Last Name">Last Name</label>

                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required="required" value="{{ $name ? $name[1] : old('last_name') }}">

                      </div>

                      <div class="form-group">

                        <label for="Role">Role</label>

                        <select class="form-control" id="role" name="role" required="required"> 

                          <option value="">Please select</option>

                          <option value="parent" {{ $user->role == 'parent' ? 'selected' : '' }}>Participant/Parent</option>

                          <option value="school" {{ $user->role == 'school' ? 'selected' : '' }}>School/Club</option>

                        </select>

                      </div>

                      <div class="form-group">

                        <label for="Email">Email</label>

                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required="required" value="{{ $user->email ? $user->email : old('email') }}">

                      </div> 

                      <input type="hidden" name="user_id" value="{{ $user->id }}" /> 

                      <button type="submit" class="btn btn-primary me-2">Submit</button>

                      <button class="btn btn-light">Cancel</button>

                    </form>

                  </div>

                </div>

              </div>

            </div>

          </div>
@endsection