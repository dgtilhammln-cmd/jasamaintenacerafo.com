@extends('layouts.admin')
@section('title', 'Tambah Proyek')
@section('page-title', 'Tambah Proyek')
@section('content')
@include('admin.projects._form', ['project' => null, 'action' => route('admin.projects.store'), 'method' => 'POST'])
@endsection
