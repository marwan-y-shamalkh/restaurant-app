@extends('layouts.app')

@section('title', $meal['name'])

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="mb-0">{{ $meal['name'] }}</h3>
        </div>
        <div class="card-body">
            <p><strong>رقم الوجبة:</strong> {{ $meal['id'] }}</p>
            <p><strong>التصنيف:</strong> {{ $categories[$meal['category']] }}</p>
            <p>
                <strong>السعر:</strong> {{ $meal['price'] }} شيكل
                @if ($meal['price'] < 50)
                    <span class="badge bg-danger">عرض خاص</span>
                @endif
            </p>
            <p><strong>وقت التحضير بالدقائق:</strong> {{ $meal['time'] }}</p>
            <p><strong>الوصف:</strong> {{ $meal['description'] }}</p>

            <a href="{{ route('meals.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
        </div>
    </div>
@endsection
