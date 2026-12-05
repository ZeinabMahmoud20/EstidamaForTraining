@extends('layouts.app')

@section('title', 'جهة عمل جديدة')

@section('content')
    <x-page-header title="جهة عمل جديدة" subtitle="إضافة جهة عمل يمكن اختيارها للموظفين المتدربين" />

    @include('employers._form', ['employer' => null])
@endsection
