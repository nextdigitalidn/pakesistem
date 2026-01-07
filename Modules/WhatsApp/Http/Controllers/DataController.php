<?php

namespace Modules\WhatsApp\Http\Controllers;

use App\Utils\ModuleUtil;
use Illuminate\Routing\Controller;
use Menu;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class DataController extends Controller
{
    public function superadmin_package(): array
    {
        return [
            [
                'name' => 'whatsapp',
                'label' => __('WhatsApp Gateway'),
                'default' => false,
            ],
        ];
    }

    /**
     * Defines user permissions for the module.
     */
    public function user_permissions(): array
    {
        return [
            [
                'value' => 'whatsapp.create',
                'label' => __('whatsapp::lang.create_accounts'),
                'default' => false,
            ],
            [
                'value' => 'whatsapp.update',
                'label' => __('whatsapp::lang.delete_accounts'),
                'default' => false,
            ],
            [
                'value' => 'whatsapp.delete',
                'label' => __('whatsapp::lang.view_accounts'),
                'default' => false,
            ],
            [
                'value' => 'whatsapp.view',
                'label' => __('whatsapp::lang.delete_accounts'),
                'default' => false,
            ],
        ];
    }

    /**
     * Adds cms menus
     *
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function modifyAdminMenu(): void
    {
        $businessId = session()?->get('user.business_id');
        
        if (!$businessId) {
            return;
        }
        
        $moduleServices = new ModuleUtil;
        $isWhatsAppEnable = (bool) $moduleServices->hasThePermissionInSubscription($businessId, 'whatsapp');

        // Debug log
        \Log::info('WhatsApp modifyAdminMenu', [
            'business_id' => $businessId,
            'isWhatsAppEnable' => $isWhatsAppEnable,
            'has_permission' => auth()->user()->can('whatsapp.view'),
            'enabled_modules' => (new \App\Utils\Util)->allModulesEnabled($businessId)
        ]);

        if (auth()->user()->can('whatsapp.view') && $isWhatsAppEnable) {
            Menu::modify(
                'admin-sidebar-menu',
                static function ($menu) {
                    $menu->url(action([WhatsAppController::class, 'index']), __('whatsapp::lang.app_name'), [
                        'icon' => 'fal fa fa-whatsapp',
                        'style' => 'background: linear-gradient(135deg, #25D366 0%, #128C7E 100%) !important; color: #fff !important;',
                        'active' => request()->segment(1) === 'whatsapp',
                    ])->order(50);
                }
            );
        }
    }
}
