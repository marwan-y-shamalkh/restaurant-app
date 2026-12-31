@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="text-center py-5">
        <h1>أهلاً وسهلاً في مطعم سدرة</h1>
        <p>عنا أكلات فلسطينية ومشروبات وحلويات</p>
        <a href="{{ route('meals.index') }}" class="btn btn-success">قائمة الطعام</a>
    </div>
@endsection
