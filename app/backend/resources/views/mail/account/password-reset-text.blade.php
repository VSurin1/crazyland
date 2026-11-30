{{ __('account.reset.subject') }}

{{ __('account.reset.requested') }}

{{ $actionText }}
{!! $actionUrl !!}

{{ __('account.reset.expires', ['minutes' => $expires]) }}
{{ __('account.reset.ignore') }}
