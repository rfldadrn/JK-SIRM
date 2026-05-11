<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <h1 class="text-xl font-bold text-gray-800">Lupa Password</h1>
                <p class="text-sm text-gray-500 mt-1">Hubungi administrator untuk reset password</p>
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
                <p>Untuk mereset password, silakan hubungi Administrator sistem di:</p>
                <p class="font-medium mt-2">admin@unp.ac.id</p>
            </div>
            <a href="<?= BASE_URL ?>/auth/login" class="block text-center mt-4 text-blue-600 hover:underline text-sm">
                &larr; Kembali ke Login
            </a>
        </div>
    </div>
</body>
</html>
