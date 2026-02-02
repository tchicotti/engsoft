<div class="space-y-6">
    {{-- Título --}}
    <div>
        <flux:heading size="xl">{{ __('Painel de Controle') }}</flux:heading>
        <flux:subheading>{{ __('Visão geral do sistema de biblioteca') }}</flux:subheading>
    </div>

    {{-- Cards de Contadores --}}
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        {{-- Autores --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                    <flux:icon.user class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Autores') }}</flux:text>
                    <flux:heading size="xl">{{ $authorsCount }}</flux:heading>
                </div>
            </div>
            <div class="mt-4">
                <flux:button variant="ghost" href="{{ route('library.authors') }}" wire:navigate class="w-full">
                    <flux:icon.arrow-right class="mr-2 h-4 w-4" />
                    {{ __('Gerenciar Autores') }}
                </flux:button>
            </div>
        </div>

        {{-- Editoras --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                    <flux:icon.building-office class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Editoras') }}</flux:text>
                    <flux:heading size="xl">{{ $publishersCount }}</flux:heading>
                </div>
            </div>
            <div class="mt-4">
                <flux:button variant="ghost" href="{{ route('library.publishers') }}" wire:navigate class="w-full">
                    <flux:icon.arrow-right class="mr-2 h-4 w-4" />
                    {{ __('Gerenciar Editoras') }}
                </flux:button>
            </div>
        </div>

        {{-- Livros --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
                    <flux:icon.book-open class="h-6 w-6 text-green-600 dark:text-green-400" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Livros') }}</flux:text>
                    <flux:heading size="xl">{{ $booksCount }}</flux:heading>
                </div>
            </div>
            <div class="mt-4">
                <flux:button variant="ghost" href="{{ route('library.books') }}" wire:navigate class="w-full">
                    <flux:icon.arrow-right class="mr-2 h-4 w-4" />
                    {{ __('Gerenciar Livros') }}
                </flux:button>
            </div>
        </div>

        {{-- Alunos --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900">
                    <flux:icon.academic-cap class="h-6 w-6 text-amber-600 dark:text-amber-400" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Alunos') }}</flux:text>
                    <flux:heading size="xl">{{ $studentsCount }}</flux:heading>
                </div>
            </div>
            <div class="mt-4">
                <flux:button variant="ghost" href="{{ route('library.students') }}" wire:navigate class="w-full">
                    <flux:icon.arrow-right class="mr-2 h-4 w-4" />
                    {{ __('Gerenciar Alunos') }}
                </flux:button>
            </div>
        </div>

        {{-- Empréstimos --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-100 dark:bg-red-900">
                    <flux:icon.clipboard-document-list class="h-6 w-6 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Empréstimos') }}</flux:text>
                    <flux:heading size="xl">{{ $loansCount }}</flux:heading>
                </div>
            </div>
            <div class="mt-4">
                <flux:button variant="ghost" href="{{ route('library.loans') }}" wire:navigate class="w-full">
                    <flux:icon.arrow-right class="mr-2 h-4 w-4" />
                    {{ __('Gerenciar Empréstimos') }}
                </flux:button>
            </div>
        </div>
    </div>

    {{-- Informações Adicionais --}}
    <div class="grid gap-6 md:grid-cols-2">
        {{-- Empréstimos Ativos --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                        <flux:icon.clock class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Empréstimos Ativos') }}</flux:text>
                        <flux:heading size="xl">{{ $activeLoansCount }}</flux:heading>
                    </div>
                </div>
                <flux:badge color="blue">{{ __('Em andamento') }}</flux:badge>
            </div>
        </div>

        {{-- Empréstimos Atrasados --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-100 dark:bg-red-900">
                        <flux:icon.exclamation-triangle class="h-6 w-6 text-red-600 dark:text-red-400" />
                    </div>
                    <div>
                        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Empréstimos Atrasados') }}</flux:text>
                        <flux:heading size="xl">{{ $overdueLoansCount }}</flux:heading>
                    </div>
                </div>
                @if($overdueLoansCount > 0)
                    <flux:badge color="red">{{ __('Atenção') }}</flux:badge>
                @else
                    <flux:badge color="green">{{ __('Nenhum') }}</flux:badge>
                @endif
            </div>
        </div>
    </div>
</div>
