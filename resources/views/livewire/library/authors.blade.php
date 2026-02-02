<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">{{ __('Autores') }}</flux:heading>
        <flux:button variant="primary" wire:click="create" icon="plus">
            {{ __('Novo Autor') }}
        </flux:button>
    </div>

    @if (session()->has('message'))
        <flux:callout variant="success" class="mb-4">
            {{ session('message') }}
        </flux:callout>
    @endif

    <div class="mb-4">
        <flux:input
            wire:model.live.debounce.300ms="search"
            type="search"
            :placeholder="__('Buscar autores...')"
            icon="magnifying-glass"
        />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('ID') }}</flux:table.column>
            <flux:table.column>{{ __('Nome') }}</flux:table.column>
            <flux:table.column>{{ __('Livros') }}</flux:table.column>
            <flux:table.column>{{ __('Ações') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($authors as $author)
                <flux:table.row :key="$author->id">
                    <flux:table.cell>{{ $author->id }}</flux:table.cell>
                    <flux:table.cell>{{ $author->name }}</flux:table.cell>
                    <flux:table.cell>{{ $author->books_count ?? $author->books->count() }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="ghost" wire:click="edit({{ $author->id }})" icon="pencil" />
                            <flux:button size="sm" variant="ghost" wire:click="delete({{ $author->id }})" wire:confirm="{{ __('Tem certeza que deseja excluir este autor?') }}" icon="trash" class="text-red-600 hover:text-red-800" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4" class="text-center py-8">
                        {{ __('Nenhum autor encontrado.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $authors->links() }}
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" name="author-modal" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">
                {{ $editingId ? __('Editar Autor') : __('Novo Autor') }}
            </flux:heading>

            <form wire:submit="save" class="space-y-4">
                <flux:input
                    wire:model="name"
                    :label="__('Nome')"
                    :placeholder="__('Nome do autor')"
                    required
                />

                <div class="flex justify-end gap-2">
                    <flux:button variant="ghost" wire:click="closeModal">
                        {{ __('Cancelar') }}
                    </flux:button>
                    <flux:button variant="primary" type="submit">
                        {{ $editingId ? __('Atualizar') : __('Criar') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
