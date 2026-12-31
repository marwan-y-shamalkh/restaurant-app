@extends('layouts.app')

@section('title', 'تواصل معنا')

@section('content')
    <h2 class="mb-3">تواصل معنا</h2>

    <ul class="list-group">
        <li class="list-group-item"><strong>الهاتف:</strong> <span dir="ltr">{{ $phone }}</span></li>
        <li class="list-group-item"><strong>البريد الإلكتروني:</strong> {{ $email }}</li>
        <li class="list-group-item"><strong>العنوان:</strong> {{ $address }}</li>
    </ul>
@endsection
