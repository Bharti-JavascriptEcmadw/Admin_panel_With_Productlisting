@extends('website.layouts.app')

@section('title', 'Home')

@section('content')

@include('website.home.heroBanner')
@include('website.home.categories')
@include('website.home.deals')
@include('website.home.latestProducts')

@endsection
