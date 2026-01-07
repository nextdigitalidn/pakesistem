<?php

namespace Modules\Connector\Http\Controllers;

use App\Utils\ModuleUtil;
use Illuminate\Routing\Controller;
use Menu;

class DataController extends Controller
{
    public function superadmin_package()
    {
        return [
            [
                'name' => 'connector_module',
                'label' => __('connector::lang.connector_module'),
                'default' => false,
            ],
        ];
    }

    /**
     * Adds Connectoe menus
     *
     * @return null
     */
    public function modifyAdminMenu()
    {
        $module_util = new ModuleUtil;

        // Fix undefined variable issue
        $is_connector_enabled = false;
        if (auth()->user()->can('superadmin')) {
            $is_connector_enabled = $module_util->isModuleInstalled('Connector');
        }
        
        if ($is_connector_enabled) {
            Menu::modify('admin-sidebar-menu', function ($menu) use ($is_connector_enabled) {
                $menu->dropdown(
                    __('connector::lang.connector'),
                    function ($sub) use ($is_connector_enabled) {
                        if (auth()->user()->can('superadmin')) {
                            $sub->url(
                                action('\Modules\Connector\Http\Controllers\ClientController@index'),
                                __('connector::lang.clients'),
                                ['icon' => '<i class="fa fa-network-wired"></i>', 'active' => request()->segment(1) == 'connector' && request()->segment(2) == 'api']
                            );
                        }
                        $sub->url(
                            url('\docs'),
                            __('connector::lang.documentation'),
                            ['icon' => '<i class="fa fa-book"></i>', 'active' => request()->segment(1) == 'docs']
                        );
                    },
                    ['icon' => '<i class="fa fa-plug"></i>', 'style' => 'background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%) !important; color: #fff !important;']
                )->order(89);
            });
        }
    }
}
