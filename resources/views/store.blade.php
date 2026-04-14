@extends('base.base')
@section('content')

   {{--@foreach ($product_categories as $pc)
        <h2>{{ $pc->name }}</h2>
        <p>{{ $pc->description }}</p>
    @endforeach--}}
    <h2>Product List</h2>
    <div class= "row row-cols-1 row-cols-md-3 g-4">
        @foreach ($products as $product)
            <div class="col">
                <div class="card">
                <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text"><i>{{ $product->product_category->name }}</i></p>
                <p class="card-text">Rp{{ number_format($product->price, 2,',')}}</p>
                <p class="card-text"> {{ $product->description }}</p>
                </div>
            </div>
         </div> 
        @endforeach
    </div>
@endsection