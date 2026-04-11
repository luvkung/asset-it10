@extends('layouts.app')

@section('content')

<h3>✏️ แก้ไขสินทรัพย์</h3>

<form method="POST" action="/assets/{{ $asset->id }}/update">
@csrf

<div class="mb-2">
    <label>ผู้ใช้งาน</label>
    <input type="text" name="current_user" class="form-control" value="{{ $asset->current_user }}">
</div>

<div class="mb-2">
    <label>สถานที่ตั้ง/งาน</label>
    <input type="text" name="location" class="form-control" value="{{ $asset->location }}">
</div>

<div class="mb-2">
    <label>การรับประกัน</label>
    <input type="text" name="procurement" class="form-control" value="{{ $asset->procurement }}">
</div>

<div class="mb-2">
    <label>เริ่มประกัน</label>
    <input type="date" name="warranty_start" class="form-control" value="{{ $asset->warranty_start }}">
</div>

<div class="mb-2">
    <label>สิ้นสุดประกัน</label>
    <input type="date" name="warranty_end" class="form-control" value="{{ $asset->warranty_end }}">
</div>
<div class="mb-2">
    <label>สถานะ</label>
    <select name="status" class="form-control">

        <option value="active" {{ $asset->status == 'active' ? 'selected' : '' }}>
            ใช้งาน
        </option>

        <option value="repair" {{ $asset->status == 'repair' ? 'selected' : '' }}>
            ซ่อม
        </option>

        <option value="retired" {{ $asset->status == 'retired' ? 'selected' : '' }}>
            จำหน่าย
        </option>

    </select>
</div>
<button class="btn btn-primary">บันทึก</button>
<a href="/assets/{{ $asset->id }}" class="btn btn-secondary">ยกเลิก</a>

</form>

@endsection