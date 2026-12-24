@extends('layouts.admin')
@section('title', 'Edit Proyek')
@section('page-title', 'Edit Proyek')
@section('content')
@include('admin.projects._form', ['project' => $project, 'action' => route('admin.projects.update', $project), 'method' => 'PUT'])
@endsection
