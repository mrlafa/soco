@extends('layouts.app')
@section('title', 'Edit Lead')
@section('content')
@include('leads.form', ['action'=>route('leads.update',$lead),'method'=>'PUT'])
@endsection
