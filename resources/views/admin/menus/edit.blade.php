<x-app-layout>
    <x-slot name="title">{{ __('admin.edit_menu') }}</x-slot>
    <x-slot name="header"><p class="text-xs font-medium text-slate-500">{{ __('admin.menus') }}</p><h1 class="text-lg font-bold text-slate-900">{{ __('admin.edit_menu') }}</h1></x-slot>
    <div class="mx-auto max-w-4xl"><form method="POST" action="{{ route('admin.menus.update', $menu) }}" class="healo-card space-y-6 p-5 sm:p-8">@csrf @method('PUT') @include('admin.menus.partials.form', ['menu' => $menu])</form></div>
</x-app-layout>
