@component('mail::message')
# Welcome, {{ $user->name }}!

You’ve successfully signed in using Google.

@component('mail::button', ['url' => config('app.url')])
Go to Money Transfer App
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
