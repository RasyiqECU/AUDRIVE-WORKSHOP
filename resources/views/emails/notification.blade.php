<x-mail::message>
# {{ $data['title'] ?? 'Notifikasi AUDrive' }}

Halo {{ $recipientName }},

{{ $data['message'] ?? 'Ada pembaruan untuk Anda di AUDrive.' }}

@if(! empty($data['detail']))
<x-mail::panel>
{{ $data['detail'] }}
</x-mail::panel>
@endif

@if(! empty($data['action_url']))
<x-mail::button :url="$data['action_url']">
Lihat Detail
</x-mail::button>
@endif

Salam,<br>
{{ config('app.name') }}
</x-mail::message>
