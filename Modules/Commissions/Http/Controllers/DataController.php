<?php

namespace Modules\Commissions\Http\Controllers;

use App\Utils\ModuleUtil;
use App\Utils\Util;
use Illuminate\Routing\Controller;
use Menu;

class DataController extends Controller
{
    public function superadmin_package()
    {
        return [
            [
                'name' => 'commissions',
                'label' => __('Commissions'),
                'default' => false,
            ],
        ];
    }

    /**
     * Defines user permissions for the module.
     *
     * @return array
     */
    public function user_permissions()
    {
        return [
            [
                'value' => 'commissions.create',
                'label' => __('Create'),
                'default' => false,
            ],
            [
                'value' => 'commissions.update',
                'label' => __('Update'),
                'default' => false,
            ],
            [
                'value' => 'commissions.delete',
                'label' => __('Delete'),
                'default' => false,
            ],
            [
                'value' => 'commissions.view',
                'label' => __('View'),
                'default' => false,
            ],
            [
                'value' => 'commissions.show_chart',
                'label' => __('View Chart'),
                'default' => false,
            ],
            [
                'value' => 'commissions.settings',
                'label' => __('Settings'),
                'default' => false,
            ],
        ];
    }

    /**
     * Adds cms menus
     *
     * @return null
     */
    public function modifyAdminMenu()
    {
        $business_id = session()->get('user.business_id');
        
        if (!$business_id) {
            return;
        }
        
        $module_util = new ModuleUtil;
        $isCommissionsEnable = (bool) $module_util->hasThePermissionInSubscription($business_id, 'commissions');

        // Debug log
        \Log::info('Commissions modifyAdminMenu', [
            'business_id' => $business_id,
            'isCommissionsEnable' => $isCommissionsEnable,
            'has_permission' => auth()->user()->can('commissions.view'),
            'enabled_modules' => (new \App\Utils\Util)->allModulesEnabled($business_id)
        ]);

        if (auth()->user()->can('commissions.view') && $isCommissionsEnable) {
            Menu::modify(
                'admin-sidebar-menu',
                function ($menu) {
                    $menu->url(action([CommissionsController::class, 'index']), __('commissions::lang.app_name'), [
                        'icon' => 'fal fa fa-file-certificate', 
                        'style' => 'background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%) !important; color: #fff !important;', 
                        'active' => request()->segment(1) == 'commissions'
                    ])->order(50);
                }
            );
        }
    }
}
