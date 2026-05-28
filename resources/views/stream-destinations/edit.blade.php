@extends('layouts.app')
@section('title', 'Edit Stream Destination')
@section('content')
@include('stream-destinations.form', ['action'=>route('stream-destinations.update',$streamDestination),'method'=>'PUT'])
@endsection
