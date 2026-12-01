<x-app-layout>
    <x-slot name="title">{{ __('healo.dashboard') }}</x-slot>
    <x-slot name="header">
        <p class="text-xs font-medium text-slate-500">HEALO</p>
        <h1 class="text-lg font-bold text-slate-900">{{ __('healo.dashboard') }}</h1>
    </x-slot>

    @php
        $hour = now()->hour;
        $firstName = str(Auth::user()->name)->before(' ');
        $greeting = $hour < 11 ? __('dashboard.morning', ['name' => $firstName]) : ($hour < 15 ? __('dashboard.afternoon', ['name' => $firstName]) : __('dashboard.evening', ['name' => $firstName]));
    @endphp

    <div class="mx-auto max-w-[1400px] space-y-6">
        <section class="healo-dashboard-banner overflow-hidden rounded-3xl bg-gradient-to-r from-[#08744F] to-[#159A70] p-6 text-white shadow-lg shadow-emerald-900/10 sm:p-8">
            <p class="text-sm font-semibold text-emerald-100">{{ $greeting }}</p>
            <h2 class="mt-2 text-2xl font-black tracking-tight sm:text-3xl">{{ __('dashboard.banner_title') }}</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50">{{ __('dashboard.banner_body') }}</p>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="healo-card healo-dashboard-stat p-5">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-full bg-sky-50 text-sky-600"><i data-lucide="gauge" class="size-5"></i></span><h3 class="text-sm font-semibold text-[#17345C]">{{ __('healo.bmi') }}</h3></div>
                <p class="mt-4 text-3xl font-bold text-[#17345C]">{{ $latest_bmi ? number_format((float) $latest_bmi->bmi, 1) : '—' }}</p>
                @if($latest_bmi)<p class="mt-1 text-xs text-slate-500">{{ __('healo.bmi_category_'.$latest_bmi->category->value) }}</p>@else<a href="{{ route('bmi.index') }}" class="mt-2 inline-flex text-xs font-bold text-emerald-700">{{ __('dashboard.no_bmi') }}</a>@endif
            </article>

            <article class="healo-card healo-dashboard-stat p-5">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-full bg-amber-50 text-amber-600"><i data-lucide="flame" class="size-5"></i></span><h3 class="text-sm font-semibold text-[#17345C]">{{ __('dashboard.calories_today') }}</h3></div>
                <p class="mt-4 text-2xl font-bold text-[#17345C]">{{ number_format((float) $today_nutrition->calories_consumed) }} <span class="text-sm font-medium text-slate-500">kcal</span></p>
                @if($calorie_percentage !== null)<div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-[#159A70]" style="width: {{ $calorie_percentage }}%"></div></div><p class="mt-2 text-xs text-slate-500">{{ __('dashboard.from_target', ['percentage' => $calorie_percentage]) }}</p>@else<a href="{{ route('nutrition.profile.edit') }}" class="mt-2 inline-flex text-xs font-bold text-emerald-700">{{ __('nutrition.profile') }}</a>@endif
            </article>

            <article class="healo-card healo-dashboard-stat p-5">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-full bg-violet-50 text-violet-600"><i data-lucide="notebook-pen" class="size-5"></i></span><h3 class="text-sm font-semibold text-[#17345C]">{{ __('dashboard.journal_today') }}</h3></div>
                <p class="mt-4 text-lg font-bold text-[#17345C]">{{ $journal_today ? __('dashboard.recorded') : __('dashboard.not_recorded') }}</p>
                <a href="{{ $journal_today ? route('health-journals.index') : route('health-journals.create') }}" class="mt-2 inline-flex text-xs font-bold text-emerald-700">{{ $journal_today ? __('dashboard.view_records') : __('dashboard.write_first_journal') }}</a>
            </article>

            <article class="healo-card healo-dashboard-stat p-5">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-full bg-emerald-50 text-emerald-600"><i data-lucide="utensils" class="size-5"></i></span><h3 class="text-sm font-semibold text-[#17345C]">{{ __('dashboard.nutrition_today') }}</h3></div>
                <p class="mt-4 text-3xl font-bold text-[#17345C]">{{ $main_meals_logged }} <span class="text-sm font-medium text-slate-500">{{ __('dashboard.meal_target') }}</span></p>
                <a href="{{ route('meals.create') }}" class="mt-2 inline-flex text-xs font-bold text-emerald-700">{{ __('dashboard.add_meal') }}</a>
            </article>
        </section>

        <section class="grid gap-5 lg:grid-cols-2">
            <a href="{{ route('health-profile.edit') }}" class="healo-card group p-6 transition hover:-translate-y-0.5 hover:border-emerald-200">
                <span class="grid size-12 place-items-center rounded-2xl bg-sky-50 text-sky-700"><i data-lucide="heart-pulse" class="size-6"></i></span>
                <h3 class="mt-5 text-xl font-black text-[#17345C]">{{ __('dashboard.personal_health_records') }}</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">{{ __('dashboard.personal_health_records_copy') }}</p>
            </a>
            <a href="{{ route('nutrition.index') }}" class="healo-card group p-6 transition hover:-translate-y-0.5 hover:border-emerald-200">
                <span class="grid size-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-700"><i data-lucide="salad" class="size-6"></i></span>
                <h3 class="mt-5 text-xl font-black text-[#17345C]">{{ __('dashboard.nutrition_food') }}</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">{{ __('dashboard.nutrition_food_copy') }}</p>
            </a>
        </section>

        <section class="grid gap-5 xl:grid-cols-[1.35fr_0.65fr]">
            <article x-data="{ period: 30 }" class="healo-card min-w-0 p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="font-bold text-[#17345C]">{{ __('dashboard.health_progress') }}</h3><p class="mt-1 text-xs text-slate-500" x-text="@js(__('dashboard.bmi_trend', ['days' => '__DAYS__'])).replace('__DAYS__', period)"></p></div><div class="flex rounded-xl border border-slate-200 bg-slate-50 p-1">@foreach([7, 30, 90] as $days)<button type="button" @click="period={{ $days }}; window.dispatchEvent(new CustomEvent('dashboard-period', { detail: {{ $days }} }))" :class="period === {{ $days }} ? 'bg-[#159A70] text-white shadow-sm' : 'text-slate-500'" class="min-h-9 rounded-lg px-3 text-xs font-semibold">{{ __('dashboard.days', ['count' => $days]) }}</button>@endforeach</div></div>
                <div class="mt-5 h-64"><canvas id="dashboard-bmi-chart">{{ __('dashboard.chart_empty') }}</canvas><p id="dashboard-chart-empty" class="hidden py-16 text-center text-sm text-slate-500">{{ __('dashboard.chart_empty') }}</p></div>
            </article>

            <article class="healo-card p-5 sm:p-6">
                <h3 class="font-bold text-[#17345C]">{{ __('dashboard.quick_actions') }}</h3>
                <div class="mt-4 grid grid-cols-2 gap-3">@foreach([
                    [route('health-profile.edit'), 'user-round', __('healo.health_profile')],
                    [route('bmi.index'), 'gauge', __('dashboard.view_bmi')],
                    [route('health-journals.create'), 'notebook-pen', __('dashboard.add_journal')],
                    [route('meals.create'), 'utensils', __('dashboard.add_meal')],
                    [route('food-analysis.create'), 'scan-line', __('nutrition.scan_food')],
                    [route('healthy-menus.index'), 'salad', __('nutrition.menus')],
                ] as [$url, $icon, $label])<a href="{{ $url }}" class="flex min-h-20 flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 p-3 text-center text-xs font-semibold text-[#17345C] transition hover:bg-emerald-50"><i data-lucide="{{ $icon }}" class="size-5 text-emerald-700"></i><span>{{ $label }}</span></a>@endforeach</div>
            </article>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const canvas = document.getElementById('dashboard-bmi-chart');
            if (!canvas || !window.Healo?.chart) return;
            const trends = @js($trends);
            const empty = document.getElementById('dashboard-chart-empty');
            const Chart = await window.Healo.chart();
            const chart = new Chart(canvas, { type: 'line', data: { labels: trends[30].labels, datasets: [{ data: trends[30].values, borderColor: '#159A70', backgroundColor: 'rgba(21,154,112,.08)', fill: true, borderWidth: 2, tension: .35 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } } });
            const render = period => { const hasData = (trends[period]?.values ?? []).length > 0; canvas.classList.toggle('hidden', !hasData); empty.classList.toggle('hidden', hasData); chart.data.labels = trends[period].labels; chart.data.datasets[0].data = trends[period].values; chart.update(); };
            render(30);
            window.addEventListener('dashboard-period', event => render(event.detail));
        });
    </script>
</x-app-layout>
