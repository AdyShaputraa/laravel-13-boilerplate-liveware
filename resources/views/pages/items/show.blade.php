<?php

use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Item Detail')] class extends Component {
    public Item $item;
}; ?>

<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Item Detail') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('View item information') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="flex flex-col gap-4 max-w-2xl">
        <flux:field>
            <flux:label>{{ __('Code') }}</flux:label>
            <flux:input :value="$item->code" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Name') }}</flux:label>
            <flux:input :value="$item->name" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Description') }}</flux:label>
            <flux:textarea disabled rows="4">{{ $item->description }}</flux:textarea>
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Status') }}</flux:label>
            <div>
                @if ($item->is_active)
                    <flux:badge color="green">{{ __('Active') }}</flux:badge>
                @else
                    <flux:badge color="zinc">{{ __('Inactive') }}</flux:badge>
                @endif
            </div>
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Created at') }}</flux:label>
            <flux:input :value="$item->created_at?->format('Y-m-d H:i:s')" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Updated at') }}</flux:label>
            <flux:input :value="$item->updated_at?->format('Y-m-d H:i:s')" disabled />
        </flux:field>

        <div class="flex items-center gap-2">
            <flux:button variant="primary" :href="route('items.edit', $item)" wire:navigate icon="pencil">{{ __('Edit') }}</flux:button>
            <flux:button variant="ghost" :href="route('items.index')" wire:navigate>{{ __('Back to list') }}</flux:button>
        </div>
    </div>
</section>
