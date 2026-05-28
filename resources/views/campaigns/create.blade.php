@extends('layouts.app')
@section('title', 'New Campaign')
@section('content')
@include('campaigns.form', ['action'=>route('campaigns.store'),'method'=>'POST'])
@endsection
