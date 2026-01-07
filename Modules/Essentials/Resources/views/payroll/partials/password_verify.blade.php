<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header no-print">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title no-print">
               Verifikasi 
            </h4>
      </div>
      <div class="modal-body">
        verifikasi
      </div>
      <div class="modal-footer no-print">
            <button type="button" class="btn btn-primary" aria-label="Print" onclick="$(this).closest('div.modal-content').find('.modal-body').printThis();">
                <i class="fa fa-light fa-print"></i> @lang( 'messages.print' )
            </button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
      </div>
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<style type="text/css">
  #payroll-view>thead>tr>th, #payroll-view>tbody>tr>th,
  #payroll-view>tfoot>tr>th, #payroll-view>thead>tr>td,
  #payroll-view>tbody>tr>td, #payroll-view>tfoot>tr>td {
      border: 1px solid #1d1a1a;
  }
</style>
