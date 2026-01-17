<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\BusinessLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LocationController extends ApiController
{
    /**
     * Get all locations
     * GET /api/android/v1/locations
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $locations = BusinessLocation::where('business_id', $businessId)
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $formattedLocations = $locations->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->location_id,
                'address' => $location->address,
                'city' => $location->city,
                'state' => $location->state,
                'zip_code' => $location->zip_code,
                'country' => $location->country,
                'phone' => $location->phone,
                'email' => $location->email,
                'website' => $location->website,
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'is_default' => $location->is_default,
                'invoice_scheme_id' => $location->invoice_scheme_id,
                'print_receipt_on' => $location->print_receipt_on,
                'default_payment_accounts' => $location->default_payment_accounts ? json_decode($location->default_payment_accounts, true) : null,
            ];
        });

        return $this->successResponse([
            'locations' => $formattedLocations,
            'count' => $formattedLocations->count(),
        ], 'Locations retrieved successfully');
    }

    /**
     * Get location details
     * GET /api/android/v1/locations/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $location = BusinessLocation::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$location) {
            return $this->notFound('Lokasi tidak ditemukan');
        }

        return $this->successResponse([
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->location_id,
                'address' => $location->address,
                'city' => $location->city,
                'state' => $location->state,
                'zip_code' => $location->zip_code,
                'country' => $location->country,
                'phone' => $location->phone,
                'email' => $location->email,
                'website' => $location->website,
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'is_default' => $location->is_default,
                'invoice_scheme_id' => $location->invoice_scheme_id,
                'print_receipt_on' => $location->print_receipt_on,
                'default_payment_accounts' => $location->default_payment_accounts ? json_decode($location->default_payment_accounts, true) : null,
                'sale_invoice_layout_id' => $location->sale_invoice_layout_id,
                'purchase_invoice_layout_id' => $location->purchase_invoice_layout_id,
                'opening_time' => $location->opening_time,
                'closing_time' => $location->closing_time,
                'featured_products' => $location->featured_products,
            ],
        ], 'Location details');
    }

    /**
     * Get default location
     * GET /api/android/v1/locations/default
     */
    public function default(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $location = BusinessLocation::where('business_id', $businessId)
            ->where('is_active', 1)
            ->where('is_default', 1)
            ->first();

        if (!$location) {
            // Fallback to first location
            $location = BusinessLocation::where('business_id', $businessId)
                ->where('is_active', 1)
                ->first();
        }

        if (!$location) {
            return $this->notFound('Tidak ada lokasi ditemukan');
        }

        return $this->successResponse([
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->location_id,
                'address' => $location->address,
                'city' => $location->city,
                'state' => $location->state,
                'zip_code' => $location->zip_code,
                'country' => $location->country,
                'phone' => $location->phone,
                'email' => $location->email,
                'is_default' => $location->is_default,
            ],
        ], 'Default location');
    }

    /**
     * Update location (optional)
     * PUT /api/android/v1/locations/{id}
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $location = BusinessLocation::where('business_id', $businessId)
            ->where('id', $id)
            ->first();

        if (!$location) {
            return $this->notFound('Lokasi tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $location->update($request->only([
            'name', 'address', 'city', 'state', 'zip_code', 'country', 'phone', 'email'
        ]));

        return $this->successResponse([
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
            ],
        ], 'Lokasi berhasil diperbarui');
    }

    /**
     * Get location settings for POS
     * GET /api/android/v1/locations/{id}/pos-settings
     */
    public function posSettings(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $location = BusinessLocation::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$location) {
            return $this->notFound('Lokasi tidak ditemukan');
        }

        $business = \App\Business::find($businessId);
        
        return $this->successResponse([
            'location_id' => $location->id,
            'pos_settings' => [
                'enable_receipt' => true,
                'receipt_print_type' => $location->print_receipt_on ?? 'printer',
                'invoice_scheme_id' => $location->invoice_scheme_id,
                'default_payment_accounts' => $location->default_payment_accounts ? json_decode($location->default_payment_accounts, true) : null,
            ],
            'business' => [
                'name' => $business->name,
                'currency' => $business->currency,
                'currency_symbol' => $business->currency_symbol,
            ],
        ], 'POS settings for location');
    }
}

