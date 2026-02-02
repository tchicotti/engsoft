<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">{{ __('Livros') }}</flux:heading>
        <flux:button variant="primary" wire:click="create" icon="plus">
            {{ __('Novo Livro') }}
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
            :placeholder="__('Buscar livros...')"
            icon="magnifying-glass"
        />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('ID') }}</flux:table.column>
            <flux:table.column>{{ __('Nome') }}</flux:table.column>
            <flux:table.column>{{ __('Autor') }}</flux:table.column>
            <flux:table.column>{{ __('Ano') }}</flux:table.column>
            <flux:table.column>{{ __('Editora') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Ações') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($books as $book)
                <flux:table.row :key="$book->id">
                    <flux:table.cell>{{ $book->id }}</flux:table.cell>
                    <flux:table.cell>{{ $book->name }}</flux:table.cell>
                    <flux:table.cell>{{ $book->author->name }}</flux:table.cell>
                    <flux:table.cell>{{ $book->published_year }}</flux:table.cell>
                    <flux:table.cell>{{ $book->publisher->name }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($book->isLoaned())
                            <flux:badge color="yellow">{{ __('Emprestado') }}</flux:badge>
                        @else
                            <flux:badge color="green">{{ __('Disponível') }}</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="ghost" wire:click="edit({{ $book->id }})" icon="pencil" />
                            <flux:button size="sm" variant="ghost" wire:click="delete({{ $book->id }})" wire:confirm="{{ __('Tem certeza que deseja excluir este livro?') }}" icon="trash" class="text-red-600 hover:text-red-800" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center py-8">
                        {{ __('Nenhum livro encontrado.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $books->links() }}
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" name="book-modal" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">
                {{ $editingId ? __('Editar Livro') : __('Novo Livro') }}
            </flux:heading>

            <form wire:submit="save" class="space-y-4">
                <flux:input
                    wire:model="name"
                    :label="__('Nome')"
                    :placeholder="__('Nome do livro')"
                    required
                />

                <flux:select wire:model="author_id" :label="__('Autor')" :placeholder="__('Selecione o autor')" required>
                    <flux:select.option value="">{{ __('Selecione o autor') }}</flux:select.option>
                    @foreach ($authors as $author)
                        <flux:select.option value="{{ $author->id }}">{{ $author->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input
                    wire:model="published_year"
                    type="number"
                    :label="__('Ano de Publicação')"
                    :placeholder="__('Ex: 2024')"
                    min="1000"
                    :max="date('Y')"
                    required
                />

                <flux:select wire:model="publisher_id" :label="__('Editora')" :placeholder="__('Selecione a editora')" required>
                    <flux:select.option value="">{{ __('Selecione a editora') }}</flux:select.option>
                    @foreach ($publishers as $publisher)
                        <flux:select.option value="{{ $publisher->id }}">{{ $publisher->name }}</flux:select.option>
                    @endforeach
                </flux:select>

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
