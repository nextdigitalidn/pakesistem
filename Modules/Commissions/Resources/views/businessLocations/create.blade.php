<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action([\Modules\Commissions\Http\Controllers\BusinessLocationController::class, 'store']), 'method' => 'post', 'id' => 'commissions_add_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'Commissions Settings' )</h4>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            {!! Form::label('name', __( 'invoice.name' ) . ':*') !!}
            {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'invoice.name' ) ]); !!}
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            {!! Form::label('commissions_type', __('Tipe Insentif') . ':') !!}
            {!! Form::select('commissions_type', ['commission_a' => 'System A', 'commission_b' => 'System B', 'commission_c' => 'System C'], null, ['class' => 'form-control', 'id'=>'commissions_type', 'placeholder' => __('messages.please_select'), 'style' => 'width:100%;', 'required']); !!}
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-12">
          <label>Detail Insentif:</label>
          <div id="multi-row-container"></div>
          <button type="button" class="btn btn-success add-row" style="margin-top:10px;">
            <i class="fal fa-plus"></i> Tambah data
          </button>
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-yellow">@lang( 'messages.save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}
  </div>
</div>

<script>
  window.kategoriData = @json($category);
  window.subKategoriData = @json($subCategory);

  function buildOptions(data, selected = null) {
    let html = '<option value="">Pilih data</option>';
    for (const key in data) {
      html += `<option value="${key}"${selected == key ? ' selected' : ''}>${data[key]}</option>`;
    }
    return html;
  }

  function addRow(selectedCat = null, selectedSub = null, percent = '') {
    const categoryOptions = buildOptions(window.kategoriData, selectedCat);
    const subCategoryOptions = buildOptions(window.subKategoriData, selectedSub);

    const newRow = $(`
    <div class="row multi-row-item" style="margin-bottom:10px;">
      <div class="col-sm-4">
        <select name="category[]" class="form-control" required style="width:100%;">${categoryOptions}</select>
      </div>
      <div class="col-sm-4">
        <select name="sub_category[]" class="form-control" required style="width:100%;">${subCategoryOptions}</select>
      </div>
      <div class="col-sm-3">
        <input type="text" name="percent[]" class="form-control percent-input" placeholder="0.00" required value="${percent}">
      </div>
      <div class="col-sm-1">
        <button type="button" class="btn btn-danger remove-row" style="margin-top: 4px; display:none;">
          <i class="fa fa-minus"></i>
        </button>
      </div>
    </div>
  `);

    $('#multi-row-container').append(newRow);

    if ($('.multi-row-item').length > 1) {
      $('.multi-row-item .remove-row').show();
    } else {
      $('.multi-row-item .remove-row').hide();
    }
  }

  $(document).ready(function() {
    addRow();

    $(document).on('click', '.add-row', function() {
      addRow();
    });

    $(document).on('click', '.remove-row', function() {
      $(this).closest('.multi-row-item').remove();
      if ($('.multi-row-item').length === 1) {
        $('.multi-row-item .remove-row').hide();
      }
    });

    $(document).on('keyup', '.percent-input', function() {
      let value = $(this).val().replace(/[^0-9.]/g, '');
      $(this).val(value);
    });

    $('.commissions_add_modal').on('shown.bs.modal', function(e) {
      console.log('modal open');
    });

    $('form#commissions_add_form').validate({
      submitHandler: function(form, event) {
        event.preventDefault();
        var data = $(form).serialize();

        $.ajax({
          method: 'POST',
          url: $(form).attr('action'),
          dataType: 'json',
          data: data,
          beforeSend: function(xhr) {
            __disable_submit_button($(form).find('button[type="submit"]'));
          },
          success: function(result) {
            if (result.success == true) {
              $('div.commissions_add_modal').modal('hide');
              $('div.commissions_edit_modal').modal('hide');
              toastr.success(result.msg);
              $('#comissions_settings_table').DataTable().ajax.reload();
            } else {
              toastr.error(result.msg);
            }
          },
        });
      },
    });

    $('.commissions_add_modal, .commissions_edit_modal').on('hidden.bs.modal', function() {
      console.log('closed');
      $('#multi-row-container').empty();
      // addRow();
      $('form#commissions_add_form')[0].reset();
    });

  });
</script>
