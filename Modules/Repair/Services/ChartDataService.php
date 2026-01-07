<?php

namespace Modules\Repair\Services;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use Illuminate\Support\Collection;

class ChartDataService
{
    /**
     * Format value menjadi Rupiah
     */
    private function formatRupiah($value): string
    {
        $number = floor(floatval($value));

        return 'Rp '.number_format($number, 0, ',', '.');
    }

    /**
     * Check if data valid dan tidak kosong
     */
    private function isDataValid($data): bool
    {
        if (is_null($data) || (is_array($data) && empty($data))) {
            return false;
        }

        if ($data instanceof Collection && $data->isEmpty()) {
            return false;
        }

        return true;
    }

    /**
     * Create empty state chart
     */
    private function createEmptyChart($title): Chart
    {
        $chart = new Chart;
        $chart->labels(['Tidak Ada Data']);
        $chart->dataset($title, 'pie', [1])
            ->backgroundColor(['rgba(200, 200, 200, 0.8)']);

        return $chart;
    }

    /**
     * Create Pie Chart
     */
    public function createPieChart($data, $labelKey, $valueKey, $title, $isCurrency = true): Chart
    {
        // Validate data
        if (! $this->isDataValid($data)) {
            return $this->createEmptyChart($title);
        }

        $chart = new Chart;

        // Convert to collection if array
        $data = $data instanceof Collection ? $data : collect($data);

        $filteredData = $data->filter(function ($item) use ($labelKey) {
            return isset($item[$labelKey]) ? ! is_null($item[$labelKey]) : ! is_null($item->{$labelKey});
        });

        // Check if filtered data masih kosong
        if ($filteredData->isEmpty()) {
            return $this->createEmptyChart($title);
        }

        // Divide values by 1000 biar scale lebih kecil (konsoletvs issue)
        $scaledValues = $filteredData->pluck($valueKey)->map(function ($v) {
            return floatval($v) / 1000;
        })->toArray();

        // Validate scaled values
        if (empty($scaledValues) || count(array_filter($scaledValues)) === 0) {
            return $this->createEmptyChart($title);
        }

        // Format labels dengan rupiah
        $labels = $filteredData->map(function ($item) use ($labelKey, $valueKey, $isCurrency) {
            $label = isset($item[$labelKey]) ? $item[$labelKey] : $item->{$labelKey};
            $value = isset($item[$valueKey]) ? $item[$valueKey] : $item->{$valueKey};

            if ($isCurrency) {
                $formatted = $this->formatRupiah($value);

                return $label.': '.$formatted;
            }

            return $label;
        })->toArray();

        $chart->labels($labels);
        $chart->dataset($title, 'pie', $scaledValues)
            ->backgroundColor($this->getDistinctColors(count($filteredData)));

        return $chart;
    }

    /**
     * Create Line Chart
     */
    public function createLineChart($data, $labelKey, $valueKey, $title, $isCurrency = true): Chart
    {
        // Validate data
        if (! $this->isDataValid($data)) {
            return $this->createEmptyChart($title);
        }

        $chart = new Chart;

        // Convert to collection if array
        $data = $data instanceof Collection ? $data : collect($data);

        $filteredData = $data->filter(function ($item) use ($labelKey) {
            return isset($item[$labelKey]) ? ! is_null($item[$labelKey]) : ! is_null($item->{$labelKey});
        });

        // Check if filtered data masih kosong
        if ($filteredData->isEmpty()) {
            return $this->createEmptyChart($title);
        }

        $labels = $filteredData->pluck($labelKey)->toArray();
        $values = $filteredData->pluck($valueKey)->toArray();

        // Validate labels dan values
        if (empty($labels) || empty($values)) {
            return $this->createEmptyChart($title);
        }

        $chart->labels($labels);
        $chart->dataset($title, 'line', $values)
            ->backgroundColor('rgba(54, 162, 235, 0.2)')
            ->color('rgb(54, 162, 235)');

        return $chart;
    }

    /**
     * Create Bar Chart
     */
    public function createBarChart($data, $labelKey, $valueKeys, $title, $isCurrency = true): Chart
    {
        // Validate data
        if (! $this->isDataValid($data)) {
            return $this->createEmptyChart($title);
        }

        $chart = new Chart;

        // Convert to collection if array
        $data = $data instanceof Collection ? $data : collect($data);

        $filteredData = $data->filter(function ($item) use ($labelKey) {
            if (is_array($item)) {
                return isset($item[$labelKey]) && ! is_null($item[$labelKey]);
            }

            return isset($item->{$labelKey}) && ! is_null($item->{$labelKey});
        });

        // Check if filtered data masih kosong
        if ($filteredData->isEmpty()) {
            return $this->createEmptyChart($title);
        }

        $labels = $filteredData->pluck($labelKey)->toArray();

        // Validate labels
        if (empty($labels)) {
            return $this->createEmptyChart($title);
        }

        $chart->labels($labels);

        if (is_array($valueKeys)) {
            $colors = $this->getDistinctColors(count($valueKeys));
            foreach ($valueKeys as $index => $key) {
                // Alternasi: first=bar, second=line
                $type = $index === 0 ? 'bar' : 'line';
                $values = $filteredData->pluck($key)->toArray();

                // Skip jika values kosong
                if (empty($values)) {
                    continue;
                }

                $chart->dataset(ucfirst(str_replace('_', ' ', $key)), $type, $values)
                    ->backgroundColor($colors[$index] ?? 'rgba(75, 192, 192, 0.8)')
                    ->color($colors[$index] ?? 'rgba(75, 192, 192, 1)');
            }
        } else {
            $values = $filteredData->pluck($valueKeys)->toArray();

            if (! empty($values)) {
                $chart->dataset($title, 'bar', $values)
                    ->backgroundColor('rgba(75, 192, 192, 0.8)');
            }
        }

        return $chart;
    }

    /**
     * Create Multi Line Chart
     */
    public function createMultiLineChart($groupedData, $groupKey, $dataKey, $title): Chart
    {
        // Validate data
        if (! $this->isDataValid($groupedData)) {
            return $this->createEmptyChart($title);
        }

        $chart = new Chart;

        // Convert to collection if array
        $groupedData = $groupedData instanceof Collection ? $groupedData : collect($groupedData);

        // Check if grouped data kosong
        if ($groupedData->isEmpty()) {
            return $this->createEmptyChart($title);
        }

        // Trim "RAJA REPAIR" dari label
        $labels = $groupedData->keys()->map(function ($label) {
            return str_replace('RAJA REPAIR ', '', $label);
        })->toArray();

        // Validate labels
        if (empty($labels)) {
            return $this->createEmptyChart($title);
        }

        $chart->labels($labels);

        $allTechnicians = collect();
        foreach ($groupedData as $branch => $technicians) {
            // Ensure technicians is collection
            $technicians = $technicians instanceof Collection ? $technicians : collect($technicians);

            $allTechnicians = $allTechnicians->merge(
                $technicians->pluck('technician_name')->filter(function ($name) {
                    return ! is_null($name) && ! empty($name);
                })
            );
        }
        $uniqueTechnicians = $allTechnicians->unique()->values();

        // Check if ada technicians
        if ($uniqueTechnicians->isEmpty()) {
            return $this->createEmptyChart($title);
        }

        $colors = $this->getDistinctColors($uniqueTechnicians->count());
        $colorIndex = 0;
        $hasData = false;

        foreach ($uniqueTechnicians as $techName) {
            if (empty($techName)) {
                continue;
            }

            $data = [];
            foreach ($groupedData->keys() as $branch) {
                $branchData = $groupedData[$branch];
                $branchData = $branchData instanceof Collection ? $branchData : collect($branchData);

                $tech = $branchData->firstWhere('technician_name', $techName);
                $data[] = $tech ? $tech->total_jobs : 0;
            }

            // Only add dataset jika ada data
            if (! empty(array_filter($data))) {
                $hasData = true;
            }

            $chart->dataset($techName, 'line', $data)
                ->backgroundColor($colors[$colorIndex] ?? 'rgba(75, 192, 192, 0.8)')
                ->color($colors[$colorIndex] ?? 'rgba(75, 192, 192, 1)');

            $colorIndex++;
        }

        // Jika tidak ada data, return empty chart
        if (! $hasData) {
            return $this->createEmptyChart($title);
        }

        // Fix responsive & padding buat legend
        $chart->options([
            'legend' => [
                'display' => true,
                'position' => 'bottom',
                'labels' => [
                    'padding' => 15, // Spacing between legend items
                    'boxWidth' => 12,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => true,
            'layout' => [
                'padding' => [
                    'bottom' => 50, // Add bottom padding untuk legend
                ],
            ],
        ], true);

        return $chart;
    }

    /**
     * Get distinct colors untuk chart
     */
    protected function getDistinctColors($count): array
    {
        $colors = [
            'rgba(220, 53, 69, 0.8)',
            'rgba(0, 123, 255, 0.8)',
            'rgba(255, 193, 7, 0.8)',
            'rgba(23, 162, 184, 0.8)',
            'rgba(111, 66, 193, 0.8)',
            'rgba(253, 126, 20, 0.8)',
            'rgba(40, 167, 69, 0.8)',
            'rgba(232, 62, 140, 0.8)',
            'rgba(108, 117, 125, 0.8)',
            'rgba(255, 99, 132, 0.8)',
            'rgba(54, 162, 235, 0.8)',
            'rgba(255, 206, 86, 0.8)',
            'rgba(75, 192, 192, 0.8)',
            'rgba(153, 102, 255, 0.8)',
            'rgba(255, 159, 64, 0.8)',
            'rgba(46, 204, 113, 0.8)',
            'rgba(231, 76, 60, 0.8)',
            'rgba(52, 152, 219, 0.8)',
            'rgba(241, 196, 15, 0.8)',
            'rgba(155, 89, 182, 0.8)',
        ];

        if ($count > count($colors)) {
            for ($i = count($colors); $i < $count; $i++) {
                $hue = ($i * 137.508) % 360;
                $saturation = 65 + ($i % 20);
                $lightness = 50 + ($i % 15);
                $colors[] = "hsla($hue, $saturation%, $lightness%, 0.8)";
            }
        }

        return array_slice($colors, 0, $count);
    }
}
