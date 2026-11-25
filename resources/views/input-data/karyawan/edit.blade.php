
@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
    @include('input-data.karyawan.form', [
        'employee' => $employee
    ])
@endsection
