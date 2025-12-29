@extends('layouts.main')

@section('content')
<div class="container my-4">
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mb-0">Daftar Kegiatan</h4>
                </div>
                <div class="col text-end">
                    <a href="{{ route('presence.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Data
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{ $dataTable->table(['class' => 'table table-bordered table-striped w-100']) }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    {{-- Script otomatis untuk menjalankan DataTable --}}
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush