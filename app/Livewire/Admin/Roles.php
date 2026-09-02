<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Role;
use App\Models\Permission;

class Roles extends Component
{
    public bool $showModal = false;
    public bool $isEdit = false;
    public ?int $editingRoleId = null;

    public string $name = '';
    public string $guard_name = 'web';
    public string $description = '';
    public array $selectedPermissions = [];

    public function openCreateModal(): void
    {
        $this->reset(['editingRoleId', 'name', 'guard_name', 'description', 'selectedPermissions', 'isEdit']);
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->editingRoleId = $role->id;
        $this->name = $role->name;
        $this->guard_name = $role->guard_name;
        $this->description = $role->description ?? '';
        $this->selectedPermissions = $role->permissions->pluck('id')->map(fn($id) => (string)$id)->toArray();
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function saveRole(): void
    {
        $this->validate([
            'name' => 'required|string|max:50|unique:roles,name,' . ($this->editingRoleId ?? 'NULL'),
        ]);

        if ($this->isEdit) {
            $role = Role::findOrFail($this->editingRoleId);
            $role->update([
                'name' => $this->name,
                'guard_name' => $this->guard_name,
                'description' => $this->description ?: null,
            ]);
        } else {
            $role = Role::create([
                'name' => $this->name,
                'guard_name' => $this->guard_name,
                'description' => $this->description ?: null,
            ]);
        }

        $role->permissions()->sync($this->selectedPermissions);

        $this->showModal = false;
        $this->dispatch('notify', message: $this->isEdit ? 'Role updated.' : 'Role created.');
    }

    public function deleteRole(int $id): void
    {
        Role::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Role deleted.');
    }

    public function render()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        // Group permissions by module
        $groupedPermissions = $permissions->groupBy(function ($p) {
            return explode('.', $p->name)[0] ?? 'general';
        });

        return view('livewire.admin.roles', compact('roles', 'permissions', 'groupedPermissions'))
            ->layout('components.layouts.app', ['title' => 'Roles Management']);
    }
}
