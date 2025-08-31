@extends('layouts.frontend')
@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <h1>Maxmoll — Динамично развивающаяся компания</h1>
        <p class="lead">Техника и электроника</p>
    </div>
</div>
<div class="row">
  @foreach($products as $product)
    <div class="col-6 col-md-4 product-card">
      <div class="card">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top product-image" alt="{{$product->name}}">
        @else
          <div class="card-img-top product-image d-flex align-items-center justify-content-center bg-light text-muted">no image</div>
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $product->name }}</h5>
          <p class="card-text small text-muted">{{ $product->category->name ?? '' }}</p>
          <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
          <div class="d-flex justify-content-between align-items-center">
            <strong>{{ number_format($product->price,2) }} ₽</strong>
            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-outline-primary">Подробнее</a>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>
<div class="row mt-4"><div class="col-12">{{ $products->links() }}</div></div>
@endsection
