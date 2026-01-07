@php
    $is_mobile = isMobile();
@endphp

<style>
    /* Custom POS Actions CSS */
    .pos-actions-container {
        background: #fff;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
        padding: 15px;
    }

    .pos-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
        border-radius: 50px; /* Pill shape */
        padding: 12px 20px;
        font-weight: 700;
        font-size: 14px;
        color: #fff !important;
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
        white-space: nowrap;
        width: 100%; /* Default full width for grid items */
        min-height: 50px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .pos-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .pos-action-btn i {
        font-size: 18px;
        background: transparent !important; /* Force transparent icon bg */
        color: #fff !important;
        margin: 0 !important; /* Reset margin */
    }

    /* Secondary buttons (smaller) */
    .pos-action-btn-secondary {
        padding: 8px 15px;
        font-size: 12px;
        min-height: 40px;
        border-radius: 10px;
    }

    /* Layout Grid/Flex logic */
    .pos-buttons-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Mobile: 2 columns */
        gap: 8px;
        margin-top: 10px;
    }

    /* Desktop Styles */
    @media (min-width: 768px) {
        .pos-buttons-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }
        .pos-action-btn {
            width: auto; /* Auto width on desktop */
            min-width: 140px; /* Minimum width for consistency */
        }
        .pos-action-btn-main {
            min-width: 180px; /* Bigger main button */
            font-size: 16px;
            padding: 14px 25px;
        }
    }

    /* Mobile specific adjustments */
    @media (max-width: 767px) {
        .pos-action-btn {
            padding: 8px 5px; /* Smaller padding */
            font-size: 12px; /* Smaller font */
            min-height: 40px; /* Smaller height */
            gap: 5px;
        }
        .pos-action-btn i {
            font-size: 14px; /* Smaller icon */
        }
        .pos-action-btn-secondary {
            padding: 6px 10px;
            font-size: 11px;
            min-height: 35px;
            flex: 1; /* Make them flexible to fit in row */
            white-space: nowrap;
        }
        /* Force horizontal layout for secondary buttons */
        .tw-flex-wrap {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 5px; /* Space for scrollbar if needed */
        }
    }

    /* Colors */
    .btn-pay-main { background-color: #001F3E !important; }
    .btn-pay-cash { background-color: #28a745 !important; }
    .btn-pay-ipay88 { background-color: #005ca9 !important; }
    .btn-pay-credit { background-color: #5E5CA8 !important; }
    .btn-pay-card { background-color: #D61B60 !important; }
    .btn-sec-draft { background-color: #6c757d !important; }
    .btn-sec-quote { background-color: #ffc107 !important; color: #000 !important; }
    .btn-sec-suspend { background-color: #fd7e14 !important; }
    .btn-sec-cancel { background-color: #dc3545 !important; }
    
    .btn-sec-quote i, .btn-sec-quote { color: #000 !important; } /* Dark text for yellow button */

    .pos-total-display {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 10px;
    }
    
    @media (min-width: 768px) {
        .pos-total-display {
            margin-bottom: 0;
            margin-left: auto; /* Push to right if flex */
        }
    }
</style>

<div class="row">
    <div class="pos-actions-container">
        
        <div class="tw-flex tw-flex-col md:tw-flex-row md:tw-items-center md:tw-justify-between">
            
            {{-- Top/Left Section: Secondary Actions --}}
            <div class="tw-flex tw-flex-wrap tw-gap-2 tw-mb-3 md:tw-mb-0">
                @if (empty($edit))
                    <button type="button" class="pos-action-btn pos-action-btn-secondary btn-sec-cancel" id="pos-cancel" title="@lang('sale.cancel')"> 
                        <i class="fas fa-window-close"></i> <span>Batal</span>
                    </button>
                @else
                    <button type="button" class="pos-action-btn pos-action-btn-secondary btn-sec-cancel hide" id="pos-delete" @if (!empty($only_payment)) disabled @endif> 
                        <i class="fas fa-trash-alt"></i> <span>@lang('messages.delete')</span>
                    </button>
                @endif

                @if (empty($pos_settings['disable_draft']))
                    <button type="button" class="pos-action-btn pos-action-btn-secondary btn-sec-draft no-print" id="pos-draft" title="@lang('sale.draft')">
                        <i class="fas fa-edit"></i> <span>Konsep</span>
                    </button>
                @endif

                @if (empty($pos_settings['disable_quotation']))
                    <button type="button" class="pos-action-btn pos-action-btn-secondary btn-sec-quote no-print" id="pos-quotation" title="@lang('lang_v1.quotation')">
                        <i class="fas fa-file-alt"></i> <span>Penawaran</span>
                    </button>
                @endif

                @if (empty($pos_settings['disable_suspend']))
                    <button type="button" class="pos-action-btn pos-action-btn-secondary btn-sec-suspend no-print pos-express-finalize" data-pay_method="suspend" title="@lang('lang_v1.tooltip_suspend')">
                        <i class="fas fa-pause"></i> <span>Suspend</span>
                    </button>
                @endif
            </div>

            {{-- Top/Right Section: Total --}}
            <div class="pos-total-display">
                <div class="tw-text-gray-600 tw-font-bold tw-text-sm tw-flex tw-flex-col tw-leading-none">
                    <span>@lang('sale.total'):</span>
                </div>
                <input type="hidden" name="final_total" id="final_total_input" value="0.00">
                <span id="total_payable" class="tw-text-green-700 tw-font-black tw-text-2xl number">0.00</span>
                
                @if (!isset($pos_settings['hide_recent_trans']) || $pos_settings['hide_recent_trans'] == 0)
                    <button type="button" class="tw-ml-3 tw-text-indigo-600 hover:tw-text-indigo-800" data-toggle="modal" data-target="#recent_transactions_modal" id="recent-transactions" title="@lang('lang_v1.recent_transactions')"> 
                        <i class="fas fa-clock fa-lg"></i>
                    </button>
                @endif
            </div>

        </div>

        {{-- Bottom Section: Primary Payment Buttons --}}
        <div class="pos-buttons-wrapper">
            
            {{-- Multi Pay (Pembayaran) --}}
            <button type="button" class="pos-action-btn pos-action-btn-main btn-pay-main no-print" id="pos-finalize" title="@lang('lang_v1.tooltip_checkout_multi_pay')">
                <i class="fas fa-money-check-alt"></i> <span>Pembayaran</span>
            </button>

            {{-- Tunai --}}
            <button type="button" class="pos-action-btn btn-pay-cash no-print pos-express-finalize" data-pay_method="cash" title="@lang('tooltip.express_checkout')">
                <i class="fas fa-money-bill-alt"></i> <span>Tunai</span>
            </button>

            {{-- iPay88 --}}
            @if(!empty($pos_settings['enable_ipay88']))
                <button type="button" class="pos-action-btn btn-pay-ipay88 no-print pos-express-finalize" data-pay_method="ipay88" title="Bayar dengan iPay88">
                    <i class="fas fa-credit-card"></i> <span>iPay88</span>
                </button>
            @endif

            {{-- Kredit --}}
            @if (empty($pos_settings['disable_credit_sale_button']))
                <input type="hidden" name="is_credit_sale" value="0" id="is_credit_sale">
                <button type="button" class="pos-action-btn btn-pay-credit no-print pos-express-finalize" data-pay_method="credit_sale" title="@lang('lang_v1.tooltip_credit_sale')">
                    <i class="fas fa-check"></i> <span>Kredit</span>
                </button>
            @endif

            {{-- Kartu --}}
            <button type="button" class="pos-action-btn btn-pay-card no-print pos-express-finalize" data-pay_method="card" title="@lang('lang_v1.tooltip_express_checkout_card')">
                <i class="fas fa-credit-card"></i> <span>Kartu</span>
            </button>

        </div>
    </div>
</div>