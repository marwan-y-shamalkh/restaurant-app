@extends('layouts.app')

@section('title', 'أوقات الدوام')

@section('content')
    <h2 class="mb-3">أوقات الدوام</h2>

    <table class="table table-bordered bg-white">
        <tr>
            <th>السبت - الأربعاء</th>
            <td>من 10 صباحاً حتى 10 مساءً</td>
        </tr>
        <tr>
            <th>الخميس</th>
            <td>من 10 صباحاً حتى 12 ليلاً</td>
        </tr>
        <tr>
            <th>الجمعة</th>
            <td>من 2 ظهراً حتى 12 ليلاً</td>
        </tr>
    </table>
@endsection
