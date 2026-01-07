<?php

namespace Modules\Commissions\Services;

use App\BusinessLocation;
use App\Category;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\Util;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Commissions\Entities\ComissionsRepairBusinessLocations;
use Yajra\DataTables\Exceptions\Exception;

class BusinessServices extends BusinessUtil
{
    protected ModuleUtil $moduleUtil;

    protected Util $commonUtil;

    public function __construct(ModuleUtil $moduleUtil, Util $commonUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->commonUtil = $commonUtil;
    }

    public static function forDropdown($business_id): array
    {
        $dropdowns = ComissionsRepairBusinessLocations::where('business_id', $business_id)->get();
        $dropdown = [];
        foreach ($dropdowns as $commissions) {
            $dropdown[$commissions->id] = $commissions->name;
        }

        return $dropdown;
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    public function datatableBusinessLocations(): JsonResponse
    {
        $business_id = auth()->user()->business_id;
        $comissions = ComissionsRepairBusinessLocations::query()
            ->select(['id', 'name', 'type', 'configuration'])
            ->where('business_id', $business_id);

        return datatables()->eloquent($comissions)
            ->addColumn('action', function ($row) {
                $editUrl = route('settings.edit', ['setting' => $row->id]);
                $deleteUrl = route('settings.destroy', ['setting' => $row->id]);
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<a href="'.$editUrl.'" class="btn btn-xs btn-primary btn-modal" data-container=".commissions_edit_modal" title="Edit"><i class="fa fa-edit"></i></a>';
                $btn .= '<button type="button" class="btn btn-xs btn-danger delete-commission" data-href="'.$deleteUrl.'" title="Hapus"><i class="fa fa-trash"></i></button>';
                $btn .= '</div>';

                return $btn;
            })
            ->editColumn('type', function ($row) {
                $type = $row->type ?? $row->commissions_type ?? null;

                return match ($type) {
                    'commission_a' => '<span class="badge badge-primary">System A</span>',
                    'commission_b' => '<span class="badge badge-success">System B</span>',
                    'commission_c' => '<span class="badge badge-info">System C</span>',
                    default => '<span class="badge badge-secondary">-</span>',
                };
            })
            ->editColumn('configuration', function ($row) {
                $html = '';
                $config = json_decode($row->configuration, true);

                if (! empty($config['details'])) {
                    $html .= '<table class="table table-sm table-bordered mb-0">';
                    $html .= '<thead><tr>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Percent (%)</th>
                          </tr></thead><tbody>';
                    foreach ($config['details'] as $detail) {
                        // Ambil nama kategori dan subkategori dari tabel categories
                        $category = Category::find($detail['category']);
                        $subCategory = Category::find($detail['sub_category']);

                        $categoryName = $category ? $category->name : '-';
                        $subCategoryName = $subCategory ? $subCategory->name : '-';

                        $html .= '<tr>';
                        $html .= '<td><span class="badge badge-primary">'.$categoryName.'</span></td>';
                        $html .= '<td><span class="badge badge-info">'.$subCategoryName.'</span></td>';
                        $html .= '<td><span class="badge badge-success">'.$detail['percent'].'%</span></td>';
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                } else {
                    $html = '<span class="text-muted">-</span>';
                }

                return $html;
            })
            ->rawColumns(['configuration', 'action', 'type'])
            ->toJson();
    }

    public function getCommissionsType(): array
    {
        $business_id = auth()->user()->business_id;

        return [
            'type' => self::forDropdown($business_id),
            'get_type' => ComissionsRepairBusinessLocations::where('business_id', $business_id)->first(),
        ];
    }

    public function getCategoryAndSubCategory(): array
    {
        $businessId = auth()->user()->business_id;
        $categories = Category::forDropdown($businessId, 'product');
        $subCategories = Category::where('business_id', $businessId)
            ->select(DB::raw('IF(short_code IS NOT NULL, CONCAT(name, "-", short_code), name) as name'), 'id')
            ->whereRaw('category_type = "product" AND parent_id != 0')
            ->orderBy('name', 'asc')
            ->get()
            ->pluck('name', 'id');

        return ['category' => $categories, 'sub_category' => $subCategories];
    }

    public function getBusinessLocation(): void
    {
        BusinessLocation::forDropdown(auth()->user()->business_id);
    }

    public function saveComissions($request): array
    {
        try {
            $details = [];
            foreach ($request->input('category', []) as $i => $cat) {
                $details[] = [
                    'category' => $cat,
                    'sub_category' => $request->input('sub_category')[$i] ?? null,
                    'percent' => $request->input('percent')[$i] ?? null,
                ];
            }
            $data = [
                'details' => $details,
            ];
            $commission = new ComissionsRepairBusinessLocations;
            $commission->name = $request->name;
            $commission->business_id = auth()->user()->business_id;
            $commission->type = $request->commissions_type;
            $commission->configuration = json_encode($data);
            $commission->save();
            $output = ['success' => true, 'msg' => 'Successfully added'];
        } catch (\Exception $e) {
            $output = ['success' => false, 'msg' => __('False '.$e->getMessage())];
        }

        return $output;
    }

    public function getBusinessCommissionsStatus($id)
    {
        return BusinessLocation::where('comissions_type_id', $id)->first();
    }
}
