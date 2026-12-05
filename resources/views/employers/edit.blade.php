@extends('layouts.app')

@section('title', 'تعديل جهة العمل')

@section('content')
    <x-page-header :title="'تعديل: '.$employer->name" subtitle="تحديث بيانات جهة العمل وموقعها على الخريطة" />

    @include('employers._form')
@endsection
