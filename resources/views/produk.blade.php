<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Produk {{ $value }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Produk: {{ $value }}</h1>

        <!-- panggil komponen alert -->
        <x-alert :type="$type">{{ $message }}</x-alert>

        <p class="mt-3">Parameter diterima: <strong>{{ $value }}</strong></p>
    </div>
</body>
</html>
