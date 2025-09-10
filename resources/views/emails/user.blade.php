@component('mail::message')
# {{ $subject }}

{{ $messageContent }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent