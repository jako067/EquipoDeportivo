@extends('layout.layout')

@section('title', 'Ofertas')


@section('content')
    <h1>{{__('sales.sales')}}</h1>

    {{__('sales.thereare')}} {{ $sales->count() }} {{__('sales.sales')}}.
    @forelse ($sales as $sale)
        <div>
            <h3>{{ $sale->product }} - {{__('sales.discount')}} {{ $sale->discount }}</h3>
            {{__('sales.finalPrice')}}: {{ $sale->final_price }}
            <br>
            {{__('sales.originalPrice')}}: <s>{{ $sale->original_price }}</s>
            <br>
            {{ $sale->description }}
        </div>
        <hr>
    @empty
        {{__('sales.thereIsNoOfferts')}}
    @endforelse

@endsection
