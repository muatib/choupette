@extends('admin.temp.layouts.admin_layout')

@section('title', 'Administration')

@section('content')
    @include('admin.temp.partials.products_section')
    @include('admin.temp.partials.orders_section')
    @include('admin.temp.partials.news_section')
    @include('admin.temp.partials.realisations_section')
@endsection
