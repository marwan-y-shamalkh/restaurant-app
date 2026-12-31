@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="text-danger">404</h1>
        <h3>الصفحة غير موجودة</h3>
        <a href="{{ route('home') }}" class="btn btn-success">الرئيسية</a>
    </div>
@endsection
