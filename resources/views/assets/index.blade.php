@extends('layouts.app')

@section('content')

<h3 class="mb-3">📦 รายการสินทรัพย์</h3>

<div class="card p-3 shadow mb-3">

    <form method="GET" action="/assets">

        <div class="row">
<div class="col-md-4">
    <label>รหัสสินทรัพย์</label>
    <input 
        type="text" 
        name="keyword" 
        value="{{ request('keyword') }}" 
        class="form-control"
        placeholder="รหัสสินทรัพย์/Serial no."
    >
</div>
            <!-- หน่วยงาน -->
            <div class="col-md-4">
                <label>หน่วยงาน</label>
                <select name="department_id" class="form-control">
                    <option value="">-- ทั้งหมด --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" 
                            {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->dept_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- ประเภท -->
            <div class="col-md-4">
                <label>ประเภทสินทรัพย์</label>
                <select name="category_id" class="form-control">
                    <option value="">-- ทั้งหมด --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
<Br>
            <!-- ปุ่ม -->
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit"  class="btn btn-primary me-2">ค้นหา</button>
                <a href="/assets" class="btn btn-secondary">ล้าง</a>
            </div>

        </div>

    </form>

</div>

<div class="card shadow">

    <table class="table table-bordered table-hover table-small">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>หน่วยงาน</th>
                <th>รหัสสินทรัพย์</th>
                <th>ชื่อ</th>
                <th>ผู้ใช้</th>
                <th>สถานที่ตั้ง</th>
                <th>การรับประกัน</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $i => $asset)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $asset->department->dept_name ?? '-' }}</td>
                <td>
                    <a href="/assets/{{ $asset->id }}" class="text-primary fw-bold">
                        {{ $asset->asset_code }}
                    </a>
                </td>
                <td>{{ $asset->name }} ยี่ห้อ {{ $asset->brand }} รุ่น {{ $asset->model }}</td>
                <td>{{ $asset->current_user }}</td>
                <td>{{ $asset->location }}</td>
                @php
                    $date = \Carbon\Carbon::parse($asset->warranty_end);
                @endphp
                <td>{{ $asset->warranty }} สิ้นสุด {{ $date->locale('th')->translatedFormat('j M') }} {{ $date->year + 543 }}</td>
                <!--<td>{{ $asset->category->category_name ?? '-' }}</td> -->
<td>
@php
$status = strtolower(trim($asset->status));
@endphp

<span class="badge bg-{{ 
    $status == 'active' ? 'success' : 
    ($status == 'repair' ? 'warning' : 'danger') 
}}">
    {{ $status }}
</span>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

<div class="mt-3">
    {{ $assets->withQueryString()->links() }}
</div>

@endsection