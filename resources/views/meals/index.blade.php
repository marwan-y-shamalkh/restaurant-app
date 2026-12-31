@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h2 class="mb-3">قائمة الطعام</h2>

    <div class="mb-3">
        <a href="{{ route('meals.index') }}" class="btn btn-sm btn-outline-success">الكل</a>
        @foreach ($categories as $key => $category)
            <a href="{{ route('meals.category', $key) }}" class="btn btn-sm btn-outline-success">{{ $category }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الوجبة</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($meals as $meal)
                    {{-- تلوين أول صف وآخر صف --}}
                    <tr @class(['table-success' => $loop->first, 'table-warning' => $loop->last])>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $meal['name'] }}
                            @if ($meal['price'] < 50)
                                <span class="badge bg-danger">عرض خاص</span>
                            @endif
                        </td>
                        <td>{{ $categories[$meal['category']] }}</td>
                        <td>{{ $meal['price'] }} شيكل</td>
                        <td>
                            <a href="{{ route('meals.show', $meal['id']) }}" class="btn btn-sm btn-primary">التفاصيل</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">لا يوجد عناصر حالياً</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
