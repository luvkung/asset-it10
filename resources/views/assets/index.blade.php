@extends('layouts.app')

@section('content')

<h3 class="mb-3">?? Asset List</h3>

<a href="/assets/create" class="btn btn-primary mb-3">
    + เพิ่ม Asset
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Code</th>
            <th>Name</th>
            <th>Department</th>
            <th width="150">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($assets as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->asset_code }}</td>
            <td>{{ $a->name }}</td>
            <td>{{ $a->department->dept_name ?? '-' }}</td>
            <td>
                <a href="/assets/{{ $a->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                <a href="/assets/{{ $a->id }}/delete" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('ยืนยันการลบ?')">
                   Delete
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection