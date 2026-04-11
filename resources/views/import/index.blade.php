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

    @if(session('success'))
<div class="alert alert-success">
    <h5>{{ session('success') }}</h5>

    <p>✅ สำเร็จ: {{ session('successCount') }} รายการ</p>
    <p>❌ ข้าม: {{ session('skipCount') }} รายการ</p>
</div>
@endif

</div>

@endsection