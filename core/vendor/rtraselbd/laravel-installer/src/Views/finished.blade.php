@extends('laravelinstaller::layouts.master')

@section('template_title')
    {{ __('Installation Finished') }}
@endsection

@section('title')
    <i class="fa fa-flag-checkered fa-fw" aria-hidden="true"></i>
    {{ __('Installation Finished') }}
@endsection

@section('container')
    <div class="alert text-center">
        <strong>{{ __('Default Login Info') }}</strong>
        <p>
            <b>{{ __('Email:') }}</b> {{ __('admin@admin.com') }}
        </p>
        <p>
            <b>{{ __('Password:') }}</b> {{ __('12345678') }}
        </p>
    </div>
    <div class="buttons">
        <a href="{{ url('/admin') }}" class="button">{{ __('Login to Admin Panel') }}</a>
    </div>
@endsection
