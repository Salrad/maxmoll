@extends('admin.layout') @section('admin_content')
<h2>Добавить категорию</h2>
<a href="{{ route('categories.index') }}" class="btn btn-outline-secondary mb-3">
        &larr; Назад
    </a>
<form method="POST" action="{{ route('categories.store') }}">@csrf
  <div class="form-group"><label>Название</label><input name="name" class="form-control" required></div>
  <div class="form-group"><label>Slug (опционально)</label><input name="slug" class="form-control"></div>
  <button class="btn btn-primary">Создать</button>
</form>
@endsection
