@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p>Selamat datang, {{ Auth::user()->name }}!</p>

                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                    @else
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-primary">Dashboard Siswa</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection