@extends('layouts.app')

@section('content')

<h3 class="mb-3">นำเข้าข้อมูลจาก Excel</h3>

<div class="card p-4 shadow">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/import" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            
            <input type="file" name="file" class="form-control">
        </div>

        <button class="btn btn-primary">Upload & Import</button>
    </form>

    <hr>

    <h5>ตัวอย่างตาราง Excel</h5>

    <table class="table table-bordered mt-2">
        <tr class="table-dark">
            <th>asset_code</th>
            <th>name</th>
            <th>department_code</th>
            <th>status</th>
        </tr>
        <tr>
            <td>IT001</td>
            <td>Computer Dell</td>
            <td>551205</td>
            <td>active</td>
        </tr>
    </table>

</div>

@endsection