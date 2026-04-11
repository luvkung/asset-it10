@extends('layouts.app')

@section('content')

<h3>📤 ส่งรายงานประจำปี {{ $year }}</h3>

<form method="POST" action="/reports/submit">
@csrf

<div class="row mb-3">

    <!-- หน่วยงาน -->
    <div class="col-md-4">
        <label>หน่วยงาน</label>
        <select id="department_id"  name="department_id" class="form-control">
            <option value="">-- เลือกหน่วยงาน --</option>

            @foreach($departments as $d)
            <option value="{{ $d->id }}">
                {{ $d->dept_name }}
            </option>
            @endforeach
        </select>
    </div>

    <!-- หัวหน้างาน -->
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

    <!-- ผอ -->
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

<!-- hidden ส่งค่า -->
<input type="hidden" name="department_id" id="hidden_department">

<!-- ตาราง -->
<table class="table table-sm table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Asset</th>
            <th>วันที่ตรวจ</th>
        </tr>
    </thead>
    <tbody id="maintenance-table">
        <tr>
            <td colspan="3" class="text-center text-muted">
                กรุณาเลือกหน่วยงาน
            </td>
        </tr>
    </tbody>
</table>

<button class="btn btn-primary w-100">
    📤 ส่งรายงาน
</button>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {

    console.log('JS Loaded'); // 🔥 debug

    const dropdown = document.getElementById('department_id');

    if (!dropdown) {
        console.log('❌ dropdown not found');
        return;
    }

    dropdown.addEventListener('change', function() {

        let deptId = this.value;

        console.log('เลือกหน่วยงาน:', deptId);

        if (!deptId) return;

        // set hidden
        document.getElementById('hidden_department').value = deptId;

        fetch('/reports/get-maintenance?department_id=' + deptId)
        .then(res => res.json())
        .then(data => {

            console.log('data:', data); // 🔥 debug

            let html = '';

            if (data.length === 0) {
                html = `<tr>
                            <td colspan="3" class="text-center text-danger">
                                ไม่พบข้อมูล ` + deptId +
                           ` </td>
                        </tr>`;
            } else {
                data.forEach((item, index) => {
                    html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.asset.asset_code}</td>
                        <td>${item.inspection_date}</td>
                    </tr>`;
                });
            }

            document.getElementById('maintenance-table').innerHTML = html;
        })
        .catch(err => {
            console.error('ERROR:', err);
        });
    });

});
</script>
@endsection