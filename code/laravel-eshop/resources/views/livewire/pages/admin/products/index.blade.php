<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public Collection $categoryOptions;

    public ?int $editingId = null;

    public string $name = '';

    public ?int $category_id = null;

    public string $sku = '';

    public string $description = '';

    public string $price = '';

    public string $sale_price = '';

    public int $stock_quantity = 0;

    public bool $is_active = true;

    public function mount(): void
    {
        $this->categoryOptions = Category::orderBy('name')->get();
    }

    public function with(): array
    {
        return [
            'products' => Product::with('category')->orderBy('name')->paginate(10),
        ];
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'required|string|max:100|unique:products,sku,'.$this->editingId,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['sale_price'] = $validated['sale_price'] !== '' ? $validated['sale_price'] : null;

        $slug = $baseSlug = Str::slug($validated['name']);
        $suffix = 1;
        while (
            Product::where('slug', $slug)
                ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.(++$suffix);
        }
        $validated['slug'] = $slug;

        if ($this->editingId) {
            Product::findOrFail($this->editingId)->update($validated);
        } else {
            Product::create($validated);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->category_id = $product->category_id;
        $this->sku = $product->sku;
        $this->description = $product->description ?? '';
        $this->price = (string) $product->price;
        $this->sale_price = $product->sale_price !== null ? (string) $product->sale_price : '';
        $this->stock_quantity = $product->stock_quantity;
        $this->is_active = $product->is_active;
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'category_id', 'sku', 'description', 'price', 'sale_price', 'stock_quantity']);
        $this->is_active = true;
    }

    public function delete(int $id): void
    {
        Product::findOrFail($id)->delete();
    }
}; ?>

<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Products') }}</h1>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="name" :value="__('Όνομα')" />
                        <x-text-input wire:model="name" id="name" type="text" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sku" :value="__('SKU')" />
                        <x-text-input wire:model="sku" id="sku" type="text" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" :value="__('Κατηγορία')" />
                        <select wire:model="category_id" id="category_id"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            <option value="">—</option>
                            @foreach ($categoryOptions as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="price" :value="__('Τιμή (€)')" />
                        <x-text-input wire:model="price" id="price" type="number" step="0.01" min="0" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sale_price" :value="__('Τιμή προσφοράς (€)')" />
                        <x-text-input wire:model="sale_price" id="sale_price" type="number" step="0.01" min="0" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('sale_price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="stock_quantity" :value="__('Απόθεμα')" />
                        <x-text-input wire:model="stock_quantity" id="stock_quantity" type="number" min="0" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" :value="__('Περιγραφή')" />
                    <textarea wire:model="description" id="description" rows="3"
                              class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"></textarea>
                </div>

                <div class="flex items-center">
                    <input wire:model="is_active" id="is_active" type="checkbox"
                           class="rounded border-gray-300 text-indigo-600 shadow-sm">
                    <label for="is_active" class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Ενεργό') }}</label>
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('SKU') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Κατηγορία') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Τιμή') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Απόθεμα') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}">
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $product->sku }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $product->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                                @if ($product->sale_price)
                                    <span class="line-through text-gray-400">{{ number_format($product->price, 2) }}€</span>
                                    <span class="text-red-600">{{ number_format($product->sale_price, 2) }}€</span>
                                @else
                                    {{ number_format($product->price, 2) }}€
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $product->stock_quantity }}</td>
                            <td class="px-4 py-3 text-sm text-right space-x-2">
                                <button wire:click="edit({{ $product->id }})" class="text-indigo-600 hover:underline">{{ __('Επεξεργασία') }}</button>
                                <button wire:click="delete({{ $product->id }})" wire:confirm="{{ __('Σίγουρα;') }}" class="text-red-600 hover:underline">{{ __('Διαγραφή') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('Δεν υπάρχουν προϊόντα ακόμα.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
