<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'HEALO') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="healo-app font-sans antialiased">
    <div x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('healo-sidebar') === 'collapsed', languageOpen: false, userOpen: false }" class="min-h-screen bg-[#F8FAFC]">
        @include('layouts.navigation')

        <div :class="sidebarCollapsed ? 'lg:pl-24' : 'lg:pl-64'" class="transition-[padding] duration-200">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white px-4 py-3 sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-[1400px] items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <button @click="sidebarOpen = true" class="grid size-11 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="{{ __('healo.open_navigation') }}">
                            <i data-lucide="menu" class="size-5"></i>
                        </button>
                        <div class="min-w-0">
                            @isset($header)
                                {{ $header }}
                            @else
                                <p class="truncate text-sm font-semibold text-slate-900">{{ __('healo.dashboard') }}</p>
                            @endisset
                        </div>
                    </div>

                    <div class="flex items-center gap-1 sm:gap-2">
                        <div class="relative" @click.outside="languageOpen = false">
                            <button @click="languageOpen = !languageOpen" class="flex min-h-11 items-center gap-2 rounded-xl px-2.5 text-sm font-bold text-slate-600 hover:bg-slate-100" aria-label="{{ __('healo.choose_language') }}" :aria-expanded="languageOpen"><i data-lucide="languages" class="size-4"></i><span class="hidden sm:inline">{{ strtoupper(app()->getLocale()) }}</span><i data-lucide="chevron-down" class="size-3"></i></button>
                            <div x-cloak x-show="languageOpen" x-transition class="absolute right-0 mt-2 w-40 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">@foreach(['id' => 'Indonesia', 'en' => 'English'] as $locale => $label)<form method="POST" action="{{ route('locale.update') }}">@csrf @method('PATCH')<input type="hidden" name="locale" value="{{ $locale }}"><button class="flex min-h-10 w-full items-center justify-between rounded-xl px-3 text-sm font-semibold text-slate-700 hover:bg-emerald-50">{{ $label }}@if(app()->getLocale() === $locale)<i data-lucide="check" class="size-4 text-emerald-600"></i>@endif</button></form>@endforeach</div>
                        </div>
                        <div class="relative" @click.outside="userOpen = false">
                            <button @click="userOpen = !userOpen" class="flex min-h-11 items-center gap-3 rounded-xl p-1.5 pe-2 hover:bg-slate-100" :aria-expanded="userOpen" aria-label="{{ __('healo.account_menu') }}"><span class="grid size-9 place-items-center rounded-full bg-slate-100 text-sm font-bold text-[#17345C]">{{ str(Auth::user()->name)->substr(0, 1)->upper() }}</span><span class="hidden text-left md:block"><span class="block max-w-36 truncate text-sm font-semibold text-[#17345C]">{{ Auth::user()->name }}</span><span class="block text-[11px] text-slate-500">{{ Auth::user()->isAdmin() ? 'Admin' : __('healo.user') }}</span></span><i data-lucide="chevron-down" class="hidden size-4 text-slate-400 md:block"></i></button>
                            <div x-cloak x-show="userOpen" x-transition class="absolute right-0 mt-2 w-52 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl"><a href="{{ route('profile.edit') }}" class="flex min-h-10 items-center gap-2 rounded-xl px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"><i data-lucide="settings" class="size-4"></i>{{ __('healo.settings') }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="flex min-h-10 w-full items-center gap-2 rounded-xl px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50"><i data-lucide="log-out" class="size-4"></i>{{ __('healo.sign_out') }}</button></form></div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-10">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

