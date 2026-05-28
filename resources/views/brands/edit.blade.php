@extends('layouts.app')
@section('title', 'Edit Brand')
@section('content')
@include('brands.form', ['action' => route('brands.update', $brand), 'method' => 'PUT'])
@endsection
