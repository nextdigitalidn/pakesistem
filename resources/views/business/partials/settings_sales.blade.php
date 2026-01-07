<div class="pos-tab-content">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('default_sales_discount', __('business.default_sales_discount') . ':*') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-percent"></i>
                    </span>
                    {!! Form::text('default_sales_discount', @num_format($business->default_sales_discount), ['class' => 'form-control input_number']); !!}
                </div>
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('default_sales_tax', __('business.default_sales_tax') . ':') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-info"></i>
                    </span>
                    {!! Form::select('default_sales_tax', $tax_rates, $business->default_sales_tax, ['class' => 'form-control select2','placeholder' => __('business.default_sales_tax'), 'style' => 'width: 100%;']); !!}
                </div>
            </div>
        </div>
        <!-- <div class="clearfix"></div> -->

        {{--<div class="col-sm-12 hide">
            <div class="form-group">
                {!! Form::label('sell_price_tax', __('business.sell_price_tax') . ':') !!}
                <div class="input-group">
                    <div class="radio">
                        <label>
                            <input type="radio" name="sell_price_tax" value="includes" 
                            class="input-icheck" @if($business->sell_price_tax == 'includes') {{'checked'}} @endif> Includes the Sale Tax
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="sell_price_tax" value="excludes" 
                            class="input-icheck" @if($business->sell_price_tax == 'excludes') {{'checked'}} @endif>Excludes the Sale Tax (Calculate sale tax on Selling Price provided in Add Purchase)
                        </label>
                    </div>
                </div>
            </div>
        </div>--}}
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('item_addition_method', __('lang_v1.sales_item_addition_method') . ':') !!}
                {!! Form::select('item_addition_method', [ 0 => __('lang_v1.add_item_in_new_row'), 1 =>  __('lang_v1.increase_item_qty')], $business->item_addition_method, ['class' => 'form-control select2', 'style' => 'width: 100%;']); !!}
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('amount_rounding_method', __('lang_v1.amount_rounding_method') . ':') !!} @show_tooltip(__('lang_v1.amount_rounding_method_help'))
                {!! Form::select('pos_settings[amount_rounding_method]', 
                [ 
                    '1' =>  __('lang_v1.round_to_nearest_whole_number'), 
                    '0.05' =>  __('lang_v1.round_to_nearest_decimal', ['multiple' => 0.05]), 
                    '0.1' =>  __('lang_v1.round_to_nearest_decimal', ['multiple' => 0.1]),
                    '0.5' =>  __('lang_v1.round_to_nearest_decimal', ['multiple' => 0.5])
                ], 
                !empty($pos_settings['amount_rounding_method']) ? $pos_settings['amount_rounding_method'] : null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('lang_v1.none')]); !!}
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                <br>
                  <label>
                    {!! Form::checkbox('pos_settings[enable_msp]', 1,  
                        !empty($pos_settings['enable_msp']) ? true : false , 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'lang_v1.sale_price_is_minimum_sale_price' ) }} 
                  </label>
                  @show_tooltip(__('lang_v1.minimum_sale_price_help'))
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                <br>
                  <label>
                    {!! Form::checkbox('pos_settings[allow_overselling]', 1,  
                        !empty($pos_settings['allow_overselling']) ? true : false , 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'lang_v1.allow_overselling' ) }} 
                  </label>
                  @show_tooltip(__('lang_v1.allow_overselling_help'))
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('pos_settings[enable_sales_order]', 1, !empty($pos_settings['enable_sales_order']) , [ 'class' => 'input-icheck', 'id' => 'enable_sales_order']); !!} {{ __( 'lang_v1.enable_sales_order' ) }}
                    </label>
                  @show_tooltip(__('lang_v1.sales_order_help_text'))
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('pos_settings[is_pay_term_required]', 1, !empty($pos_settings['is_pay_term_required']) , [ 'class' => 'input-icheck', 'id' => 'is_pay_term_required']); !!} {{ __( 'lang_v1.is_pay_term_required' ) }}
                    </label>
                </div>
            </div>
        </div>

    </div>
    <hr>
    <div class="row">
        <div class="col-md-12"><h4>@lang('lang_v1.commission_agent'):</h4></div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('sales_cmsn_agnt', __('lang_v1.sales_commission_agent') . ':') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-info"></i>
                    </span>
                    {!! Form::select('sales_cmsn_agnt', $commission_agent_dropdown, $business->sales_cmsn_agnt, ['class' => 'form-control select2', 'style' => 'width: 100%;']); !!}
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('cmmsn_calculation_type', __('lang_v1.cmmsn_calculation_type') . ':') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-info"></i>
                    </span>
                    {!! Form::select('pos_settings[cmmsn_calculation_type]', ['invoice_value' => __('lang_v1.invoice_value'), 'payment_received' => __('lang_v1.payment_received')], !empty($pos_settings['cmmsn_calculation_type']) ? $pos_settings['cmmsn_calculation_type'] : null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'id' => 'cmmsn_calculation_type']); !!}
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('pos_settings[is_commission_agent_required]', 1, !empty($pos_settings['is_commission_agent_required']) , [ 'class' => 'input-icheck', 'id' => 'is_commission_agent_required']); !!} {{ __( 'lang_v1.is_commission_agent_required' ) }}
                    </label>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12"><h4>@lang('lang_v1.payment_link') @show_tooltip(__('lang_v1.payment_link_help_text')):</h4></div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('pos_settings[enable_payment_link]', 1, !empty($pos_settings['enable_payment_link']) , [ 'class' => 'input-icheck', 'id' => 'enable_payment_link']); !!} {{ __( 'lang_v1.enable_payment_link' ) }}
                    </label>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <h4>iPay88 Indonesia: <small>(Payment Gateway)</small></h4>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('ipay88_merchant_code', 'Merchant Code:') !!}
                {!! Form::text('pos_settings[ipay88_merchant_code]', $pos_settings['ipay88_merchant_code'] ?? '', ['class' => 'form-control', 'id' => 'ipay88_merchant_code', 'placeholder' => 'Masukkan Merchant Code dari iPay88']); !!}
                <p class="help-block">Merchant Code dari akun iPay88 Anda</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('ipay88_merchant_key', 'Merchant Key:') !!}
                {!! Form::text('pos_settings[ipay88_merchant_key]', $pos_settings['ipay88_merchant_key'] ?? '', ['class' => 'form-control', 'id' => 'ipay88_merchant_key', 'placeholder' => 'Masukkan Merchant Key dari iPay88']); !!}
                <p class="help-block">Merchant Key dari akun iPay88 Anda</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('ipay88_sandbox', 'Mode:') !!}
                {!! Form::select('pos_settings[ipay88_sandbox]', ['1' => 'Sandbox (Testing)', '0' => 'Production (Live)'], isset($pos_settings['ipay88_sandbox']) ? $pos_settings['ipay88_sandbox'] : '1', ['class' => 'form-control', 'id' => 'ipay88_sandbox']); !!}
                <p class="help-block">Pilih Sandbox untuk testing atau Production untuk live</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('ipay88_response_url', 'Response URL (Callback):') !!}
                {!! Form::text('pos_settings[ipay88_response_url]', $pos_settings['ipay88_response_url'] ?? '', ['class' => 'form-control', 'id' => 'ipay88_response_url', 'placeholder' => 'https://yourdomain.com/ipay88/callback']); !!}
                <p class="help-block">URL untuk callback dari iPay88. <strong>Harus bisa diakses dari internet</strong>. Untuk localhost, gunakan ngrok atau sejenisnya.</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('ipay88_return_url', 'Return URL:') !!}
                {!! Form::text('pos_settings[ipay88_return_url]', $pos_settings['ipay88_return_url'] ?? '', ['class' => 'form-control', 'id' => 'ipay88_return_url', 'placeholder' => 'https://yourdomain.com/ipay88/return']); !!}
                <p class="help-block">URL untuk redirect setelah pembayaran. <strong>Harus bisa diakses dari internet</strong>.</p>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                    {!! Form::checkbox('pos_settings[enable_ipay88]', 1, !empty($pos_settings['enable_ipay88']) , [ 'class' => 'input-icheck', 'id' => 'enable_ipay88']); !!} {{ __( 'Aktifkan iPay88 Payment Gateway' ) }}
                    </label>
                </div>
                <p class="help-block">Centang untuk mengaktifkan pembayaran via iPay88 di POS dan Payment Link</p>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 20px;">
        <div class="col-sm-12">
            <h4>Tripay Indonesia: <small>(Payment Gateway)</small></h4>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_api_key', 'API Key:') !!}
                {!! Form::text('pos_settings[tripay_api_key]', $pos_settings['tripay_api_key'] ?? '', ['class' => 'form-control', 'id' => 'tripay_api_key', 'placeholder' => 'Masukkan API Key dari Tripay']); !!}
                <p class="help-block">API Key dari akun Tripay Anda</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_private_key', 'Private Key:') !!}
                {!! Form::text('pos_settings[tripay_private_key]', $pos_settings['tripay_private_key'] ?? '', ['class' => 'form-control', 'id' => 'tripay_private_key', 'placeholder' => 'Masukkan Private Key dari Tripay']); !!}
                <p class="help-block">Private Key dari akun Tripay Anda</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_merchant_code', 'Merchant Code:') !!}
                {!! Form::text('pos_settings[tripay_merchant_code]', $pos_settings['tripay_merchant_code'] ?? '', ['class' => 'form-control', 'id' => 'tripay_merchant_code', 'placeholder' => 'Masukkan Merchant Code dari Tripay']); !!}
                <p class="help-block">Merchant Code dari akun Tripay Anda</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_payment_method', 'Payment Method:') !!}
                {!! Form::select('pos_settings[tripay_payment_method]', [
                    'QRIS' => 'QRIS',
                    'BRIVA' => 'BRI Virtual Account',
                    'BNIVA' => 'BNI Virtual Account',
                    'MANDIRIVA' => 'Mandiri Virtual Account',
                    'BCAVA' => 'BCA Virtual Account',
                    'PERMATAVA' => 'Permata Virtual Account',
                    'ALFAMART' => 'Alfamart',
                    'INDOMARET' => 'Indomaret',
                    'OVO' => 'OVO',
                    'DANA' => 'DANA',
                    'LINKAJA' => 'LinkAja',
                    'SHOPEEPAY' => 'ShopeePay',
                ], $pos_settings['tripay_payment_method'] ?? 'QRIS', ['class' => 'form-control', 'id' => 'tripay_payment_method']); !!}
                <p class="help-block">Metode pembayaran default untuk Tripay</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_sandbox', 'Mode:') !!}
                {!! Form::select('pos_settings[tripay_sandbox]', ['1' => 'Sandbox (Testing)', '0' => 'Production (Live)'], isset($pos_settings['tripay_sandbox']) ? $pos_settings['tripay_sandbox'] : '1', ['class' => 'form-control', 'id' => 'tripay_sandbox']); !!}
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_callback_url', 'Callback URL:') !!}
                {!! Form::text('pos_settings[tripay_callback_url]', $pos_settings['tripay_callback_url'] ?? '', ['class' => 'form-control', 'id' => 'tripay_callback_url', 'placeholder' => 'https://yourdomain.com/tripay/callback']); !!}
                <p class="help-block">URL untuk callback dari Tripay. <strong>Harus bisa diakses dari internet</strong>. Untuk localhost, gunakan ngrok atau sejenisnya.</p>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                {!! Form::label('tripay_return_url', 'Return URL:') !!}
                {!! Form::text('pos_settings[tripay_return_url]', $pos_settings['tripay_return_url'] ?? '', ['class' => 'form-control', 'id' => 'tripay_return_url', 'placeholder' => 'https://yourdomain.com/tripay/return']); !!}
                <p class="help-block">URL untuk redirect setelah pembayaran. <strong>Harus bisa diakses dari internet</strong>.</p>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                {!! Form::checkbox('pos_settings[enable_tripay]', 1, !empty($pos_settings['enable_tripay']) , [ 'class' => 'input-icheck', 'id' => 'enable_tripay']); !!} {{ __( 'Aktifkan Tripay Payment Gateway' ) }}
                <p class="help-block">Centang untuk mengaktifkan pembayaran via Tripay di POS dan Payment Link</p>
            </div>
        </div>
    </div>
</div>