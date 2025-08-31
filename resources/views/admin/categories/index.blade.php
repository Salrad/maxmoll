@extends('admin.layout') @section('admin_content')
<div class="d-flex justify-content-between mb-3"><h2>Категории</h2><a href="{{ route('categories.create') }}" class="btn btn-primary">Добавить</a></div>
<table class="table"><thead><tr><th>ID</th><th>Название</th><th>Slug</th><th>Действия</th></tr></thead><tbody>
@foreach($categories as $cat)<tr><td>{{ $cat->id }}</td><td>{{ $cat->name }}</td><td>{{ $cat->slug }}</td><td>
<a href="{{ route('categories.edit',$cat) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
<form method="POST" action="{{ route('categories.destroy',$cat) }}" style="display:inline;">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Delete</button></form>
</td></tr>@endforeach
</tbody></table>{{ $categories->links() }}@endsection
