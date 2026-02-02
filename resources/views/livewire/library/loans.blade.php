<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">{{ __('Empréstimos') }}</flux:heading>
        <flux:button variant="primary" wire:click="create" icon="plus">
            {{ __('Novo Empréstimo') }}
        </flux:button>
    </div>

    @if (session()->has('message'))
        <flux:callout variant="success" class="mb-4">
            {{ session('message') }}
        </flux:callout>
    @endif

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                type="search"
                :placeholder="__('Buscar por livro ou aluno...')"
                icon="magnifying-glass"
            />
        </div>
        <flux:select wire:model.live="filter" class="w-48">
            <flux:select.option value="all">{{ __('Todos') }}</flux:select.option>
            <flux:select.option value="active">{{ __('Ativos') }}</flux:select.option>
            <flux:select.option value="returned">{{ __('Devolvidos') }}</flux:select.option>
            <flux:select.option value="overdue">{{ __('Atrasados') }}</flux:select.option>
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('ID') }}</flux:table.column>
            <flux:table.column>{{ __('Livro') }}</flux:table.column>
            <flux:table.column>{{ __('Aluno') }}</flux:table.column>
            <flux:table.column>{{ __('Data Empréstimo') }}</flux:table.column>
            <flux:table.column>{{ __('Data Devolução') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Ações') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($loans as $loan)
                <flux:table.row :key="$loan->id">
                    <flux:table.cell>{{ $loan->id }}</flux:table.cell>
                    <flux:table.cell>{{ $loan->book->name }}</flux:table.cell>
                    <flux:table.cell>{{ $loan->student->name }}</flux:table.cell>
                    <flux:table.cell>{{ $loan->created_at->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>{{ $loan->due_date->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($loan->returned_at)
                            <flux:badge color="green">{{ __('Devolvido') }}</flux:badge>
                        @elseif ($loan->isOverdue())
                            <flux:badge color="red">{{ __('Atrasado') }}</flux:badge>
                        @else
                            <flux:badge color="blue">{{ __('Ativo') }}</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            @if (!$loan->returned_at)
                                <flux:button size="sm" variant="primary" wire:click="returnBook({{ $loan->id }})" wire:confirm="{{ __('Confirmar devolução do livro?') }}">
                                    {{ __('Devolver') }}
                                </flux:button>
                            @endif
                            <flux:button size="sm" variant="ghost" wire:click="delete({{ $loan->id }})" wire:confirm="{{ __('Tem certeza que deseja excluir este empréstimo?') }}" icon="trash" class="text-red-600 hover:text-red-800" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center py-8">
                        {{ __('Nenhum empréstimo encontrado.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $loans->links() }}
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" name="loan-modal" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">
                {{ __('Novo Empréstimo') }}
            </flux:heading>

            <form wire:submit="save" class="space-y-4">
                <flux:select wire:model="book_id" :label="__('Livro')" :placeholder="__('Selecione o livro')" required>
                    <flux:select.option value="">{{ __('Selecione o livro') }}</flux:select.option>
                    @foreach ($books as $book)
                        <flux:select.option value="{{ $book->id }}">{{ $book->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                @if ($books->isEmpty())
                    <flux:text size="sm" class="text-amber-600">{{ __('Não há livros disponíveis para empréstimo.') }}</flux:text>
                @endif

                <flux:select wire:model="student_id" :label="__('Aluno')" :placeholder="__('Selecione o aluno')" required>
                    <flux:select.option value="">{{ __('Selecione o aluno') }}</flux:select.option>
                    @foreach ($students as $student)
                        <flux:select.option value="{{ $student->id }}">{{ $student->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input
                    wire:model="due_date"
                    type="date"
                    :label="__('Data de Devolução')"
                    :min="now()->addDays(7)->format('Y-m-d')"
                    required
                />
                <flux:text size="sm" class="text-zinc-500">{{ __('Mínimo de 7 dias a partir de hoje. Fins de semana não são permitidos.') }}</flux:text>

                <div class="flex justify-end gap-2">
                    <flux:button variant="ghost" wire:click="closeModal">
                        {{ __('Cancelar') }}
                    </flux:button>
                    <flux:button variant="primary" type="submit">
                        {{ __('Registrar Empréstimo') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
