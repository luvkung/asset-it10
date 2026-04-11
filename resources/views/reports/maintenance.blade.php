@extends('layouts.app')

@section('content')

<h3>📊 รายงานบำรุงรักษา</h3>

<form method="GET" class="row mb-3">

    <div class="col-md-3">
        <label>หน่วยงาน</label>
        <select name="department_id" class="form-control">
            <option value="">ทั้งหมด</option>
            @foreach($departments as $d)
            <option value="{{ $d->id }}">{{ $d->dept_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>ปี</label>
        <input type="text" name="year" class="form-control" placeholder="เช่น 2569">
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary">ค้นหา</button>
        <a href="/reports/maintenance/export" class="btn btn-success ms-2">Export Excel</a>
    </div>

</form>

<div class="alert alert-info">
    🔢 จำนวนรายการบำรุงรักษา: <strong>{{ $summary }}</strong>
</div>

<table class="table table-bordered table-sm">
    <thead class="table-dark">
        <tr>
            <th>Asset</th>
            <th>หน่วยงาน</th>
            <th>วันที่ตรวจ</th>
            <th>ผู้ตรวจ</th>
            <th>สถานะ</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $m)
         @php
            $date = \Carbon\Carbon::parse($m->inspection_date);
        @endphp
        <tr>
            <td>{{ $m->asset->asset_code }}</td>
            <td>{{ $m->asset->department->dept_name }}</td>
            <td>{{ $date->locale('th')->translatedFormat('j M') }} {{ $date->year + 543 }}</td>
            <td>{{ $m->checked_by }}</td>
            <td>{{ $m->approval_status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
