@extends('user.layout.app')

@section('title', 'Home | IT Management System')

@section('styles')
    @include('user.layout.startup_styles')
    @include('user.layout.homepage_styles')
    @include('user.layout.why_style')
   
    
@endsection

@section('content')

    {{-- Startup hero FIRST --}}
    @include('user.layout.startup_page')

    {{-- Cards hero SECOND --}}
    @include('user.layout.homePage')

    {{-- Why Section THIRD --}}
    @include('user.layout.whySection')


@endsection

@section('scripts')
    @include('user.layout.homepage_scripts')
@endsection
