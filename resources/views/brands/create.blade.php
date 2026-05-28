@extends('layouts.app')
@section('title', 'New Brand')
@section('content')
@include('brands.form', ['action' => route('brands.store'), 'method' => 'POST'])
@endsection
