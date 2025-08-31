@extends('layouts.frontend')
@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid" alt="">
        @else
          <div class="bg-light text-center py-5">no image</div>
        @endif
    </div>
    <div class="col-md-6">
        <h2>{{ $product->name }}</h2>
        <p class="text-muted">Категория: {{ $product->category->name ?? '' }}</p>
        <p>{{ $product->description }}</p>
        <h4>{{ number_format($product->price,2) }} ₽</h4>
        <button class="btn btn-primary" id="add-to-cart">В корзину</button>
    </div>
</div>
@push('scripts')
<script>
    document.getElementById('add-to-cart')?.addEventListener('click', function(){
        alert('Товар добавлен в корзину (демо)');
    });
</script>
@endpush
@endsection
