<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\AssetImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function form()
    {
        return view('import.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new AssetImport, $request->file('file'));

        return back()->with('success', 'Import สำเร็จ');
    }
}