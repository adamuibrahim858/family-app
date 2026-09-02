<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class Users extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public bool $showModal = false;
    public bool $isEdit = false;

    public ?int $editingUserId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $phone = '';
    public ?int $role_id = null;

    public function openCreateModal(): void
    {
        $this->reset(['editingUserId', 'name', 'email', 'password', 'phone', 'role_id', 'isEdit']);
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->role_id = $user->roles()->first()?->id;
        $this->password = '';
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function saveUser(): void
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . ($this->editingUserId ?? 'NULL'),
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|string|min:8';
        }

        $this->validate($rules);

        if ($this->isEdit) {
            $user = User::findOrFail($this->editingUserId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
            ]);

            if ($this->password) {
                $user->update(['password' => Hash::make($this->password)]);
            }

            $this->dispatch('notify', message: 'User updated successfully.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone ?: null,
            ]);

            $this->dispatch('notify', message: 'User created successfully.');
        }

        // Sync role
        if ($this->role_id) {
            $user->roles()->sync([$this->role_id]);
        }

        $this->showModal = false;
    }

    public function deleteUser(int $id): void
    {
        User::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'User account deleted.');
    }

    public function render()
    {
        $query = User::with('roles');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);
        $roles = Role::all();

        return view('livewire.admin.users', compact('users', 'roles'))
            ->layout('components.layouts.app', ['title' => 'System Users']);
    }
}
