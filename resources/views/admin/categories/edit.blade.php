@extends('admin.layout') @section('admin_content')
<h2>Редактировать категорию</h2>
<a href="{{ route('categories.index') }}" class="btn btn-outline-secondary mb-3">
        &larr; Назад
    </a>
<form method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT')
  <div class="form-group"><label>Название</label><input name="name" class="form-control" value="{{ $category->name }}" required></div>
  <div class="form-group"><label>Slug (опционально)</label><input name="slug" class="form-control" value="{{ $category->slug }}"></div>
  <button class="btn btn-primary">Сохранить</button>
</form>
@endsection
