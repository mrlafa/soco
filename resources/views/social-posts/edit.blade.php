@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')
@include('social-posts.form', ['action'=>route('social-posts.update',$socialPost),'method'=>'PUT'])
@endsection
