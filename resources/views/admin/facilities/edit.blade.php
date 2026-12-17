@extends('layouts.admin')

@section('title', 'Edit Fasilitas Sekolah')
@section('header_title', 'Perbarui Fasilitas Sekolah')

@section('content')
<div class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
    @include('admin.facilities._form', ['facility' => $facility])
</div>
@endsection
