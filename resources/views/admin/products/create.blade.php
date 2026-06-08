@extends('admin.layout')

@section('title', 'إضافة منتج')

@section('content')
    <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @include('admin.products._form')
    </form>
@endsection
