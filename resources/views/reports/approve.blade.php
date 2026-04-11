@extends('layouts.app')

@section('content')

<h3>📋 รายงานรออนุมัติ</h3>

@foreach($reports as $r)
<div class="card p-3 mb-3">

<h5>
รายงานการบำรุงรักษาอุปกรณ์คอมพิวเตอร์และเครือข่าย  
ประจำปี {{ $r->year }}
</h5>

<table class="table table-sm">
<tr>
    <th>Asset</th>
    <th>วันที่</th>
</tr>

@foreach($r->maintenances as $m)
<tr>
    <td>{{ $m->asset->asset_code }}</td>
    <td>{{ $m->inspection_date }}</td>
</tr>
@endforeach
</table>

@if(session('user')['emp_id'] == $r->supervisor_emp && $r->status == 'submitted')
<form method="POST" action="/reports/{{ $r->id }}/approve-supervisor">
@csrf
<button class="btn btn-warning">อนุมัติ (หัวหน้า)</button>
</form>
@endif

@if(session('user')['emp_id'] == $r->director_emp && $r->status == 'supervisor_approved')
<form method="POST" action="/reports/{{ $r->id }}/approve-director">
@csrf
<button class="btn btn-success">อนุมัติ (ผอ.)</button>
</form>
@endif

</div>
@endforeach