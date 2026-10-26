<?php

use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Edit Item')] class extends Component {
    public Item $item;

    public string $code = '';

    public string $name = '';

    public string $description = '';

    public bool $is_active = true;

    public function mount(Item $item): void
    {
        $this->item = $item;
        $this->code = $item->code;
        $this->name = $item->name;
        $this->description = $item->description ?? '';
        $this->is_active = (bool) $item->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('items', 'code')->ignore($this->item->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $this->item->update($validated);

        session()->flash('status', __('Item updated successfully.'));

        $this->redirect(route('items.index'), navigate: true);
    }
}; ?>

<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Edit Item') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Update item information') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-2xl">
        <flux:input wire:model="code" :label="__('Code')" required />
        <flux:input wire:model="name" :label="__('Name')" required />
        <flux:textarea wire:model="description" :label="__('Description')" rows="4" />
        <flux:switch wire:model="is_active" :label="__('Active')" />

        <div class="flex items-center gap-2">
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            <flux:button variant="ghost" :href="route('items.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
        </div>
    </form>
</section>
