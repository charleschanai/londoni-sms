@extends('layouts.guest')

@section('title', app()->getLocale() === 'sw' ? 'Ingia Mfumoni' : 'Login')

@section('auth-content')
    @include('auth.partials.login-form')
@endsection
