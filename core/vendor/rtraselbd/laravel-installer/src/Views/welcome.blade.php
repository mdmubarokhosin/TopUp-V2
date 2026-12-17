@extends('laravelinstaller::layouts.master')

@section('template_title')
    {{ __('Welcome') }}
@endsection

@section('title')
    {{ __('Installer') }}
@endsection

@section('container')
    <p class="text-center">
        {{ __('Easy Installation and Setup Wizard.') }}
    </p>
    <p class="text-center">
        <a href="{{ route('LaravelInstaller::requirements') }}" class="button">
            {{ __('Check Requirements') }}
            <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
        </a>
    </p>
@endsection
