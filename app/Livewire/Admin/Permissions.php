<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Permission;

class Permissions extends Component
{
    public bool $showModal = false;
    public string $name = '';
    public string $module = '';
    public string $guard_name = 'web';

    public function openModal(): void
    {
        $this->reset(['name', 'module', 'guard_name']);
        $this->showModal = true;
    }

    public function savePermission(): void
    {
        $this->validate([
            'name' => 'required|string|max:80|unique:permissions,name',
        ]);

        Permission::create([
            'name' => $this->name,
            'module' => $this->module ?: null,
            'guard_name' => $this->guard_name,
        ]);

        $this->showModal = false;
        $this->dispatch('notify', message: 'Permission created.');
    }

    public function deletePermission(int $id): void
    {
        Permission::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Permission removed.');
    }

    public function render()
    {
        $permissions = Permission::all();
        $groupedPermissions = $permissions->groupBy(function ($p) {
            return explode('.', $p->name)[0] ?? 'general';
        });

        return view('livewire.admin.permissions', compact('permissions', 'groupedPermissions'))
            ->layout('components.layouts.app', ['title' => 'Permission Matrix']);
    }
}
