<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Rental Management') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Noto Sans Khmer', 'Noto Sans SC', 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-950 to-gray-900 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        {{-- Language switcher --}}
        <div class="flex justify-center mb-4">
            <div class="flex items-center gap-1 bg-white/10 rounded-lg p-0.5">
                @foreach(['km' => '🇰🇭', 'en' => '🇬🇧', 'zh' => '🇨🇳'] as $locale => $flag)
                <a href="{{ route('locale.switch', $locale) }}"
                   class="flex items-center gap-1 px-2.5 py-1 rounded text-xs font-medium transition-colors
                          {{ app()->getLocale() === $locale ? 'bg-blue-600 text-white' : 'text-blue-200 hover:bg-white/10' }}">
                    <span>{{ $flag }}</span>
                    <span>{{ __('app.lang.'.$locale) }}</span>
                </a>
                @endforeach
            </div>
        </div>

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-600 mb-4">
                <i class="fa fa-building text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Rental Management</h1>
            <p class="text-blue-300 text-sm mt-1">Room Rental Management System</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            {{ $slot }}
        </div>

        <p class="text-center text-blue-400 text-xs mt-6">&copy; {{ now()->year }} Rental Management System</p>
    </div>

</body>
</html>
