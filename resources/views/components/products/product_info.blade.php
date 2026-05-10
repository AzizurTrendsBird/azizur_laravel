
<!-- As ususal code -->
<!-- <div class="col col-md-3 mt-1"> 
                <div class="card" style="width: 18rem;">
                    <img src="{{ asset('assets/images/products/'. $product->image) }}" class="card-img-top img-fluid" alt= "{{ $product->name }}">                       
                        <div class="card-body">                 
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{$product->short_description}}</p>
                            <a href="{{url('product-details/'.$product->id)}}" class="btn btn-primary">Go somewhere</a>
                        </div>
                </div>
            </div>   -->
            <!-- End of column card --> 
        

<!-- More dynamic code -->

            <div class="col col-md-3 mt-1"> 
                <div class="card" style="width: 18rem;">
                    <img src="{{ asset('assets/images/products/'. $item->image) }}" class="card-img-top img-fluid" alt= "{{ $product->name }}">
                       
                        <div class="card-body">                    
                            
                            <h5 class="card-title">{{ $item->name }}</h5>

                            <p class="card-text">{{$item->short_description}}</p>
                            <a href="{{url('product-details/'.$product->id)}}" class="btn btn-primary">Go somewhere</a>
                        </div>

                </div>

            </div>  <!-- End of column card -->