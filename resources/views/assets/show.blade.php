@extends('layouts.app')

@section('content')

<h3 class="mb-3">📦 รายละเอียดสินทรัพย์</h3>

<div class="card shadow p-4">

    <div class="row mb-2">
        <div class="col-md-3"><strong>รหัส:</strong></div>
        <div class="col-md-9">{{ $asset->asset_code }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>ชื่อ:</strong></div>
        <div class="col-md-9">
            {{ $asset->name }} ยี่ห้อ {{ $asset->brand }} รุ่น {{ $asset->model }}
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>ประเภท:</strong></div>
        <div class="col-md-9">{{ $asset->category->category_name ?? '-' }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>หน่วยงาน:</strong></div>
        <div class="col-md-9">{{ $asset->department->dept_name ?? '-' }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>ผู้ใช้งาน:</strong></div>
        <div class="col-md-9">{{ $asset->current_user }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>สถานที่ตั้ง/งาน:</strong></div>
        <div class="col-md-9">{{ $asset->location }}</div>
    </div>
@php
    $date1 = \Carbon\Carbon::parse($asset->purchase_date);
@endphp
    <div class="row mb-2">
        <div class="col-md-3"><strong>วันซื้อ:</strong></div>
        <div class="col-md-9">{{ $date1->locale('th')->translatedFormat('j M') }} {{ $date1->year + 543 }}</div>
    </div>
<div class="row mb-2">
        <div class="col-md-3"><strong>การรับประกัน:</strong></div>
        <div class="col-md-9">{{ $asset->warranty }}</div>
    </div>
    @php
    $date2 = \Carbon\Carbon::parse($asset->warranty_end);
@endphp
    <div class="row mb-2">
        <div class="col-md-3"><strong>หมดประกัน:</strong></div>
        <div class="col-md-9">{{ $date2->locale('th')->translatedFormat('j M') }} {{ $date2->year + 543 }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-md-3"><strong>สถานะ:</strong></div>
        <div class="col-md-9">
           @php
$status = strtolower(trim($asset->status));
@endphp

<span class="badge bg-{{ 
    $status == 'active' ? 'success' : 
    ($status == 'repair' ? 'warning' : 'danger') 
}}">
    {{ $status }}
</span>
        </div>
    </div>

    <hr>
    <a href="/assets/{{ $asset->id }}/maintenance" class="btn btn-success">
    🛠 ตรวจสอบประจำปี
</a>
<a href="/assets/{{ $asset->id }}/edit" class="btn btn-warning">แก้ไข</a>
    <a href="/assets" class="btn btn-secondary">← กลับ</a>
<hr>

<hr>

<h5 class="mt-4">📜 ประวัติการแก้ไข</h5>

@if($asset->logs->count())
@php
function fieldName($field) {
    return [
        'current_user' => 'ผู้ใช้งาน',
        'location' => 'สถานที่ตั้ง/งาน',
        'procurement' => 'การรับประกัน',
        'warranty_start' => 'เริ่มประกัน',
        'warranty_end' => 'สิ้นสุดประกัน',
    ][$field] ?? $field;
}
@endphp
<div class="table-responsive">
<table class="table table-bordered table-sm table-hover">

    <thead class="table-dark">
        <tr>
            <th width="150">Field</th>
            <th>ค่าเดิม</th>
            <th>ค่าใหม่</th>
            <th width="150">ผู้แก้ไข</th>
            <th width="180">วันที่</th>
        </tr>
    </thead>

    <tbody>
        @foreach($asset->logs->sortByDesc('created_at') as $log)
        <tr>
            <td>
                <span class="badge bg-secondary">
                   {{ fieldName($log->field) }}
                </span>
            </td>

            <td class="text-danger">
                {{ $log->old_value ?? '-' }}
            </td>

            <td class="text-success">
                {{ $log->new_value ?? '-' }}
            </td>

            <td>{{ $log->updated_by }}</td>

            <td>
                {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}
            </td>
        </tr>
        @endforeach
    </tbody>

</table>
</div>
@else
<div class="alert alert-secondary">
    ยังไม่มีประวัติการแก้ไข
</div>
@endif
</div>

@endsection