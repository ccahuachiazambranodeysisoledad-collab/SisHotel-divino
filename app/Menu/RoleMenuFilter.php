<?php

namespace App\Menu;

use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class RoleMenuFilter implements FilterInterface
{
    public function transform($item)
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        if (isset($item['roles']) && is_array($item['roles'])) {
            $userRole = strtolower(trim((string) $user->role));
            $allowedRoles = array_map(fn ($r) => strtolower(trim((string) $r)), $item['roles']);

            if (!in_array($userRole, $allowedRoles, true)) {
                return false;
            }
        }

        return $item;
    }
}