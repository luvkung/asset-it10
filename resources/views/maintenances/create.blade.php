@extends('layouts.app')

@section('content')

<h3>🛠 ตรวจสอบประจำปี</h3>

<div class="card p-3">

<form method="POST" action="">
@csrf

<div class="mb-3">
    <label>วันที่ตรวจ</label>
    <input 
        type="date" 
        name="inspection_date" 
        class="form-control"
        value="{{ date('Y-m-d') }}"
        required
    >
</div>

@foreach($items as $item)
<div class="card p-2 mb-2">

    <strong>{{ $item->name }}</strong>

    <div class="mt-2">

        <div class="form-check form-check-inline">
            <input class="form-check-input" 
                   type="radio" 
                   name="result[{{ $item->id }}]" 
                   value="yes" 
                   checked>

            <label class="form-check-label">Yes</label>
        </div>

        <div class="form-check form-check-inline">
            <input class="form-check-input" 
                   type="radio" 
                   name="result[{{ $item->id }}]" 
                   value="no">

            <label class="form-check-label">No</label>
        </div>

    </div>

    <input type="text" 
        name="remark[{{ $item->id }}]" 
        class="form-control mt-2" 
        placeholder="หมายเหตุ">

</div>
@endforeach

<button class="btn btn-primary mt-3">💾 บันทึก</button>
<a href="/assets/{{ $asset->id }}" class="btn btn-secondary mt-3">ยกเลิก</a>

</form>

</div>

@endsection