<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-default tw-border-none tw-shadow-none">
			<div class="panel-body tw-p-0">
				
                <!-- Summary Grid Modern -->
                <div class="tw-grid tw-grid-cols-2 md:tw-grid-cols-4 tw-gap-4 tw-mb-4 tw-p-4 tw-bg-gray-50 tw-rounded-xl">
                    
                    <!-- Item Count -->
                    <div class="tw-flex tw-flex-col">
                        <span class="tw-text-xs tw-text-gray-500 tw-font-medium">@lang('sale.item')</span>
                        <span class="total_quantity tw-text-lg tw-font-bold tw-text-gray-800">0</span>
                    </div>

                    <!-- Total Amount -->
                    <div class="tw-flex tw-flex-col">
                        <span class="tw-text-xs tw-text-gray-500 tw-font-medium">@lang('sale.total')</span>
                        <span class="price_total tw-text-lg tw-font-bold tw-text-gray-800">0</span>
                    </div>

                    <!-- Empty Space for Desktop -->
                    <div class="tw-hidden md:tw-block tw-col-span-2"></div>
                </div>

                <!-- Tax, Discount, Shipping Section -->
                <div class="tw-border-t tw-border-gray-100 tw-pt-4 tw-px-4">
                    <div class="tw-grid tw-grid-cols-3 tw-gap-4">
                        
                        <!-- Discount -->
                        <div class="tw-flex tw-flex-col">
							@php
								$is_discount_enabled = $pos_settings['disable_discount'] != 1 ? true : false;
								$is_rp_enabled = session('business.enable_rp') == 1 ? true : false;
							@endphp
                            @if(!Gate::check('disable_express_checkout') || auth()->user()->can('superadmin'))
                                <span class="@if(!$is_discount_enabled && !$is_rp_enabled) hide @endif">
                                    <div class="tw-flex tw-items-center tw-gap-1 tw-mb-1">
                                        <span class="tw-text-xs tw-font-semibold tw-text-gray-700">
                                            @if($is_discount_enabled)
                                                @lang('sale.discount')
                                            @endif
                                            @if($is_rp_enabled)
                                                {{session('business.rp_name')}}
                                            @endif
                                        </span>
                                        <i class="fas fa-info-circle tw-text-gray-400 tw-text-[10px]" data-toggle="tooltip" title="@lang('tooltip.sale_discount')"></i>
                                        <span class="tw-text-xs tw-text-gray-500">(-)</span>
                                    </div>
                                    
                                    <div class="tw-flex tw-items-center tw-gap-2">
                                        <i class="fas fa-pen tw-text-gray-400 hover:tw-text-primary-600 tw-cursor-pointer tw-text-xs" id="pos-edit-discount" title="@lang('sale.edit_discount')" aria-hidden="true" data-toggle="modal" data-target="#posEditDiscountModal"></i>
                                        <span id="total_discount" class="tw-text-sm tw-font-medium">0</span>
                                    </div>

                                    <input type="hidden" name="discount_type" id="discount_type" value="@if(empty($edit)){{'percentage'}}@else{{$transaction->discount_type}}@endif" data-default="percentage">
                                    <input type="hidden" name="discount_amount" id="discount_amount" value="@if(empty($edit)) {{@num_format($business_details->default_sales_discount)}} @else {{@num_format($transaction->discount_amount)}} @endif" data-default="{{$business_details->default_sales_discount}}">
                                    <input type="hidden" name="rp_redeemed" id="rp_redeemed" value="@if(empty($edit)){{'0'}}@else{{$transaction->rp_redeemed}}@endif">
                                    <input type="hidden" name="rp_redeemed_amount" id="rp_redeemed_amount" value="@if(empty($edit)){{'0'}}@else {{$transaction->rp_redeemed_amount}} @endif">
                                </span>
                            @endif
                        </div>

                        <!-- Order Tax -->
                        <div class="tw-flex tw-flex-col">
                            <span class="@if($pos_settings['disable_order_tax'] != 0) hide @endif">
                                <div class="tw-flex tw-items-center tw-gap-1 tw-mb-1">
                                    <span class="tw-text-xs tw-font-semibold tw-text-gray-700">@lang('sale.order_tax')</span>
                                    <i class="fas fa-info-circle tw-text-gray-400 tw-text-[10px]" data-toggle="tooltip" title="@lang('tooltip.sale_tax')"></i>
                                    <span class="tw-text-xs tw-text-gray-500">(+)</span>
                                </div>

                                <div class="tw-flex tw-items-center tw-gap-2">
                                    <i class="fas fa-pen tw-text-gray-400 hover:tw-text-primary-600 tw-cursor-pointer tw-text-xs" title="@lang('sale.edit_order_tax')" aria-hidden="true" data-toggle="modal" data-target="#posEditOrderTaxModal" id="pos-edit-tax"></i> 
                                    <span id="order_tax" class="tw-text-sm tw-font-medium">
                                        @if(empty($edit))
                                            0
                                        @else
                                            {{$transaction->tax_amount}}
                                        @endif
                                    </span>
                                </div>

                                <input type="hidden" name="tax_rate_id" id="tax_rate_id" value="@if(empty($edit)) {{$business_details->default_sales_tax}} @else {{$transaction->tax_id}} @endif" data-default="{{$business_details->default_sales_tax}}">
                                <input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" value="@if(empty($edit)) {{@num_format($business_details->tax_calculation_amount)}} @else {{@num_format($transaction->tax?->amount)}} @endif" data-default="{{$business_details->tax_calculation_amount}}">
                            </span>
                        </div>

                        <!-- Shipping -->
                        <div class="tw-flex tw-flex-col">
                            <span class="@if($pos_settings['disable_discount'] != 0) hide @endif">
                                <div class="tw-flex tw-items-center tw-gap-1 tw-mb-1">
                                    <span class="tw-text-xs tw-font-semibold tw-text-gray-700">@lang('sale.shipping')</span>
                                    <i class="fas fa-info-circle tw-text-gray-400 tw-text-[10px]" data-toggle="tooltip" title="@lang('tooltip.shipping')"></i>
                                    <span class="tw-text-xs tw-text-gray-500">(+)</span>
                                </div>

                                <div class="tw-flex tw-items-center tw-gap-2">
                                    <i class="fas fa-pen tw-text-gray-400 hover:tw-text-primary-600 tw-cursor-pointer tw-text-xs" title="@lang('sale.shipping')" aria-hidden="true" data-toggle="modal" data-target="#posShippingModal"></i>
                                    <span id="shipping_charges_amount" class="tw-text-sm tw-font-medium">0</span>
                                </div>

                                <input type="hidden" name="shipping_details" id="shipping_details" value="@if(empty($edit)){{""}}@else{{$transaction->shipping_details}}@endif" data-default="">
                                <input type="hidden" name="shipping_address" id="shipping_address" value="@if(empty($edit)){{""}}@else{{$transaction->shipping_address}}@endif">
                                <input type="hidden" name="shipping_status" id="shipping_status" value="@if(empty($edit)){{""}}@else{{$transaction->shipping_status}}@endif">
                                <input type="hidden" name="delivered_to" id="delivered_to" value="@if(empty($edit)){{""}}@else{{$transaction->delivered_to}}@endif">
                                <input type="hidden" name="shipping_charges" id="shipping_charges" value="@if(empty($edit)){{@num_format(0.00)}} @else{{@num_format($transaction->shipping_charges)}} @endif" data-default="0.00">
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Additional Services & Total Payable (Hidden in UI here, handled by form actions usually, but keeping hidden inputs) -->
                @if(in_array('types_of_service', $enabled_modules))
                    <div class="tw-hidden">
                        <b>@lang('lang_v1.packing_charge')(+):</b>
                        <br/>
                        <i class="fas fa-pen cursor-pointer service_modal_btn"></i> 
                        <span id="packing_charge_text">0</span>
                    </div>
                @endif

                <div class="tw-hidden">
                    {{-- Hidden fields that might be needed by JS --}}
                    <small class="hide" id="round_off"><br>(@lang('lang_v1.round_off'): <span id="round_off_text"></span>)</small>
                    <input type="hidden" name="round_off_amount" id="round_off_amount" value=0>
                    <input type="hidden" name="final_total" id="final_total_input" value=0>
                    <span id="total_payable" class="text-success lead text-bold">0</span>
                </div>

			</div>
		</div>
	</div>
</div>

@include('sale_pos.partials.pos_form_actions')

@if(isset($transaction))
	@include('sale_pos.partials.edit_discount_modal', ['sales_discount' => $transaction->discount_amount, 'discount_type' => $transaction->discount_type, 'rp_redeemed' => $transaction->rp_redeemed, 'rp_redeemed_amount' => $transaction->rp_redeemed_amount, 'max_available' => !empty($redeem_details['points']) ? $redeem_details['points'] : 0])
@else
	@include('sale_pos.partials.edit_discount_modal', ['sales_discount' => $business_details->default_sales_discount, 'discount_type' => 'percentage', 'rp_redeemed' => 0, 'rp_redeemed_amount' => 0, 'max_available' => 0])
@endif

@if(isset($transaction))
	@include('sale_pos.partials.edit_order_tax_modal', ['selected_tax' => $transaction->tax_id])
@else
	@include('sale_pos.partials.edit_order_tax_modal', ['selected_tax' => $business_details->default_sales_tax])
@endif

@include('sale_pos.partials.edit_shipping_modal')
