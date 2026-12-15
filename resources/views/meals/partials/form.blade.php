@csrf
@if(isset($meal)) @method('PUT') @endif
<div class="grid gap-5 sm:grid-cols-2">
    <div><x-input-label for="meal_date" :value="__('nutrition.meal_date')"/><x-text-input id="meal_date" name="meal_date" type="date" max="{{ now()->toDateString() }}" required class="mt-1 w-full" :value="old('meal_date', isset($meal) ? $meal->meal_date->toDateString() : now()->toDateString())"/><x-input-error :messages="$errors->get('meal_date')" class="mt-2"/></div>
    <div><x-input-label for="meal_type" :value="__('nutrition.meal_type')"/><select id="meal_type" name="meal_type" required class="mt-1 w-full rounded-xl border-slate-300">@foreach($mealTypes as $type)<option value="{{ $type->value }}" @selected(old('meal_type', isset($meal) ? $meal->meal_type->value : 'breakfast') === $type->value)>{{ __('nutrition.meal_'.$type->value) }}</option>@endforeach</select><x-input-error :messages="$errors->get('meal_type')" class="mt-2"/></div>
</div>
<div class="mt-5"><x-input-label for="notes" :value="__('nutrition.notes')"/><textarea id="notes" name="notes" rows="4" class="mt-1 w-full rounded-xl border-slate-300" placeholder="{{ __('nutrition.notes_placeholder') }}">{{ old('notes', $meal->notes ?? '') }}</textarea><x-input-error :messages="$errors->get('notes')" class="mt-2"/></div>
@unless(isset($meal))
    @php
        $formItems = old('items', [['serving_unit' => 'g']]);
        $formItems = is_array($formItems) && $formItems !== [] ? array_values($formItems) : [[]];
    @endphp
    <fieldset x-data="{ items: @js($formItems), addItem() { if (this.items.length < 20) this.items.push({ food_name: '', serving_size: '', serving_unit: 'g', calories: '', protein_g: '', carbohydrates_g: '', fat_g: '' }) }, removeItem(index) { this.items.splice(index, 1); if (this.items.length === 0) this.items.push({ food_name: '', serving_size: '', serving_unit: 'g', calories: '', protein_g: '', carbohydrates_g: '', fat_g: '' }) } }" class="mt-6 rounded-2xl border border-slate-200 p-4 sm:p-5">
        <legend class="px-2 text-sm font-bold text-slate-900">{{ __('nutrition.add_food') }} <span class="font-normal text-slate-500">({{ __('nutrition.optional') }})</span></legend>
        <p class="mb-4 text-sm text-slate-500">{{ __('nutrition.manual_food_hint') }}</p>
        <div class="space-y-4">
            <template x-for="(item, index) in items" :key="index">
                <section class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-4 flex items-center justify-between"><h3 class="text-sm font-bold text-slate-800" x-text="'{{ __('nutrition.food_item') }} ' + (index + 1)"></h3><button type="button" @click="removeItem(index)" class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50" aria-label="{{ __('nutrition.remove_food') }}">{{ __('nutrition.remove_food') }}</button></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2"><label :for="`item_food_name_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.food_name') }}</label><input :id="`item_food_name_${index}`" :name="`items[${index}][food_name]`" x-model="item.food_name" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_serving_size_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.serving_size') }}</label><input :id="`item_serving_size_${index}`" :name="`items[${index}][serving_size]`" x-model="item.serving_size" type="number" min="0.01" step="0.01" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_serving_unit_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.serving_unit') }}</label><input :id="`item_serving_unit_${index}`" :name="`items[${index}][serving_unit]`" x-model="item.serving_unit" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_calories_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.calories_with_unit') }}</label><input :id="`item_calories_${index}`" :name="`items[${index}][calories]`" x-model="item.calories" type="number" min="0" step="0.01" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_protein_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.protein_with_unit') }}</label><input :id="`item_protein_${index}`" :name="`items[${index}][protein_g]`" x-model="item.protein_g" type="number" min="0" step="0.01" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_carbohydrates_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.carbohydrates_with_unit') }}</label><input :id="`item_carbohydrates_${index}`" :name="`items[${index}][carbohydrates_g]`" x-model="item.carbohydrates_g" type="number" min="0" step="0.01" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                        <div><label :for="`item_fat_${index}`" class="text-sm font-medium text-slate-700">{{ __('nutrition.fat_with_unit') }}</label><input :id="`item_fat_${index}`" :name="`items[${index}][fat_g]`" x-model="item.fat_g" type="number" min="0" step="0.01" class="mt-1 w-full rounded-xl border-slate-300"/></div>
                    </div>
                </section>
            </template>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3"><button type="button" @click="addItem()" :disabled="items.length >= 20" class="healo-button-secondary"><i data-lucide="plus" class="size-4"></i>{{ __('nutrition.add_another_food') }}</button><span class="text-xs text-slate-500" x-text="`${items.length} / 20`"></span></div>
        @foreach($errors->getMessages() as $field => $messages)
            @if(str_starts_with($field, 'items'))<p role="alert" class="mt-2 text-sm text-rose-700">{{ $messages[0] }}</p>@endif
        @endforeach
    </fieldset>
@endunless
<div class="mt-7 flex flex-wrap gap-3"><button class="healo-button-primary"><i data-lucide="save" class="size-4"></i>{{ isset($meal) ? __('nutrition.update_meal') : __('nutrition.save_meal') }}</button><a href="{{ isset($meal) ? route('meals.show', $meal) : route('meals.index') }}" class="healo-button-secondary">{{ __('nutrition.cancel') }}</a></div>
