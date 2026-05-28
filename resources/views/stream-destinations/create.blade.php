@extends('layouts.app')
@section('title', 'New Stream Destination')
@section('content')
@include('stream-destinations.form', ['action'=>route('stream-destinations.store'),'method'=>'POST'])
@endsection
