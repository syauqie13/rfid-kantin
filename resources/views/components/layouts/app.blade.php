<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kantin Cashless</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 font-sans antialiased min-h-screen">

    <nav class="bg-blue-600 p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center text-white">
            <h1 class="text-xl font-bold">💳 KantinIDN Cashless</h1>
            <span class="text-sm">Mode Kasir</span>
        </div>
    </nav>

    <main class="container mx-auto p-4">
        {{ $slot }}
    </main>

</body>

</html>