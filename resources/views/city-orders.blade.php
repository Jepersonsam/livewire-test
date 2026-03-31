<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Order per Kota</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="antialiased bg-gray-50">
    <x-navbar />

    <div class="px-8 pb-8 max-w-7xl mx-auto">
        
        <livewire:city-order-report />

    </div>

    @livewireScripts
</body>
</html>
