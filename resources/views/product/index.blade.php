@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])
@section('content')
<div class="row">
@foreach ($viewData["products"] as $product)
<div class="col-md-4 col-lg-3 mb-2">
<div class="card">
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        {{-- Truy cập trực tiếp qua relationship --}}
        <td>{{ $product->category->name }}</td>
        <td>{{ $product->price }}</td>
        <td>{{-- Actions --}}</td>
        </tr>
<img src="{{ asset('/storage/'.$product->getImage()) }}" class="card-img-top">

<div class="card-body text-center">
<a href="{{ route('product.show', ['id'=> $product->getId()])
}}" class="btn bg-primary text-white">{{ $product->getName() }}</a>
</div>
</div>
</div>
@endforeach
</div>
@endsection