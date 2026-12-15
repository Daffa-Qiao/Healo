<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DietPreference;
use App\Enums\MealType;
use App\Http\Controllers\Controller;
use App\Models\HealthyMenu;
use App\Services\Audit\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HealthyMenuController extends Controller
{
    public function index(): View
    {
        return view('admin.menus.index', ['menus' => HealthyMenu::query()->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.menus.create', $this->formOptions());
    }

    public function store(Request $request, AuditLogService $audit): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['ingredients'] = $this->ingredients($data['ingredients']);
        $menu = HealthyMenu::query()->create($data);
        $audit->record($request->user(), 'admin.menu.created', $menu);

        return to_route('admin.menus.index')->with('status', 'menu_created');
    }

    public function edit(HealthyMenu $menu): View
    {
        return view('admin.menus.edit', $this->formOptions() + ['menu' => $menu]);
    }

    public function update(Request $request, HealthyMenu $menu, AuditLogService $audit): RedirectResponse
    {
        $data = $this->validatedData($request, $menu);
        $data['ingredients'] = $this->ingredients($data['ingredients']);
        $menu->update($data);
        $audit->record($request->user(), 'admin.menu.updated', $menu);

        return to_route('admin.menus.index')->with('status', 'menu_updated');
    }

    public function toggleStatus(Request $request, HealthyMenu $menu, AuditLogService $audit): RedirectResponse
    {
        $menu->update(['active' => ! $menu->active]);
        $audit->record($request->user(), $menu->active ? 'admin.menu.activated' : 'admin.menu.deactivated', $menu);

        return back()->with('status', $menu->active ? 'menu_activated' : 'menu_deactivated');
    }

    public function destroy(Request $request, HealthyMenu $menu, AuditLogService $audit): RedirectResponse
    {
        $audit->record($request->user(), 'admin.menu.deleted', $menu);
        $menu->delete();

        return to_route('admin.menus.index')->with('status', 'menu_deleted');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?HealthyMenu $menu = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('healthy_menus', 'slug')->ignore($menu?->id)],
            'meal_type' => ['required', Rule::enum(MealType::class)],
            'diet_preference' => ['required', Rule::enum(DietPreference::class)],
            'calories' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'protein_g' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'carbohydrates_g' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'fat_g' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'ingredients' => ['required', 'string', 'max:10000'],
            'preparation' => ['required', 'string', 'max:20000'],
            'source' => ['required', 'string', 'max:100'],
            'attribution' => ['nullable', 'string', 'max:255'],
            'active' => ['required', 'boolean'],
        ]);
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return ['mealTypes' => MealType::cases(), 'dietPreferences' => DietPreference::cases()];
    }

    /** @return list<string> */
    private function ingredients(string $ingredients): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $ingredients) ?: [])
            ->map(fn (string $ingredient): string => trim($ingredient))
            ->filter()
            ->values()
            ->all();
    }
}
