    @extends('layout.app')

    @section('title', 'welcome')


    @section('content')

   @php
        $welcomeText = "Hello, world! Welcome to laravel.";

        $strongText = "<strong> primary alert—check </strong>";
      
        $listPermission = true;

        $score = 50;

        $fruits = ['Mango','Banana','Apple','Pineapple','Plam'];

    @endphp

     <!-- $listPermission = false; -->

    <div class="alert alert-primary" role="alert">

        A simple primary alert—check it out!

    </div>  

    <!-- Echo using double curly braces in laravel -->
    <h1>{{$welcomeText}}</h1>

    <!-- Echo with html tag in php -->
    
    {{$strongText}}
    <!-- way to use html inline command -->
    {!!$strongText!!}

    <!-- If statement -->

    <!-- if($listPermission) -->

    @if($listPermission)

    <ul class="list-group">
        <li class="list-group-item">An item</li>
        <li class="list-group-item">A second item</li>
        <li class="list-group-item">A third item</li>
        <li class="list-group-item">A fourth item</li>
        <li class="list-group-item">And a fifth one</li>
    </ul>

    @endif

    <!-- If-else statement -->
    @if($score >= 80)
    <div class="alert alert-success">Excellent</div>

    @elseif($score >= 60)
    <div class="alert alert-info">Good</div>

    @else
    <div class="alert alert-danger">Need to improve</div>

    @endif
    
    <!-- for statement -->

    @for($i=1; $i<= 10; $i++)
    <div class="m-3 bg-success p-2"><strong>{{$i}}</strong></div>

    @endfor

    <!-- foreach statement -->
    <h2>Fruits List</h2>

    <ul class="list-group">

    @foreach($fruits as $fruit)

    <li class="list-group-item">{{$fruit}}</li>

    @endforeach
     
    </ul>


    @endsection