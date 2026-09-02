<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Setting;

class Settings extends Component
{
    public array $settings = [];
    public bool $showModal = false;

    public string $key = '';
    public string $value = '';
    public string $type = 'string';
    public string $group = 'general';

    public function mount(): void
    {
        $this->loadSettings();
    }

    public function loadSettings(): void
    {
        $this->settings = Setting::all()->groupBy('group')->map(fn($items) => $items->toArray())->toArray();
    }

    public function openModal(): void
    {
        $this->reset(['key', 'value', 'type', 'group']);
        $this->showModal = true;
    }

    public function saveSetting(): void
    {
        $this->validate([
            'key' => 'required|string|max:100',
            'value' => 'nullable|string',
        ]);

        Setting::updateOrCreate(
            ['key' => $this->key],
            [
                'value' => $this->value,
                'type' => $this->type,
                'group' => $this->group,
            ]
        );

        $this->showModal = false;
        $this->loadSettings();
        $this->dispatch('notify', message: 'Setting saved successfully.');
    }

    public function updateSetting(string $key, string $value): void
    {
        Setting::where('key', $key)->update(['value' => $value]);
        $this->dispatch('notify', message: "Setting '{$key}' updated.");
    }

    public function deleteSetting(int $id): void
    {
        Setting::findOrFail($id)->delete();
        $this->loadSettings();
        $this->dispatch('notify', message: 'Setting removed.');
    }

    public function render()
    {
        return view('livewire.admin.settings')
            ->layout('components.layouts.app', ['title' => 'Global Settings']);
    }
}
