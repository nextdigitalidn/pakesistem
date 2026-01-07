@inject('request', 'Illuminate\Http\Request')
    <!-- Content Header (Page header) -->
    <style>
        .main-header-custom {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* Emerald green gradient */
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 10px 20px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-custom-header {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff !important;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            text-decoration: none !important;
        }
        .btn-custom-header:hover {
            background: rgba(255,255,255,0.2);
            color: #fff !important;
        }
        .subscription-badge {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            padding: 5px 15px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(37, 117, 252, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
            flex-wrap: wrap;
            white-space: nowrap;
        }
        @media (max-width: 767px) {
            .subscription-badge {
                padding: 2px 4px !important;
                gap: 3px !important;
                font-size: 8px !important;
                border-radius: 12px !important;
                max-width: calc(100vw - 100px);
                overflow: hidden;
                flex-shrink: 1;
            }
            .subscription-info {
                display: flex;
                flex-direction: column;
                gap: 0;
                min-width: 0;
                flex-shrink: 1;
            }
            .subscription-label {
                font-size: 7px !important;
                line-height: 1;
                white-space: nowrap;
            }
            .subscription-value {
                font-size: 8px !important;
                line-height: 1;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 60px;
            }
            .subscription-badge i {
                font-size: 9px !important;
                flex-shrink: 0;
            }
            .subscription-divider {
                display: none !important;
            }
            .subscription-extend-btn {
                padding: 1px 4px !important;
                font-size: 8px !important;
                margin-left: 2px !important;
            }
            .main-header-custom {
                padding: 5px 6px !important;
                height: auto;
                min-height: 40px;
                flex-wrap: wrap;
            }
            .header-left, .header-right {
                gap: 4px;
                flex-wrap: wrap;
            }
            .btn-custom-header {
                padding: 4px 6px !important;
                font-size: 11px !important;
                min-width: 32px;
            }
        }
        .subscription-info {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }
        .subscription-label {
            font-size: 10px;
            text-transform: uppercase;
            opacity: 0.8;
            letter-spacing: 0.5px;
            color: #fff;
        }
        .subscription-value {
            font-size: 12px;
            font-weight: bold;
            color: #fff;
        }
        .btn-subscribe-fresh {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white !important;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s;
            text-decoration: none !important;
        }
        .btn-subscribe-fresh:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
            color: white !important;
        }
        .user-dropdown-header {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 50px;
            background: rgba(255,255,255,0.05);
            transition: background 0.3s;
        }
        .user-dropdown-header:hover {
            background: rgba(255,255,255,0.1);
        }
        .user-avatar-icon {
            width: 32px;
            height: 32px;
            background: #fff;
            color: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        /* Dropdown positioning fix */
        .dropdown-menu-right-custom {
            right: 0;
            left: auto;
            margin-top: 10px;
            background: #fff;
            color: #333;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border: none;
            padding: 10px;
            min-width: 200px;
            position: absolute;
            z-index: 1000;
            display: none;
        }
        .dropdown.open .dropdown-menu-right-custom {
            display: block;
        }
        .dropdown-item-custom {
            padding: 8px 12px;
            border-radius: 6px;
            color: #333 !important;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
            text-decoration: none !important;
        }
        .dropdown-item-custom:hover {
            background: #f5f5f5;
            color: #000 !important;
        }
    </style>

    <div class="main-header-custom no-print">
        <div class="header-left">
            <!-- Sidebar Toggle Button -->
            <a href="#" class="sidebar-toggle btn-custom-header" id="sidebar-toggle-btn" role="button" style="cursor: pointer; z-index: 1000;">
                <i class="fas fa-bars"></i>
                <span class="sr-only">Toggle navigation</span>
            </a>
        </div>

        <div class="header-right">
            {{-- Showing active package for SaaS Superadmin --}}
            @if(Module::has('Superadmin'))
                @includeIf('superadmin::layouts.partials.active_subscription')
            @endif

            {{-- Subscription Status Logic --}}
            @php
                $business_id = session('user.business_id');
                // Check for 'approved' status instead of 'active'
                $subscription = \Modules\Superadmin\Entities\Subscription::where('business_id', $business_id)
                    ->where('status', 'approved') 
                    ->whereDate('end_date', '>=', \Carbon\Carbon::today())
                    ->latest()
                    ->first();
                
                $days_left = 0;
                if ($subscription) {
                    $days_left = \Carbon\Carbon::today()->diffInDays($subscription->end_date, false);
                }
            @endphp

            @if($subscription)
                <div class="subscription-badge">
                    <i class="fas fa-crown" style="color: #ffd700; font-size: 12px;"></i>
                    <div class="subscription-info">
                        <span class="subscription-label">Paket</span>
                        <span class="subscription-value">{{ ucfirst($subscription->package_details['name'] ?? $subscription->plan ?? 'Premium') }}</span>
                    </div>
                    <div class="subscription-divider" style="height: 20px; width: 1px; background: rgba(255,255,255,0.3);"></div>
                    <div class="subscription-info" style="text-align: right;">
                        <span class="subscription-label">Berakhir</span>
                        <span class="subscription-value" style="{{ $days_left < 7 ? 'color: #ff6b6b;' : '' }}">
                            {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                        </span>
                    </div>
                    @if($days_left < 7)
                        <a href="{{ route('subscription.payment', ['id' => $subscription->package_id]) }}" class="btn btn-xs btn-danger subscription-extend-btn" style="border-radius: 20px; margin-left: 5px; padding: 2px 8px; font-size: 10px;">Perpanjang</a>
                    @endif
                </div>
            @else
                <a href="{{ url('/subscription') }}" class="btn-subscribe-fresh">
                    <i class="fas fa-rocket"></i> Berlangganan
                </a>
            @endif

            {{-- POS Button --}}
            @if (in_array('pos_sale', $enabled_modules) && auth()->user()->can('sell.create'))
                <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="btn-custom-header" title="@lang('sale.pos_sale')">
                    <i class="fas fa-th-large"></i> &nbsp; @lang('sale.pos_sale')
                </a>
            @endif

            {{-- Notifications --}}
            @include('layouts.partials.header-notifications')

            {{-- User Account --}}
            <div class="dropdown" style="position: relative;">
                <div class="user-dropdown-header dropdown-toggle" data-toggle="dropdown">
                    <div class="user-avatar-icon">
                        {{ strtoupper(substr(Auth::User()->first_name, 0, 1)) }}
                    </div>
                    <span class="hidden-xs" style="color: #fff; margin-left: 5px;">{{ Auth::User()->first_name }}</span>
                    <i class="fas fa-chevron-down" style="font-size: 10px; color: #fff; margin-left: 5px;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-right dropdown-menu-right-custom">
                    <li style="padding: 10px; border-bottom: 1px solid #eee; margin-bottom: 5px;">
                        <strong>{{ Auth::User()->first_name }} {{ Auth::User()->last_name }}</strong><br>
                        <small class="text-muted">@lang('lang_v1.signed_in_as')</small>
                    </li>
                    <li>
                        <a href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}" class="dropdown-item-custom">
                            <i class="fas fa-user"></i> @lang('lang_v1.profile')
                        </a>
                    </li>
                    <li>
                        <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}" class="dropdown-item-custom">
                            <i class="fas fa-sign-out-alt"></i> @lang('lang_v1.sign_out')
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>