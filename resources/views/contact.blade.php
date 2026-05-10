@extends('layout.app')

@section('title', 'contact')

@section('content')
    <h1>Contact us Page</h1>

@endsection

<!-- using parent directive to show parent data and new footer section will show customize data as well -->
<!-- to show extra info like below we have to create footer section and close that section using show directive -->

@section('footer')

    @parent

    <p>My contact page footer info</p>

@endsection

