<?php

use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Items')] class extends Component {
    use WithPagination;

    public string $search = '';

    public string $status = 'all';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function deleteItem(int $id): void
    {
        $item = Item::findOrFail($id);
        $item->delete();

        session()->flash('status', __('Item deleted successfully.'));
    }

    public function with(): array
    {
        $query = Item::query();

        if (trim($this->search) !== '') {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($this->status === 'active') {
            $query->where('is_active', true);
        } elseif ($this->status === 'inactive') {
            $query->where('is_active', false);
        }

        return [
            'items' => $query->latest()->paginate(10),
        ];
    }

    public function rendering(View $view): void
    {
        $view->title('Items');
    }
}; ?>

<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Items') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your items') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search by code or name...') }}" class="sm:max-w-xs" />
                <flux:select wire:model.live="status" class="sm:max-w-xs">
                    <flux:select.option value="all">{{ __('All status') }}</flux:select.option>
                    <flux:select.option value="active">{{ __('Active') }}</flux:select.option>
                    <flux:select.option value="inactive">{{ __('Inactive') }}</flux:select.option>
                </flux:select>
            </div>
            <flux:button variant="primary" :href="route('items.create')" wire:navigate icon="plus">
                {{ __('Add item') }}
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle">
                {{ session('status') }}
            </flux:callout>
        @endif

        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('Code') }}</flux:table.column>
                <flux:table.column>{{ __('Name') }}</flux:table.column>
                <flux:table.column>{{ __('Status') }}</flux:table.column>
                <flux:table.column>{{ __('Created at') }}</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($items as $item)
                    <flux:table.row :key="$item->id">
                        <flux:table.cell class="font-medium">{{ $item->code }}</flux:table.cell>
                        <flux:table.cell>{{ $item->name }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($item->is_active)
                                <flux:badge color="green">{{ __('Active') }}</flux:badge>
                            @else
                                <flux:badge color="zinc">{{ __('Inactive') }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $item->created_at?->format('Y-m-d H:i') }}</flux:table.cell>
                        <flux:table.cell class="flex items-center justify-end gap-2">
                            <flux:button size="sm" variant="ghost" :href="route('items.show', $item)" wire:navigate icon="eye">
                                {{ __('Detail') }}
                            </flux:button>
                            <flux:button size="sm" variant="ghost" :href="route('items.edit', $item)" wire:navigate icon="pencil">
                                {{ __('Edit') }}
                            </flux:button>
                            <flux:button size="sm" variant="danger" icon="trash" wire:click="deleteItem({{ $item->id }})" wire:confirm="{{ __('Are you sure you want to delete this item?') }}">
                                {{ __('Delete') }}
                            </flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="text-center text-zinc-500">
                            {{ __('No items found.') }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        {{ $items->links() }}
    </div>
</section>
