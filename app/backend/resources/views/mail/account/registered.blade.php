@extends('mail.layout')

@section('title', __('account.registration.subject'))

@section('content')
    <h1 style="margin:8px 0 16px;color:#222c3a;font-size:28px;line-height:1.2;font-weight:800;">{{ __('account.registration.subject') }}</h1>
    <p style="margin:0;font-size:16px;line-height:1.5;">{{ __('account.registration.created') }}</p>
@endsection
