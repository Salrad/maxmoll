@extends('admin.layout') @section('admin_content')
<h2>Редактировать продукт</h2>
<a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-3">
        &larr; Назад
    </a>
<form method="POST" action="{{ route('products.update',$product) }}" enctype="multipart/form-data">@csrf @method('PUT')
  <div class="form-group"><label>Название</label><input name="name" class="form-control" value="{{ $product->name }}" required></div>
  <div class="form-group"><label>Категория</label><select name="category_id" class="form-control">@foreach($categories as $c)<option value="{{ $c->id }}" {{ $product->category_id==$c->id? 'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
  <div class="form-group"><label>Цена</label><input name="price" class="form-control" value="{{ $product->price }}" title="Только цифры"></div>
  <div class="form-group"><label>Картинка (замена)</label><input type="file" name="image" class="form-control-file">@if($product->image)<div class="mt-2"><img src="{{ asset('storage/'.$product->image) }}" style="max-width:200px"></div>@endif</div>
  <div class="form-group"><label>Описание</label><textarea name="description" class="form-control">{{ $product->description }}</textarea></div>
  <button class="btn btn-primary">Сохранить</button>
</form>@endsection
