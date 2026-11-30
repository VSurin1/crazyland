@extends('mail.layout')

@section('title', __('account.reset.subject'))

@section('content')
    <h1 style="margin:8px 0 16px;color:#222c3a;font-size:28px;line-height:1.2;font-weight:800;">{{ __('account.reset.subject') }}</h1>
    <p style="margin:0 0 24px;font-size:16px;line-height:1.5;">{{ __('account.reset.requested') }}</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;">
        <tr>
            <td align="center" bgcolor="#61539b" style="background-color:#61539b;border-radius:12px;mso-padding-alt:15px 18px;">
                <a href="{{ $actionUrl }}" style="display:block;padding:15px 18px;color:#ffffff;font-size:16px;font-weight:bold;line-height:20px;text-align:center;text-decoration:none;">{{ $actionText }}</a>
            </td>
        </tr>
    </table>
    <p style="margin:16px 0 0;font-size:14px;line-height:1.5;color:#515c6c;">{{ __('account.reset.expires', ['minutes' => $expires]) }}</p>
    <p style="margin:12px 0 0;font-size:14px;line-height:1.5;color:#515c6c;">{{ __('account.reset.ignore') }}</p>

    <p style="margin:24px 0 0;padding-top:16px;border-top:1px solid #e5def0;font-size:13px;line-height:1.5;color:#515c6c;">
        {{ __('account.reset.copy_link') }}<br>
        <a href="{{ $actionUrl }}" style="color:#61539b;text-decoration:underline;word-break:break-all;overflow-wrap:anywhere;">{{ $actionUrl }}</a>
    </p>
@endsection
