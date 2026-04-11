@extends('layouts.app')

@section('content')
<h3>📤 ส่งรายงานประจำปี {{ $year }}</h3>

<form method="POST" class="row mb-3">
@csrf

<div class="row mb-3">
    <div class="col-md-4">
        <label>หน่วยงาน</label>
        <select name="department_id" class="form-control" onchange="this.form.submit()" >
            <option value="">-- เลือกหน่วยงาน --</option>

            @foreach($departments as $d)
            <option value="{{ $d->id }}" 
                {{ $department_id == $d->id ? 'selected' : '' }}>
                {{ $d->dept_name }}
            </option>
            @endforeach

        </select>
    </div>
    <div class="col-md-4">
        <label>หัวหน้างาน</label>
        <select name="supervisor_emp" class="form-control" required>
            @foreach($supervisors as $s)
            <option value="{{ $s->emp_id }}">
                {{ $s->name }} ({{ $s->position }})
            </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>ผอ.กอง</label>
        <select name="director_emp" class="form-control" required>
            @foreach($directors as $d)
            <option value="{{ $d->emp_id }}">
                {{ $d->name }} ({{ $d->position }})
            </option>
            @endforeach
        </select>
    </div>

    
</div>

<table class="table table-sm table-bordered">
<tr>
    <th>#</th>
    <th>Asset</th>
    <th>วันที่ตรวจ</th>
</tr>

@foreach($maintenances as $i=>$m)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $m->asset->asset_code }}</td>
    <td>{{ $m->inspection_date }}</td>
</tr>
@endforeach
</table>

<button class="btn btn-primary">📤 ส่งรายงาน</button>
</form>
@endsection
