<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\Department;
use App\Models\AssetCategory;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class AssetImport implements ToModel, WithHeadingRow
{
    public $successCount = 0;
    public $skipCount = 0;
    
    public function model(array $row)
    {
        // ?? map department
        $department = Department::where('dept_code', $row['department_code'])->first();

        // ?? map category
        $category = AssetCategory::where('category_code', $row['category_code'])->first();

         if (!$category) {
            $this->skipCount++;
            return null;
        }

        $this->successCount++;

        return new Asset([
            'asset_code' => $row['asset_code'] ?? null,
            'serial_number' => $row['serial_number'] ?? null,
            'name' => $row['name'] ?? null,
            'brand' => $row['brand'] ?? null,
            'model' => $row['model'] ?? null,

            'category_id' => $category->id ?? null,
            'department_id' => $department->id ?? null,

            'location' => $row['location'] ?? null,
            'current_user' => $row['current_user'] ?? null,

            'purchase_date' => $this->parseDate($row['purchase_date'] ?? null),
            'procurement' => $row['procurement'] ?? null,
             'warranty' => $row['warranty'] ?? null,
            'warranty_start' => $this->parseDate($row['warranty_start'] ?? null),
            'warranty_end' => $this->parseDate($row['warranty_end'] ?? null),

            'status' => $row['status'] ?? 'active',
        ]);
    }

private function parseDate($value)
{
    try {
        if (!$value) return null;

        // 🔥 ถ้าเป็นตัวเลข (Excel date)
        if (is_numeric($value)) {
            return \Carbon\Carbon::instance(Date::excelToDateTimeObject($value));
        }

        // 🔥 ถ้าเป็น string (YYYY-MM-DD)
        $year = substr($value, 0, 4);

        if ($year > 2400) {
            $value = ($year - 543) . substr($value, 4);
        }

        return \Carbon\Carbon::parse($value);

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