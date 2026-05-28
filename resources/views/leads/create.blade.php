@extends('layouts.app')
@section('title', 'New Lead')
@section('content')
@include('leads.form', ['action'=>route('leads.store'),'method'=>'POST'])
@endsection
