@extends('admin.layout') @section('admin_content')
<h2>Добавить продукт</h2>
<a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-3">
        &larr; Назад
    </a>
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf
  <div class="form-group"><label>Название</label><input name="name" class="form-control" required></div>
  <div class="form-group"><label>Категория</label><select name="category_id" class="form-control">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
  <div class="form-group"><label>Цена</label><input name="price" class="form-control" title="Только цифры"></div>
  <div class="form-group"><label>Картинка</label><input type="file" name="image" class="form-control-file"></div>
  <div class="form-group"><label>Описание</label><textarea name="description" class="form-control"></textarea></div>
  <button class="btn btn-primary">Сохранить</button>
</form>@endsection
