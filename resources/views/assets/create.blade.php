<h2>เพิ่ม Asset</h2>

<form method="POST" action="/assets/store">
@csrf

Code: <input type="text" name="asset_code"><br>
Name: <input type="text" name="name"><br>

Department:
<select name="department_id">
@foreach($departments as $d)
<option value="{{ $d->id }}">{{ $d->dept_name }}</option>
@endforeach
</select>

<br><br>
<button type="submit">Save</button>
</form>