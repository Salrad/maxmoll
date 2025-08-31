@extends('admin.layout')
@section('admin_content')
<div class="text-center">
    <h1 class="mb-4">Добро пожаловать в админ-панель</h1>
    <p class="lead">Здесь можно управлять категориями и продуктами.</p>
    <div class="d-flex justify-content-center mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-primary mr-2">Категории</a>
        <a href="{{ route('products.index') }}" class="btn btn-success">Продукты</a>
    </div>
</div>
@endsection
