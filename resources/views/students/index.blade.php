@extends('layouts.app')

@section('title', 'Data Students')
@section('page_title', 'Daftar Students')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Daftar Seluruh Students</h3>
    </div>
    <div class="card-body">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NISN</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Birth Place</th>
                    <th>Birth Date</th>
                    <th>Kelas</th>
                    <th>Asal Daerah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $i => $s)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $s->nisn }}</td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->address ?: '-' }}</td>
                        <td>{{ $s->birth_place ?: '-' }}</td>
                        <td>{{ $s->birth_date ? $s->birth_date->format('d/m/Y') : '-' }}</td>
                        <td>{{ $s->kelas ?: '-' }}</td>
                        <td>{{ $s->asal_daerah ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .styled-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 14px;
    }
    .styled-table th, .styled-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }
    .styled-table th {
        background: #f4f4f4;
        font-weight: bold;
    }
</style>
@endsection
