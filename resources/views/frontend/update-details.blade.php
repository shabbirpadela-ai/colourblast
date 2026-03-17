@extends('frontend.layouts.app')

@section('content')

<section class="header-bottom hb-update">
</section>

<section class="update-pass-sec">
    <!--<div class="accountBox">-->
    <!--    <div class="update-details-h">-->
    <!--        <h1>Update Details</h1>-->
    <!--    </div>-->
    <!--    <div class="accountRow">-->
    <!--      <div class="accountCol">-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">Old Password</label>-->
    <!--          <input type="password" class="accountInput" placeholder="Old Password">-->
    <!--        </div>-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">Confirm Password</label>-->
    <!--          <input type="password" class="accountInput" placeholder="Confirm Password">-->
    <!--        </div>-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">New Email</label>-->
    <!--          <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="accountCol">-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">New Password</label>-->
    <!--          <input type="password" class="accountInput" placeholder="New Password">-->
    <!--        </div>-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">Old Email</label>-->
    <!--          <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">-->
    <!--        </div>-->
    <!--        <div class="accountField">-->
    <!--          <label class="accountLabel">Confirm Email</label>-->
    <!--          <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--    <div class="accountBtnWrap">-->
    <!--      <button class="accountUpdateBtn">UPDATE</button>-->
    <!--    </div>-->
    <!--</div>-->
    
    
    <div class="accountBox">
        <div class="update-details-h">
            <h1>Update Details</h1>
        </div>
    
        <form class="password_update" method="POST" action="{{ route('password_update') }}">
        @csrf
        
          <div class="accountRow">
            
            <div class="accountCol">
        
              <div class="accountField">
                <label class="accountLabel">Old Password</label>
                <input type="password" id="old_password" name="old_password" class="accountInput" placeholder="Old Password" required>
                <span class="required_error" id="old_password_error">This field is required</span>
              </div>
        
              <div class="accountField">
                <label class="accountLabel">Confirm Password</label>
                <input type="password" id="password-confirm" name="password_confirmation" class="accountInput" placeholder="Confirm Password" required>
                <span class="required_error" id="password-confirm_error">This field is required</span>
              </div>
        
              <div class="accountField">
                <label class="accountLabel">New Email</label>
                <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">
              </div>
        
            </div>
        
            <div class="accountCol">
        
              <div class="accountField">
                <label class="accountLabel">New Password</label>
                <input type="hidden" name="email" value="{{ $user->email }}">
                <input type="password" id="password" name="password" class="accountInput" placeholder="New Password" required>
                <span class="required_error" id="password_error">This field is required</span>
              </div>
        
              <div class="accountField">
                <label class="accountLabel">Old Email</label>
                <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">
              </div>
        
              <div class="accountField">
                <label class="accountLabel">Confirm Email</label>
                <input type="email" class="accountInput" placeholder="Leave blank if not updating Email">
              </div>
        
            </div>
        
          </div>
        
          <div class="accountBtnWrap">
            <button class="accountUpdateBtn password-update-btn">UPDATE</button>
          </div>
        
        </form>
    </div>
</section>


<script>
    $('.password-update-btn').click(function(e){

    e.preventDefault();

    if($('#old_password').val() == ""){
        $('#old_password_error').show();
        return false;
    }else{
        if($('#old_password').val().length >= 8){
            $('#old_password_error').hide();
        }else{
            $('#old_password_error').text('Password must be 8 characters');
            $('#old_password_error').show();
            return false;
        }
    }

    if($('#password').val() == ""){
        $('#password_error').show();
        return false;
    }else{
        if($('#password').val().length >= 8){
            $('#password_error').hide();
        }else{
            $('#password_error').text('Password must be 8 characters');
            $('#password_error').show();
            return false;
        }
    }

    if($('#password-confirm').val() == ""){
        $('#password-confirm_error').show();
        return false;
    }else{
        if($('#password-confirm').val().length >= 8){
            $('#password-confirm_error').hide();
        }else{
            $('#password-confirm_error').text('Password must be 8 characters');
            $('#password-confirm_error').show();
            return false;
        }
    }

    if($('#password').val() == $('#old_password').val()){
        $('#password_error').text('The new password cannot be the same as the old password.');
        $('#password_error').show();
        return false;
    }else{
        $('#password-confirm_error').hide();
    }

    if($('#password').val() != $('#password-confirm').val()){
        $('#password-confirm_error').text('Passwords do not match');
        $('#password-confirm_error').show();
        return false;
    }else{
        $('#password-confirm_error').hide();
    }

    var old_password = $('#old_password').val();

    $.ajax({
        url: '{{ url("password_verify")}}',
        type: 'POST',
        data: { old_password: old_password, _token: $('meta[name="csrf-token"]').attr('content') },

        success: function(response) {

            if(response == true){
                $('.password_update').submit();
            }

        }
    });

});
</script>


@endsection