<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background-color:#f3eff9;color:#384252;font-family:Arial,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#f3eff9" style="width:100%;background-color:#f3eff9;">
    <tr>
        <td align="center" style="padding:32px 12px;">
            <!--[if mso]>
            <table role="presentation" width="560" cellpadding="0" cellspacing="0"><tr><td>
            <![endif]-->
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="width:100%;max-width:560px;background-color:#ffffff;border:1px solid #e5def0;border-top:5px solid #61539b;border-radius:24px;">
                <tr>
                    <td style="padding:24px 7% 36px;">
                        <img src="{{ $message->embed(resource_path('mail/crazy-land-logo.png')) }}" width="88" height="88" alt="Crazy Land" style="display:block;width:88px;height:88px;border:0;color:#222c3a;font-size:16px;font-weight:bold;">
                        @yield('content')
                    </td>
                </tr>
            </table>
            <!--[if mso]>
            </td></tr></table>
            <![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
