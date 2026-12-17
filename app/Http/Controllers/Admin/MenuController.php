<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Services\RawPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly RawPageService $rawPages) {}

    public function index(): View
    {
        $menus = Menu::withCount('items')->orderBy('location')->orderBy('name')->get();

        return view('admin.menus.index', compact('menus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['required', 'in:header,footer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $menu = Menu::create([
            'name' => $data['name'],
            'location' => $data['location'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.menus.edit', $menu)
            ->with('success', "Menu '{$menu->name}' created.");
    }

    public function edit(Menu $menu): View
    {
        $menu->load(['rootItems.children', 'items']);
        $rawPages = $this->rawPages->all();

        return view('admin.menus.edit', compact('menu', 'rawPages'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['required', 'in:header,footer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $menu->update([
            'name' => $data['name'],
            'location' => $data['location'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Menu settings updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $name = $menu->name;
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', "Menu '{$name}' deleted.");
    }

    public function storeItem(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'target' => ['required', 'in:_self,_blank'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['parent_id'])) {
            $parent = MenuItem::where('menu_id', $menu->id)->find($data['parent_id']);
            if (! $parent) {
                return back()->with('error', 'Parent item must belong to the same menu.');
            }
        }

        $maxOrder = (int) MenuItem::where('menu_id', $menu->id)
            ->where('parent_id', $data['parent_id'] ?? null)
            ->max('sort_order');

        MenuItem::create([
            'menu_id' => $menu->id,
            'parent_id' => $data['parent_id'] ?? null,
            'label' => $data['label'],
            'url' => $data['url'],
            'target' => $data['target'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', "Menu item '{$data['label']}' added.");
    }

    public function updateItem(Request $request, Menu $menu, MenuItem $item): RedirectResponse
    {
        abort_if($item->menu_id !== $menu->id, 404);

        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'target' => ['required', 'in:_self,_blank'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $parentId = $data['parent_id'] ?? null;
        if ($parentId === $item->id) {
            return back()->with('error', 'A menu item cannot be its own parent.');
        }

        $item->update([
            'label' => $data['label'],
            'url' => $data['url'],
            'parent_id' => $parentId,
            'target' => $data['target'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Menu item '{$item->label}' updated.");
    }

    public function destroyItem(Menu $menu, MenuItem $item): RedirectResponse
    {
        abort_if($item->menu_id !== $menu->id, 404);
        $label = $item->label;
        $item->delete();

        return back()->with('success', "Menu item '{$label}' deleted.");
    }

    public function reorderItems(Request $request, Menu $menu): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer'],
            'items.*.parent_id' => ['nullable', 'integer'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data['items'] as $row) {
            MenuItem::where('menu_id', $menu->id)
                ->where('id', $row['id'])
                ->update([
                    'parent_id' => $row['parent_id'] ?? null,
                    'sort_order' => $row['sort_order'],
                ]);
        }

        return response()->json(['status' => 'ok']);
    }
}
