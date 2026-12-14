<?php

namespace App\Classes\Theme;

use App\Models\MenuItem;
use App\Models\Permission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class Menu
{
    public static function renderMenu()
    {
        $user = auth()->user();
        // Verificar que $user no sea null antes de acceder a sus propiedades
        $roleSlug = ($user && $user->role) ? $user->role->slug : null;
        $roles = $roleSlug ? [$roleSlug] : [];

        // Permisos del usuario (nombres en minúsculas)
        // 1) Permisos por el rol "propietario" (App\Models\Role)
        $permByCustomRole = ($user && $user->role)
            ? $user->role->permissions()->pluck('name')->map(function ($n) { return strtolower(trim($n)); })->all()
            : [];

        // 2) Permisos vía Spatie (directos o por roles Spatie), si el trait está disponible
        $permBySpatie = [];
        if ($user && method_exists($user, 'getAllPermissions')) {
            try {
                $permBySpatie = $user->getAllPermissions()
                    ->pluck('name')
                    ->map(function ($n) { return strtolower(trim($n)); })
                    ->all();
            } catch (\Throwable $e) {
                // Ignorar silenciosamente si no hay tablas/relaciones de Spatie configuradas
                $permBySpatie = [];
            }
        }

        // Unión de permisos (únicos)
        $userPerms = array_values(array_unique(array_merge($permByCustomRole, $permBySpatie)));

        // Recuperar todos los ítems activos del menú (sin filtrar todavía)
        $menuItems = MenuItem::where('active', 1)
            ->orderBy('order')
            ->get()
            ->toArray();

        // Construir la estructura del menú jerárquico
        $menuTree = self::buildMenuTree($menuItems);

        // Crear un mapa id->name para permisos referenciados por los ítems (si almacenan IDs en CSV)
        $allPermissionIds = collect($menuItems)
            ->pluck('permissions')
            ->filter()
            ->flatMap(function ($csv) {
                return collect(explode(',', (string)$csv))
                    ->map(function ($v) { return trim($v); })
                    ->filter();
            })
            ->unique()
            ->map(function ($id) { return (int) $id; })
            ->filter()
            ->values()
            ->all();

        $permIdToName = [];
        if (!empty($allPermissionIds)) {
            $permIdToName = Permission::whereIn('id', $allPermissionIds)
                ->pluck('name', 'id')
                ->map(function ($n) { return strtolower(trim($n)); })
                ->toArray();
        }

        // Filtrar árbol por permisos/roles (padres se mantienen si algún hijo es visible)
        $filteredTree = self::filterMenuTree($menuTree, $userPerms, $roles, $permIdToName);

        return self::generateMenuHTML($filteredTree);
    }

    private static function buildMenuTree($menuItems, $parentId = null)
    {
        $menu = [];
        foreach ($menuItems as $item) {
            if ($item['parent_id'] == $parentId) {
                $item['submenu'] = self::buildMenuTree($menuItems, $item['id']);
                $menu[] = $item;
            }
        }
        return $menu;
    }

    private static function filterMenuTree(array $menuItems, array $userPerms, array $roleSlugs, array $permIdToName): array
    {
        $filtered = [];
        foreach ($menuItems as $item) {
            $children = $item['submenu'] ?? [];
            $childrenFiltered = self::filterMenuTree($children, $userPerms, $roleSlugs, $permIdToName);

            $canSeeItem = self::canSeeItem($item, $userPerms, $roleSlugs, $permIdToName);

            // Mantener el padre si él o cualquiera de sus hijos es visible
            if ($canSeeItem || !empty($childrenFiltered)) {
                $item['submenu'] = $childrenFiltered;
                $filtered[] = $item;
            }
        }
        return $filtered;
    }

    private static function canSeeItem(array $item, array $userPerms, array $roleSlugs, array $permIdToName): bool
    {
        // 1) Evaluar permisos si existen en el ítem
        $itemPermCsv = $item['permissions'] ?? '';
        $itemPermCsv = is_null($itemPermCsv) ? '' : $itemPermCsv;
        $itemPermTokens = array_filter(array_map('trim', explode(',', (string)$itemPermCsv)));

        if (!empty($itemPermTokens)) {
            // Tokens podrían ser IDs o nombres; intentamos mapear IDs a nombres
            $itemPermNames = [];
            foreach ($itemPermTokens as $token) {
                if (ctype_digit($token)) {
                    $id = (int) $token;
                    if (isset($permIdToName[$id])) {
                        $itemPermNames[] = $permIdToName[$id];
                    }
                } else {
                    $itemPermNames[] = strtolower($token);
                }
            }

            if (!empty(array_intersect($userPerms, $itemPermNames))) {
                return true;
            }
            // Si el ítem define permisos pero el usuario no coincide, negar (aunque roles coincidan)
            return false;
        }

        // 2) Fallback: evaluar roles si el ítem NO tiene permisos definidos
        $itemRolesCsv = $item['roles'] ?? '';
        $itemRoles = array_filter(array_map('trim', explode(',', (string)$itemRolesCsv)));

        if (!empty($itemRoles)) {
            return !empty(array_intersect($roleSlugs, $itemRoles));
        }

        // 3) Sin permisos ni roles → NO visible por defecto (seguridad por defecto)
        return false;
    }

    private static function generateMenuHTML($menuItems)
{
    $html = '';
    foreach ($menuItems as $item) {
        $hasSubmenu = !empty($item['submenu']);

    // URL cruda y flag UI para abrir en nueva pestaña
    $rawUrl = $item['url'] ?? '';
    $openInNewTab = (bool)($item['open_in_new_tab'] ?? false);

        // Asegúrate de que la URL sea válida (resolver relativas)
        $url = (!empty($rawUrl) && !preg_match('/^(http|https):\/\//', $rawUrl))
            ? url($rawUrl)
            : $rawUrl;

    // No forzar _blank para externos; respetar el flag del ítem

        $targetAttr = $openInNewTab ? ' target="_blank" rel="noopener noreferrer"' : '';

        $html .= '<li class="menu-item ' . ($hasSubmenu ? 'menu-item-submenu' : '') . '" aria-haspopup="true" ' . ($hasSubmenu ? 'data-menu-toggle="hover"' : '') . '>';
        $html .= '<a href="' . ($url ?? '#') . '"' . $targetAttr . ' class="menu-link ' . ($hasSubmenu ? 'menu-toggle' : '') . '">';
        if (!empty($item['icon'])) {
            $html .= '<i class="menu-icon ' . $item['icon'] . '"></i>';
        }
        $html .= '<span class="menu-text">' . $item['title'] . '</span>';
        if ($hasSubmenu) {
            $html .= '<i class="menu-arrow"></i>';
        }
        $html .= '</a>';

        if ($hasSubmenu) {
            $html .= '<div class="menu-submenu"><span class="menu-arrow"></span><ul class="menu-subnav">';
            $html .= '<li class="menu-item menu-item-parent" aria-haspopup="true"><span class="menu-link"><span class="menu-text">' . $item['title'] . '</span></span></li>';
            $html .= self::generateMenuHTML($item['submenu']); // Generar submenús recursivamente
            $html .= '</ul></div>';
        }

        $html .= '</li>';
    }
    return $html;
}
}