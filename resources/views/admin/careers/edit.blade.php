@extends('layouts.admin')
@section('title', 'Edit Lowongan Karir')
@section('page-title', 'Edit Lowongan Karir')
@section('content')
@include('admin.careers._form', ['career' => $career, 'action' => route('admin.careers.update', $career), 'method' => 'PUT'])
@endsection
