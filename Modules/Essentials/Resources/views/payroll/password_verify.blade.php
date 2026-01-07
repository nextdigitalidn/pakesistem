<div class="modal-dialog modal-lg" data-keyboard="false" data-backdrop="static" id="modalViewPayroll" role="document">
    <div class="modal-content">
    </div>
</div>

<div class="modal-dialog modal-sm" id="showVerifyModal" role="document">
    <div class="modal-content">
        <div class="modal-header no-print">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title no-print">
               Verifikasi Kata Sandi
            </h4>
      </div>
      <div class="modal-body">
        <label for="verify_password">Masukan Kata Sandi</label>
        <form id="checkVerify">
        <div class="input-group">
            
            <input type="password" id="verify_password" name="verify_password" class="form-control">
            <input type="hidden" id="payroll_id" name="payroll_id" value="{{ $payrollId }}" class="form-control">
            <input type="hidden" id="user_id" name="user_id" value="{{ auth()->user()->id }}" class="form-control">
            <span class="input-group-btn">
                 <button class="btn btn-warning do-check">Lihat</button>
            </span>
           
         </div>
      </div>
    </form>
      <div class="modal-footer no-print">
          
      </div>
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<style type="text/css">
  #payroll-view>thead>tr>th, #payroll-view>tbody>tr>th,
  #payroll-view>tfoot>tr>th, #payroll-view>thead>tr>td,
  #payroll-view>tbody>tr>td, #payroll-view>tfoot>tr>td {
      border: 1px solid #1d1a1a;
  }

  .hide {
    display: none !important;
  }
</style>

    <script type="text/javascript">

        $('#checkVerify').on('submit',function(e){
            e.preventDefault();
            let password = $('#verify_password').val();
            let payroll_id = $('#payroll_id').val();
            let employee_id = $('#user_id').val();
    
            $.ajax({
              url: "{{action('\Modules\Essentials\Http\Controllers\PayrollController@checkingPasswordForPayroll')}}",
              type:"POST",
              data:{
                "_token": "{{ csrf_token() }}",
                verify_password : password,
                payroll_id : payroll_id,
                employee_id : employee_id
              },
              success:function(response){
               
               // console.log(response);
                if (response.success == true) {
                    toastr.success(response.msg);
                    $.ajax({
                        url: "{{action('\Modules\Essentials\Http\Controllers\PayrollController@show', $payrollId)}}",
                        data:{
                        "_token": "{{ csrf_token() }}",
                },
                success: function(res) {
                    console.log('call second')
                    $('#modalViewPayroll').html(res).modal({backdrop: 'static', keyboard: false, show: true});
                    $('#showVerifyModal').html(this).modal({show: false});
                }
                  });
                 
                } else {
                    toastr.error(response.msg);
                }
              }
             });
            });
          </script>