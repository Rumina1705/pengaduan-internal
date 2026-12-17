<x-mail::message>
# Apakah Ini Anda?

Kami mendeteksi upaya login ke akun **{{ config('app.name') }}** Anda.

<x-mail::panel>
**Waktu:** {{ $confirmation->created_at->timezone(config('app.timezone'))->format('d M Y H:i:s') }}  
**Alamat IP:** {{ $confirmation->ip_address ?: '-' }}  
**Jenis Perangkat:** {{ $confirmation->device_type ?: '-' }}  
**Browser:** {{ $confirmation->browser ?: '-' }}  
**Sistem Operasi:** {{ $confirmation->platform ?: '-' }}
</x-mail::panel>

Jika ini benar Anda, klik tombol di bawah untuk memverifikasi identitas.

<x-mail::button :url="$approveUrl">IYA, INI SAYA</x-mail::button>

Jika ini bukan Anda, batalkan proses login:

<x-mail::button :url="$denyUrl" color="error">BUKAN SAYA</x-mail::button>

Link konfirmasi ini hanya dapat digunakan sekali dan akan kedaluwarsa. Jika Anda tidak merasa melakukan login, segera amankan akun Anda.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>