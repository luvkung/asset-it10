<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Department;
use Illuminate\Support\Facades\Session;

class AssetController extends Controller
{
    // ?? LIST
    public function index()
    {
        $user = Session::get('user');

        if ($user['department_code'] == '551205') {
            $assets = Asset::with('department')->get();
        } else {
            $assets = Asset::whereHas('department', function ($q) use ($user) {
                $q->where('dept_code', $user['department_code']);
            })->with('department')->get();
        }

        return view('assets.index', compact('assets'));
    }

    // ?? CREATE FORM
    public function create()
    {
        $departments = Department::all();
        return view('assets.create', compact('departments'));
    }

    // ?? STORE
    public function store(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|unique:assets',
            'name' => 'required',
            'department_id' => 'required'
        ]);

        Asset::create($request->all());

        return redirect('/assets')->with('success', 'เพิ่มข้อมูลสำเร็จ');
    }

    // ?? EDIT FORM
    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $departments = Department::all();

        return view('assets.edit', compact('asset', 'departments'));
    }

    // ?? UPDATE
    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'asset_code' => 'required|unique:assets,asset_code,' . $id,
            'name' => 'required'
        ]);

        $asset->update($request->all());

        return redirect('/assets')->with('success', 'แก้ไขสำเร็จ');
    }

    // ?? DELETE
    public function destroy($id)
    {
        Asset::findOrFail($id)->delete();

        return redirect('/assets')->with('success', 'ลบสำเร็จ');
    }
}