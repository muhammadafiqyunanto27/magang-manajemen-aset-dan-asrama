@extends('layouts.app')

@section('title', 'Error')
@section('content')
<div class="error-message" style="padding: 20px; background-color: #f8d7da; color: #721c24; border-radius: 5px; margin: 20px;">
    <h2>Error</h2>
    <p>{{ $message }}</p>
    <a href="{{ url()->previous() }}" class="btn-return" style="background: #007bff; color: white; padding: 8px 12px; border-radius: 6px; text-decoration: none;">Go Back</a>
</div>
@endsection
