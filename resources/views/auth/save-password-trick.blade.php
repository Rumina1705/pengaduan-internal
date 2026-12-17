<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading...</title>
</head>
<body style="display:none;">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Biarkan kosong, ini hanya untuk memancing browser -->
    </form>
    <iframe name="hidden_iframe" id="hidden_iframe" style="display:none;"></iframe>
    <script>
        // Beri jeda sedikit agar browser sempat memproses save password
        setTimeout(function() {
            window.location.href = @json($redirect_url ?? route('login.confirm.wait'));
        }, 500);
    </script>
</body>
</html>
