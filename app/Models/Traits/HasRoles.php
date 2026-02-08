<?php

namespace App\Models\Traits;

use App\Models\Role;

trait HasRoles
{
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasPermission($module, $action)
    {
        foreach ($this->roles as $role) {
            foreach ($role->permissions as $perm) {
                if ($perm->module === $module && $perm->action === $action && $perm->pivot->allowed) {
                    return true;
                }
            }
        }
        return false;
    }

    public function attachRole($roleId)
    {
        $this->roles()->syncWithoutDetaching([$roleId]);
    }
}
