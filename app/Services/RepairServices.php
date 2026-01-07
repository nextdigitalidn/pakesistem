<?php

namespace App\Services;

class RepairServices
{
    public function additionalTechnicians($row): float|int|string
    {
        $additionalFee = 1000;
        $backglass = 'Backglass';
        $housingWithFlexible = 'Housing With Flexible' ?? 'Housing with Flexible';
        $housingWithOutFlexible = 'Housing Without Flexible' ?? 'Housing without Flexible';
        $cameraLens = 'Lens';
        $comissions = ($row->comissions + $additionalFee) * $row->qty_tech;
        if (str_contains($row->product_name, 'iPhone XR Thunder Beast Case') !== false) {
            $comissions = $additionalFee;
        }
        if (! empty($row->return_exists)) {
            if ($row->user_id == 132) {
                $comissions = 0;
            }
            if (str_contains($row->product_name, 'Sell Return')) {
                $comissions = 0;
            }
        }

        if (str_contains($row->product_name, 'Exclushield') || strstr($row->product_name, 'Curve')) {
            $comissions = 1000;
        }

        if ($row->cat_id == 1166) {
            if ($row->user_id == 132) {
                $comissions = 0;
            }
            if (! empty($row->user_percentage)) {
                $comissions = ($row->ttl_inv * $row->user_percentage / 100) * $row->qty_tech;
            }
        }

        if ($row->cat_id == 1061) {
            $comissions = 1000;
        }

        if ($row->cat_id == 1400) {
            if ($row->user_id == 132) {
                $comissions = 0;
            }
            if (! empty($row->user_percentage)) {
                $comissions = ($row->ttl_inv * 50 / 100) * $row->qty_tech;
            }
        }

        if ($row->cat_id == 1409) {
            if ($row->user_id == 132) {
                $comissions = 0;
            }
            if (! empty($row->user_percentage)) {
                $comissions = ($row->ttl_inv * $row->user_percentage / 100) * $row->qty_tech;
            }
        }

        if (str_contains($row->product_name, $backglass) || str_contains($row->product_variation_name, $backglass) || str_contains($row->variation_name, $backglass)) {
            $comissions = $row->backglass + $additionalFee;
        }

        if (str_contains($row->product_name, $housingWithFlexible) || str_contains($row->product_variation_name, $housingWithFlexible) || str_contains($row->variation_name, $housingWithFlexible)) {
            $comissions = $row->with_flexible + $additionalFee;
        }

        if (str_contains($row->product_name, $housingWithOutFlexible) || str_contains($row->product_variation_name, $housingWithOutFlexible) !== false || str_contains($row->variation_name, $housingWithOutFlexible)) {
            $comissions = $row->without_flexible + $additionalFee;
        }

        if (str_contains($row->product_name, 'Pembayaran Awal')) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Silicon Full Case Ocean Blue')) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Maintenance iPhone') !== false) {
            $comissions = $row->ttl_inv / 2;
        }

        if (str_contains($row->product_name, 'Maintenance iPad') !== false) {
            $comissions = $row->ttl_inv * 50 / 100;
        }

        if (str_contains($row->product_name, 'Maintenance Apple Watch') !== false) {
            $comissions = $row->ttl_inv * 50 / 100;
        }

        if (str_contains($row->product_name, 'Maintenance Macbook') !== false) {

            if (! empty($row->user_percentage)) {
                $comissions = $row->ttl_inv * $row->user_percentage / 100;
            }
            $comissions = $row->ttl_inv / 2;
        }

        if (str_contains($row->product_name, 'Space Case') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Mirror Barcode Print Case') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'iPhone X/XS Mirror Color Print Case') !== false) {
            $comissions = 1000;
        }

        if (str_contains($row->product_name, 'Shockproof Clear Case') !== false) {
            $comissions = 1000;
        }

        if (str_contains($row->product_name, 'Apple 60W MagSafe 2 Power Adapter (EU)') !== false) {
            $comissions = 1000;
        }

        if (str_contains($row->product_name, 'Pro Clear Ceramic') !== false) {
            $comissions = 1000;
        }

        if (str_contains($row->product_name, 'Matte Privacy Ceramic') !== false) {
            $comissions = 1000;
        }

        if (str_contains($row->product_name, 'Restore iPhone') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Restore iPad') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Instal Ulang Macbook') !== false) {
            $comissions = 50000;
        }

        if (str_contains($row->product_name, 'Asoris Zipper Bag') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Tote Bag Asoris') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Biaya Visit') !== false) {
            $comissions = 0;
        }
        if (str_contains($row->product_name, 'Ongkos Kirim') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Adhesive') !== false) {
            $comissions = 0;
        }

        if (str_contains($row->product_name, 'Apple Watch S8') !== false) {
            $comissions = 150000 + $additionalFee;
        }

        if (str_contains($row->product_name, 'USB Power Adapter (EU)') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Diamond Case') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Clear Ceramic') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Clear Glass') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Ticket') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Lightning Cable (1 m)') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Light Case') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Leather Arizon') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'DHL Matte') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Privacy Glass Black') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Velvet') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Lightning to USB Cable (1m)') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Apple 20W USB C Power Adapter (EU)') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Power Adapter (EU)') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Cactus Case Pink') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Peanut Family') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Matte Silicon Case Cyprus') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Matte') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Sneakers Case Nike Air White') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'Thunder') !== false) {
            $comissions = $additionalFee;
        }

        if (str_contains($row->product_name, 'iPhone XR Thunder Beast Case') !== false) {
            $comissions = $additionalFee;
        }

        if (
            str_contains($row->product_name, $cameraLens) !== false ||
            str_contains($row->product_variation_name, $cameraLens) !== false ||
            str_contains($row->variation_name, $cameraLens) !== false
        ) {
            if (! empty($row->device_name)) {
                $comissions = ($row->lens + $additionalFee) * $row->qty_tech;
            }
            // do logic if device not listed
            if (str_contains($row->product_name, 'iPhone 6/6S Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 6P/6SP Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 7 Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 7 Plus Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 8 Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 8 Plus Back Camera Lens') !== false) {
                $comissions = (5000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone X Back Camera Lens') !== false) {
                $comissions = (10000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone X/XS/XSM Back Camera Lens') !== false) {
                $comissions = (10000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone XS/XSM Back Camera Lens Covers') !== false) {
                $comissions = (10000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone XR Back Camera Lens') !== false) {
                $comissions = (10000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone XS Back Camera Lens') !== false) {
                $comissions = (10000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 11 Back Camera Lens') !== false) {
                $comissions = (20000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 11P/11PM Back Camera') !== false) {
                $comissions = (20000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 11 P/11 PM Back Camera Lens Covers') !== false) {
                $comissions = (20000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'Phone 12 Pro Back Camera Lens') !== false) {
                $comissions = (30000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 12/12 mini Back Camera Lens') !== false) {
                $comissions = (30000 + $additionalFee) * $row->qty_tech;
            }
            if (str_contains($row->product_name, 'iPhone 12 Pro Max Back Camera Lens ') !== false) {
                $comissions = (30000 + $additionalFee) * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'iPhone 13 Pro') !== false) {
                $comissions = (40000 + $additionalFee) * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'iPhone 13 Pro Max Back Camera Lens') !== false) {
                $comissions = (40000 + $additionalFee) * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Tempered Color Orange') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Diamond Case Black') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Clear Glass') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Silicon Full Case Ocean Blue') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Space Case') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'Mirror Barcode Print Case') !== false) {
                $comissions = $additionalFee * $row->qty_tech;
            }

            if (str_contains($row->product_name, 'OEM Lightning') !== false) {
                $comissions = $additionalFee;
            }

            if (str_contains($row->product_name, 'iPhone X/XS Arrow Jelly Print Case') !== false) {
                $comissions = $additionalFee;
            }

            if (str_contains($row->product_name, 'Witch') !== false) {
                $comissions = $additionalFee;
            }
        }

        return $comissions;
    }
}

