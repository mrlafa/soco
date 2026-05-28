@extends('layouts.app')
@section('title', 'New Post')
@section('content')
@include('social-posts.form', ['action'=>route('social-posts.store'),'method'=>'POST'])
@endsection
