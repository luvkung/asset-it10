<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Signer;

class MaintenanceReportController extends Controller
{
   public function index(Request $request)
{
    $query = \App\Models\AssetMaintenance::with(['asset.department','results.item']);

    if ($request->year) {
        $query->where('year', $request->year);
    }

    if ($request->department_id) {
        $query->whereHas('asset', function ($q) use ($request) {
            $q->where('department_id', $request->department_id);
        });
    }

    $data = $query->get();

    $summary = $data->count();

    $departments = \App\Models\Department::all();

    return view('reports.maintenance', compact('data','summary','departments'));
}

public function export()
{
    return Excel::download(
        new \App\Exports\MaintenanceExport, 
        'maintenance_report.xlsx'
    );
}

public function create(Request $request)
{
    $year = date('Y') + 543;

    // รับค่าหน่วยงานจาก dropdown
    $department_id = $request->department_id ?? null;

    // ดึงหน่วยงานทั้งหมด
    $departments = \App\Models\Department::all();

    // query PM
    $maintenances = \App\Models\AssetMaintenance::with('asset')
        ->whereNull('report_id')
        ->where('year', $year)
        ->when($department_id, function ($q) use ($department_id) {
            $q->whereHas('asset', function ($q2) use ($department_id) {
                $q2->where('department_id', $department_id);
            });
        })
        ->get();

    $supervisors = \App\Models\Signer::where('role','supervisor')->get();
    $directors   = \App\Models\Signer::where('role','director')->get();

    return view('reports.submit', compact(
        'maintenances',
        'supervisors',
        'directors',
        'year',
        'departments',
        'department_id'
    ));
}

public function store(Request $request)
{
    $emp = session('user')['username'];
   
    $year = date('Y') + 543;

    $department_id = $request->department_id ?? null;
    $report = \App\Models\MaintenanceReport::create([
        'year' => $year,
        'department_id' => $department_id,
        'created_by_emp' => $emp,
        'supervisor_emp' => $request->supervisor_emp,
        'director_emp' => $request->director_emp,
        'status' => 'submitted'
    ]);

    // ผูก PM ทั้งหมดเข้ารายงาน
    \App\Models\AssetMaintenance::whereNull('report_id')
        ->where('year',$year)
        ->whereHas('asset', fn($q)=>$q->where('department_id',$department_id))
        ->update(['report_id' => $report->id]);

    return redirect('/reports/maintenance')->with('success','ส่งรายงานแล้ว');
}

public function getMaintenance(Request $request)
{
    $year = date('Y') + 543;
    $dept = $request->department_id;

    $data = \App\Models\AssetMaintenance::with('asset')
        ->whereNull('report_id')
        ->where('year', $year)
        ->whereHas('asset', function ($q) use ($dept) {
            $q->where('department_id', $dept);
        })
        ->get();

    return response()->json($data);
}
}
