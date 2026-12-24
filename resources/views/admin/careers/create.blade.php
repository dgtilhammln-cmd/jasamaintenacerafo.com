@extends('layouts.admin')
@section('title', 'Tambah Lowongan Karir')
@section('page-title', 'Tambah Lowongan Karir')
@section('content')
@include('admin.careers._form', ['career' => null, 'action' => route('admin.careers.store'), 'method' => 'POST'])
@endsection
