<h2>·°È‰¢ Asset</h2>

<form method="POST" action="/assets/{{ $asset->id }}/update">
@csrf

Code: <input type="text" name="asset_code" value="{{ $asset->asset_code }}"><br>
Name: <input type="text" name="name" value="{{ $asset->name }}"><br>

Department:
<select name="department_id">
@foreach($departments as $d)
<option value="{{ $d->id }}" {{ $asset->department_id == $d->id ? 'selected' : '' }}>
{{ $d->dept_name }}
</option>
@endforeach
</select>

<br><br>
<button type="submit">Update</button>
</form>