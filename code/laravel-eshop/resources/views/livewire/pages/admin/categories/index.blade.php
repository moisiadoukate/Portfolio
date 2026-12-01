<?php

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public Collection $categories;

    public ?int $editingId = null;

    public string $name = '';

    public ?int $parent_id = null;

    public string $description = '';

    public bool $is_active = true;

    public function mount(): void
    {
        $this->loadCategories();
    }

    public function loadCategories(): void
    {
        $this->categories = Category::with('parent')->orderBy('name')->get();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $slug = $baseSlug = Str::slug($validated['name']);
        $suffix = 1;
        while (
            Category::where('slug', $slug)
                ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.(++$suffix);
        }
        $validated['slug'] = $slug;

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($validated);
        } else {
            Category::create($validated);
        }

        $this->resetForm();
        $this->loadCategories();
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->parent_id = $category->parent_id;
        $this->description = $category->description ?? '';
        $this->is_active = $category->is_active;
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'parent_id', 'description']);
        $this->is_active = true;
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
        $this->loadCategories();
    }
}; ?>

<div class="py-12">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Categories') }}</h1>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="name" :value="__('Όνομα')" />
                        <x-text-input wire:model="name" id="name" type="text" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="parent_id" :value="__('Γονική κατηγορία')" />
                        <select wire:model="parent_id" id="parent_id"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            <option value="">—</option>
                            @foreach ($categories as $c)
                                @if ($c->id !== $editingId)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('parent_id')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" :value="__('Περιγραφή')" />
                    <textarea wire:model="description" id="description" rows="2"
                              class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"></textarea>
                </div>

                <div class="flex items-center">
                    <input wire:model="is_active" id="is_active" type="checkbox"
                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                    <label for="is_active" class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Ενεργή') }}</label>
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button type="submit">
                        {{ $editingId ? __('Ενημέρωση') : __('Προσθήκη') }}
                    </x-primary-button>

                    @if ($editingId)
                        <x-secondary-button type="button" wire:click="resetForm">
                            {{ __('Άκυρο') }}
                        </x-secondary-button>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Όνομα') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Γονική') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Κατάσταση') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($categories as $category)
                        <tr wire:key="category-{{ $category->id }}">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $category->parent?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($category->is_active)
                                    <span class="text-green-600 dark:text-green-400">{{ __('Ενεργή') }}</span>
                                @else
                                    <span class="text-gray-400">{{ __('Ανενεργή') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-right space-x-2">
                                <button wire:click="edit({{ $category->id }})" class="text-indigo-600 hover:underline">{{ __('Επεξεργασία') }}</button>
                                <button wire:click="delete({{ $category->id }})" wire:confirm="{{ __('Σίγουρα;') }}" class="text-red-600 hover:underline">{{ __('Διαγραφή') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('Δεν υπάρχουν κατηγορίες ακόμα.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
