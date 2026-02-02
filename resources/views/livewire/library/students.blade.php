<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">{{ __('Alunos') }}</flux:heading>
        <flux:button variant="primary" wire:click="create" icon="plus">
            {{ __('Novo Aluno') }}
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
            :placeholder="__('Buscar alunos...')"
            icon="magnifying-glass"
        />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('ID') }}</flux:table.column>
            <flux:table.column>{{ __('Nome') }}</flux:table.column>
            <flux:table.column>{{ __('E-mail') }}</flux:table.column>
            <flux:table.column>{{ __('Telefone') }}</flux:table.column>
            <flux:table.column>{{ __('Empréstimos Ativos') }}</flux:table.column>
            <flux:table.column>{{ __('Ações') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($students as $student)
                <flux:table.row :key="$student->id">
                    <flux:table.cell>{{ $student->id }}</flux:table.cell>
                    <flux:table.cell>{{ $student->name }}</flux:table.cell>
                    <flux:table.cell>{{ $student->email }}</flux:table.cell>
                    <flux:table.cell>{{ $student->phone }}</flux:table.cell>
                    <flux:table.cell>{{ $student->activeLoans->count() }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="ghost" wire:click="edit({{ $student->id }})" icon="pencil" />
                            <flux:button size="sm" variant="ghost" wire:click="delete({{ $student->id }})" wire:confirm="{{ __('Tem certeza que deseja excluir este aluno?') }}" icon="trash" class="text-red-600 hover:text-red-800" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center py-8">
                        {{ __('Nenhum aluno encontrado.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $students->links() }}
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" name="student-modal" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">
                {{ $editingId ? __('Editar Aluno') : __('Novo Aluno') }}
            </flux:heading>

            <form wire:submit="save" class="space-y-4">
                <flux:input
                    wire:model="name"
                    :label="__('Nome')"
                    :placeholder="__('Nome do aluno')"
                    required
                />

                <flux:input
                    wire:model="email"
                    type="email"
                    :label="__('E-mail')"
                    :placeholder="__('email@exemplo.com')"
                    required
                />

                <flux:input
                    wire:model="phone"
                    :label="__('Telefone')"
                    :placeholder="__('(00) 00000-0000')"
                    x-mask="(99) 99999-9999"
                    required
                />
                <flux:text size="sm" class="text-zinc-500">{{ __('Formato: (XX) XXXXX-XXXX') }}</flux:text>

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
