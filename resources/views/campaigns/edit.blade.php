@extends('layouts.app')
@section('title', 'Edit Campaign')
@section('content')
@include('campaigns.form', ['action'=>route('campaigns.update',$campaign),'method'=>'PUT'])
@endsection
