<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Department;
use App\Models\AssetCategory;
use Illuminate\Http\Request;
use App\Models\AssetLog;


class AssetController extends Controller
{
    public function index(Request $request)
{
    $user = session('user');

    $query = Asset::with(['department', 'category']);

    /*// 🔐 filter ตามสิทธิ์
    if ($user['dept_code'] != '551205') {
        $query->whereHas('department', function ($q) use ($user) {
            $q->where('dept_code', $user['dept_code']);
        });
    }*/

    // 🎯 filter หน่วยงาน
    if ($request->department_id) {
        $query->where('department_id', $request->department_id);
    }

    // 🎯 filter ประเภท
    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->keyword) {
    $keyword = trim($request->keyword);

    $query->where(function ($q) use ($keyword) {
        $q->where('asset_code', 'like', "%{$keyword}%")
          ->orWhere('serial_number', 'like', "%{$keyword}%");
    });
}

    $assets = $query->latest()->paginate(10);

    $departments = Department::all();
    $categories = AssetCategory::all();



    return view('assets.index', compact('assets','departments','categories'));
}


public function show($id)
{
    $asset = \App\Models\Asset::with(['department','category','logs'])
                ->findOrFail($id);

    return view('assets.show', compact('asset'));
}

public function edit($id)
{
    $asset = Asset::findOrFail($id);
    return view('assets.edit', compact('asset'));
}
public function update(Request $request, $id)
{
    $asset = Asset::findOrFail($id);

    $user = session('user')['name'] ?? 'unknown';

    $fields = [
        'current_user',
        'location',
        'procurement',
        'warranty_start',
        'warranty_end',
        'status'
    ];

    foreach ($fields as $field) {

        $old = $asset->$field;
        $new = $request->$field;

        if ($old != $new) {

            // 🔥 บันทึก log
            AssetLog::create([
                'asset_id' => $asset->id,
                'field' => $field,
                'old_value' => $old,
                'new_value' => $new,
                'updated_by' => $user
            ]);

            // 🔥 update ค่า
            $asset->$field = $new;
        }
    }

    $asset->save();

    return redirect('/assets/'.$asset->id)
        ->with('success','แก้ไขสำเร็จ');
}
}