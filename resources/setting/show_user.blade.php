<table class="table table-hover">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>E-Mail</th>
        <th>Creted At</th>
        <th>Updated At</th>
    </tr>
    <tr>
        <td>{{ $model->id }}</td>
        <td>{{ $model->name }}</td>
        <td>{{ $model->email }}</td>
        <td>{{ Carbon\Carbon::parse($model->created_at)->format('d-m-Y H:i') }}</td>
        <td>{{ Carbon\Carbon::parse($model->updated_at)->format('d-m-Y H:i') }}</td>
    </tr>
</table>
