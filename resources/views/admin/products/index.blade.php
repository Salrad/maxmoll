@extends('admin.layout') @section('admin_content')
<div class="d-flex justify-content-between mb-3"><h2>Продукты</h2><a href="{{ route('products.create') }}" class="btn btn-primary">Добавить</a></div>
<table class="table"><thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Действия</th></tr></thead><tbody>
@foreach($products as $p)<tr><td>{{ $p->id }}</td><td>{{ $p->name }}</td><td>{{ $p->category->name ?? '' }}</td><td>{{ number_format($p->price,2) }}</td><td>
<a href="{{ route('products.edit',$p) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
<form method="POST" action="{{ route('products.destroy',$p) }}" style="display:inline;">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Delete</button></form>
</td></tr>@endforeach
</tbody></table>{{ $products->links() }}@endsection
