<x-guest-layout>
    <h2 class="text-xl font-bold text-gray-800 text-center mb-1">{{ __('app.auth.welcome_back') }}</h2>
    <p class="text-gray-500 text-sm text-center mb-6">{{ __('app.auth.sign_in_to_continue') }}</p>

    @if(session('status'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.auth.email') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fa fa-envelope text-sm"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com"
                       required autofocus autocomplete="username"
                       class="w-full pl-9 pr-3 py-2.5 border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.auth.password') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fa fa-lock text-sm"></i></span>
                <input type="password" name="password" placeholder="••••••••"
                       required autocomplete="current-password"
                       class="w-full pl-9 pr-3 py-2.5 border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600">
                {{ __('app.auth.remember_me') }}
            </label>
            @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700">{{ __('app.auth.forgot_password') }}</a>
            @endif
        </div>

        <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-sm transition-colors">
            <i class="fa fa-sign-in-alt mr-2"></i>{{ __('app.auth.sign_in') }}
        </button>
    </form>
</x-guest-layout>
