<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use App\Models\Role;
use App\Helpers\Helpers;
use App\Models\MenuItem;
use App\Helpers\Paginate;
use App\Helpers\BaseHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Permission;

class MenuItemController extends Controller
{

    public function index(Menu $menu)
    {
        return view('admin.menus.items.index', [
            'menu' => $menu,
            'menuItems' => $menu->items()
                                ->whereNull('parent_id')
                                ->with('children')
                                ->orderBy('order')->get(),
            'permissions' =>  Permission::all(),
            'roles'       =>  Role::all(),
        ]);
        
    }

    public function store(Request $request, Menu $menu)
    {
    $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string',
            'icon' => 'nullable|string',
            'parent_id' => 'nullable|exists:menu_items,id',
        ]);
    // normalizar checkbox
    $request['open_in_new_tab'] = $request->has('open_in_new_tab') ? 1 : 0;
       
    $request['roles'] = $request->input('roles') ? implode(',', $request->input('roles')) : null;
        $request['permissions'] = $request->input('permissions') ? implode(',', $request->input('permissions')) : null;
        
        $menu->items()->create($request->all());

       return response()->json(['success' => true, 'message' => 'Ítem agregado exitosamente.']);

    }
    public function edit(Request $request, MenuItem $item)
    {
       
            return response()->json(['data' => [
                //'menu' => $menu,
                'menuItems' => $item,
                'permissions' =>  Permission::all(),
                'roles'       =>  Role::all()
            ], 
        'message' => 'Ítem agregado exitosamente.']);
    }

    public function update(Request $request, MenuItem $item)
    {
    $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);
    // normalizar checkbox
    $request['open_in_new_tab'] = $request->has('open_in_new_tab') ? 1 : 0;
        $request['roles'] = $request->input('roles') ? implode(',', $request->input('roles')) : null;
        $request['permissions'] = $request->input('permissions') ? implode(',', $request->input('permissions')) : null;
        
        $item->update($request->all());
        return response()->json(['success' => true, 'message' => 'Ítem agregado exitosamente.']);
    }

    public function destroy($itemId = null)
    {
        try {
            // Buscar el ítem por su ID y eliminarlo
            $menuItem = MenuItem::findOrFail($itemId);
            $menuItem->delete();

            // Retornar una respuesta JSON de éxito
            return response()->json(['message' => 'Ítem eliminado exitosamente.'], 200);
        } catch (\Exception $e) {
            // Manejar errores y retornar una respuesta JSON
            return response()->json(['message' => 'Error al eliminar el ítem.', 'error' => $e->getMessage()], 500);
        }
    }


   public function updateOrder(Request $request, $menuId)
    {
        $items = $request->input('items');

        $this->updateMenuItems($items);

        return response()->json(['success' => true]);
    }

    private function updateMenuItems($items, $parentId = null)
    {
        foreach ($items as $index => $item) {
            $menuItem = MenuItem::find($item['id']);
            $menuItem->order = $index;
            $menuItem->parent_id = $parentId;
            $menuItem->save();

            if (isset($item['children'])) {
                $this->updateMenuItems($item['children'], $menuItem->id);
            }
        }
    }
}