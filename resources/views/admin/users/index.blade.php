<x-app-layout>
    <x-slot name="title">{{ __('admin.users') }}</x-slot>
    <x-slot name="header"><p class="text-xs font-medium text-slate-500">HEALO Admin</p><h1 class="text-lg font-bold text-slate-900">{{ __('admin.users') }}</h1></x-slot>
    <div class="mx-auto max-w-7xl space-y-6">
        @if(session('status'))<div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ __('admin.'.session('status')) }}</div>@endif
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"><div><p class="healo-kicker">{{ __('admin.account_management') }}</p><h2 class="mt-1 text-2xl font-black text-slate-950">{{ __('admin.users') }}</h2><p class="mt-1 text-sm text-slate-600">{{ __('admin.user_privacy_note') }}</p></div><a href="{{ route('admin.users.create') }}" class="healo-button-primary"><i data-lucide="user-plus" class="size-4"></i>{{ __('admin.add_user') }}</a></div>
        <div class="healo-card overflow-hidden"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm"><thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">{{ __('admin.name') }}</th><th class="px-5 py-3">{{ __('admin.email') }}</th><th class="px-5 py-3">{{ __('admin.created_at') }}</th><th class="px-5 py-3">{{ __('admin.actions') }}</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse($users as $user)
                <tr><td class="px-5 py-4 font-bold text-slate-900">{{ $user->name }}</td><td class="px-5 py-4 text-slate-600">{{ $user->email }}</td><td class="px-5 py-4 text-slate-600">{{ $user->created_at->translatedFormat('d M Y') }}</td><td class="px-5 py-4"><div class="flex items-center gap-2"><a href="{{ route('admin.users.edit', $user) }}" class="healo-button-secondary !min-h-9 !px-3 !py-1.5"><i data-lucide="pencil" class="size-4"></i>{{ __('admin.edit') }}</a><form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm(@js(__('admin.confirm_delete_user', ['name' => $user->name])))">@csrf @method('DELETE')<button class="healo-button-secondary !min-h-9 !border-rose-200 !px-3 !py-1.5 !text-rose-700">{{ __('admin.delete') }}</button></form></div></td></tr>
            @empty
                <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">{{ __('admin.no_users') }}</td></tr>
            @endforelse
        </tbody></table></div></div>{{ $users->links() }}
    </div>
</x-app-layout>
