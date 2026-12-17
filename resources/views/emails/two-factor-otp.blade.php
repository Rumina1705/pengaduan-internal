<x-mail::message>
# Kode Verifikasi Login (2FA)

Gunakan kode OTP berikut untuk menyelesaikan proses login ke **{{ config('app.name') }}**:

<x-mail::panel>
<div style="text-align:center; font-size:28px; font-weight:800; letter-spacing:6px;">
{{ $code }}
</div>
</x-mail::panel>

Kode ini berlaku selama **5 menit**. Jangan bagikan kode ini kepada siapa pun.

Jika Anda tidak merasa melakukan login, abaikan email ini dan segera amankan akun Anda.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
