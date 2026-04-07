<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\Department;
use App\Models\AssetCategory;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class AssetImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // ?? map department
        $department = Department::where('dept_code', $row['department_code'])->first();

        // ?? map category
        $category = AssetCategory::where('category_code', $row['category_code'])->first();

        return new Asset([
            'asset_code' => $row['asset_code'] ?? null,
            'serial_number' => $row['serial_number'] ?? null,
            'name' => $row['name'] ?? null,
            'brand' => $row['brand'] ?? null,
            'model' => $row['model'] ?? null,

            'category_code' => $category->id ?? null,
            'department_code' => $department->id ?? null,

            'location' => $row['location'] ?? null,
            'current_user' => $row['current_user'] ?? null,

            // ?? á»Å§ÇÑ¹·Õè
            'purchase_date' => $this->parseDate($row['purchase_date'] ?? null),
            'procurement' => $row['procurement'] ?? null,
            'warranty_start' => $this->parseDate($row['warranty_start'] ?? null),
            'warranty_end' => $this->parseDate($row['warranty_end'] ?? null),

            'status' => $row['status'] ?? 'active',
        ]);
    }

    // ?? helper á»Å§ÇÑ¹·Õè
    private function parseDate($value)
    {
        try {
            return $value ? Carbon::parse($value) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

 public function rules(): array
    {
        return [
            '*.asset_code' => 'required',
            '*.name' => 'required',
            '*.department_code' => 'required',
        ];
    }
}