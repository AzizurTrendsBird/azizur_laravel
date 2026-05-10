@extends('layout.app')

@section('title', 'product')

@section('content')

<div class="row">

     <div class="col col-md-12">

        <h2>{{ $pageTitle ?? 'Something Else'}}</h2>
        <!-- <h2>Product List Page</h2> -->
       <!--  @php
            echo "<pre>";
            print_r($products);
            echo "</pre>";
        @endphp -->

        <div class="row">       
            

            @if(isset($products)&& !empty($products))

            @foreach($products as $product)

            <!-- Product information -->

            @include('components.products.product_info', ['item'=>$product])

            @endforeach

            @else

            <div class="col col-md-12">

                <div class="alert alert-info">No products found.</div>

            </div>

            @endif
        
        </div>       

     </div>

</div>

@endsection