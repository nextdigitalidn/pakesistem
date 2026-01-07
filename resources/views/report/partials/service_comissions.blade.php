<div class="table-responsive table-striped">
    <table class="table table-striped" id="incentive" style="width: 100%;">
    <thead>
        <tr>
            <th style="width: 30%">@lang('messages.date')</th>
            <th style="width: 20%">@lang('sale.invoice_no')</th>
            <th style="width: 40%">@lang('repair::lang.job_sheet_no')</th>
            <th style="width: 30%">@lang('repair::lang.technician')</th>
            <th style="width: 100%;">@lang('sale.product')</th>
            <th>@lang('lang_v1.quantity')</th>
            <th>Device</th>
            <th>Store</th>
            <th>Incentive</th>
        </tr>
    </thead>
    <tfoot>
        <tr class="bg-gray font-17 footer-total text-center">
            <td colspan="5"><strong>@lang('sale.total'):</strong></td>
            <td id="sslo_quantity"></td>
            <td id="sslo_device"></td>
            <td id="sslo_location"></td>
            <td><span class="display_currency" id="sslo_commisions" data-currency_symbol ="true"></span></td>
        </tr>
    </tfoot>
</table>
</div>

