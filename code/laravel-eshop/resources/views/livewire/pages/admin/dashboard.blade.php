<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    //
}; ?>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Admin') }}</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="{{ route('admin.categories.index') }}" wire:navigate
               class="block bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 hover:shadow-md transition">
                <h2 class="text-lg font-medium text-gray-800 dark:text-gray-200">{{ __('Categories') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Διαχείριση κατηγοριών προϊόντων') }}</p>
            </a>

            <a href="{{ route('admin.products.index') }}" wire:navigate
               class="block bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 hover:shadow-md transition">
                <h2 class="text-lg font-medium text-gray-800 dark:text-gray-200">{{ __('Products') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Διαχείριση προϊόντων και αποθέματος') }}</p>
            </a>
        </div>
    </div>
</div>
