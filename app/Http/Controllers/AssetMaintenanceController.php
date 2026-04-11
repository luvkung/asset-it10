<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\MaintenanceItem;
use App\Models\AssetMaintenance;
use App\Models\MaintenanceResult;

class AssetMaintenanceController extends Controller
{
    public function create($id)
    {
        $asset = Asset::findOrFail($id);
        $items = MaintenanceItem::all();

        return view('maintenances.create', compact('asset','items'));
    }

    public function store(Request $request, $id)
    {
        $maintenance = AssetMaintenance::create([
            'asset_id' => $id,
            'inspection_date' => $request->inspection_date,
            'year' => date('Y') + 543,
            'status' => 'done',
            'checked_by' => session('user')['name'] ?? 'unknown'
        ]);

        foreach ($request->result as $itemId => $result) {

            MaintenanceResult::create([
                'maintenance_id' => $maintenance->id,
                'item_id' => $itemId,
                'result' => $result,
                'remark' => $request->remark[$itemId] ?? null
            ]);
        }

        return redirect('/assets/'.$id)->with('success','บันทึกการตรวจสอบแล้ว');
    }
}