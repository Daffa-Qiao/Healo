<x-app-layout>
    <x-slot name="title">{{ __('admin.add_menu') }}</x-slot>
    <x-slot name="header"><p class="text-xs font-medium text-slate-500">{{ __('admin.menus') }}</p><h1 class="text-lg font-bold text-slate-900">{{ __('admin.add_menu') }}</h1></x-slot>
    <div class="mx-auto max-w-4xl"><form method="POST" action="{{ route('admin.menus.store') }}" class="healo-card space-y-6 p-5 sm:p-8">@csrf @include('admin.menus.partials.form')</form></div>
</x-app-layout>
