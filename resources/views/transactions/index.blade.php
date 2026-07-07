<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Header: Filter & Tambah --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <form method="GET" action="{{ route('transactions.index') }}" class="flex items-center gap-3">
                    <input type="month" name="month" value="{{ $month }}"
                           onchange="this.form.submit()"
                           class="border-warm-200 focus:border-primary-400 focus:ring-primary-400 rounded-md shadow-sm">
                    <noscript><x-primary-button>{{ __('Filter') }}</x-primary-button></noscript>
                </form>

                <button type="button"
                        x-data
                        x-on:click="$dispatch('open-modal', 'transaction-modal'); $dispatch('reset-form')"
                        class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2 transition ease-in-out duration-150">
                    + {{ __('Tambah Transaksi') }}
                </button>
            </div>

            {{-- Daftar Transaksi: Desktop (tabel) --}}
            <div class="hidden sm:block bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($transactions->isEmpty())
                    <div class="p-6 text-center text-sm text-gray-500">Belum ada transaksi bulan ini.</div>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b border-warm-200 text-gray-500 text-xs uppercase tracking-wider">
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3">Catatan</th>
                                <th class="px-6 py-3 text-right">Jumlah</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-warm-200">
                            @foreach ($transactions as $t)
                                <tr class="hover:bg-warm-50">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $t->transaction_date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $t->category->name }}</td>
                                    <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $t->description ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right font-medium {{ $t->type === 'income' ? 'text-income' : 'text-expense' }}">
                                        {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                    x-data
                                                    x-on:click="$dispatch('open-modal', 'transaction-modal'); $dispatch('edit-transaction', {{ json_encode([
                                                        'id' => $t->id,
                                                        'type' => $t->type,
                                                        'category_id' => $t->category_id,
                                                        'amount' => $t->amount,
                                                        'description' => $t->description,
                                                        'transaction_date' => $t->transaction_date->format('Y-m-d'),
                                                    ]) }})"
                                                    class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="inline"
                                                  onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-expense hover:text-expense text-sm font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Daftar Transaksi: Mobile (list card) --}}
            <div class="sm:hidden space-y-4">
                @if ($transactions->isEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">Belum ada transaksi bulan ini.</div>
                @else
                    @foreach ($transactions as $t)
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="font-medium text-sm">{{ $t->category->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $t->transaction_date->format('d/m/Y') }}</p>
                                </div>
                                <p class="font-bold {{ $t->type === 'income' ? 'text-income' : 'text-expense' }}">
                                    {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </p>
                            </div>
                            @if ($t->description)
                                <p class="text-xs text-gray-500 mb-3">{{ $t->description }}</p>
                            @endif
                            <div class="flex gap-3 text-xs font-medium">
                                <button type="button"
                                        x-data
                                        x-on:click="$dispatch('open-modal', 'transaction-modal'); $dispatch('edit-transaction', {{ json_encode([
                                            'id' => $t->id,
                                            'type' => $t->type,
                                            'category_id' => $t->category_id,
                                            'amount' => $t->amount,
                                            'description' => $t->description,
                                            'transaction_date' => $t->transaction_date->format('Y-m-d'),
                                        ]) }})"
                                        class="text-primary-600 hover:text-primary-700">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="inline"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-expense hover:text-expense">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $transactions->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- Modal Tambah/Edit Transaksi --}}
    <div x-data="transactionForm()"
         x-on:reset-form.window="resetForm()"
         x-on:edit-transaction.window="editTransaction($event.detail)"
         x-show="$modal('transaction-modal')"
         x-on:keydown.escape.window="$modal('transaction-modal').close()"
         class="fixed inset-0 z-50 flex items-center justify-center px-4"
         style="display: none;">
        <div x-show="$modal('transaction-modal')"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/40"
             x-on:click="$modal('transaction-modal').close()">
        </div>

        <div x-show="$modal('transaction-modal')"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-4"
             class="relative bg-white rounded-lg shadow-xl w-full max-w-md p-6 z-10">
            <form method="POST" :action="formAction" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="method">

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800" x-text="isEdit ? 'Edit Transaksi' : 'Tambah Transaksi'"></h3>
                    <button type="button" x-on:click="$modal('transaction-modal').close()" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                {{-- Tipe --}}
                <div>
                    <x-input-label for="type" :value="__('Tipe')" />
                    <select id="type" name="type" x-model="form.type" x-on:change="category_id = ''"
                            class="block mt-1 w-full border-warm-200 focus:border-primary-400 focus:ring-primary-400 rounded-md shadow-sm">
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                </div>

                {{-- Kategori --}}
                <div>
                    <x-input-label for="category_id" :value="__('Kategori')" />
                    <select id="category_id" name="category_id" x-model="form.category_id"
                            class="block mt-1 w-full border-warm-200 focus:border-primary-400 focus:ring-primary-400 rounded-md shadow-sm">
                        <option value="">Pilih kategori</option>
                        <template x-for="cat in filteredCategories" :key="cat.id">
                            <option :value="cat.id" x-text="cat.name"></option>
                        </template>
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                {{-- Jumlah --}}
                <div>
                    <x-input-label for="amount" :value="__('Jumlah (Rp)')" />
                    <x-text-input id="amount" type="number" name="amount" x-model="form.amount" step="0.01" min="0" class="block mt-1 w-full" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                {{-- Tanggal --}}
                <div>
                    <x-input-label for="transaction_date" :value="__('Tanggal')" />
                    <x-text-input id="transaction_date" type="date" name="transaction_date" x-model="form.transaction_date" class="block mt-1 w-full" required />
                    <x-input-error :messages="$errors->get('transaction_date')" class="mt-2" />
                </div>

                {{-- Catatan --}}
                <div>
                    <x-input-label for="description" :value="__('Catatan (opsional)')" />
                    <textarea id="description" name="description" x-model="form.description" rows="2"
                              class="block mt-1 w-full border-warm-200 focus:border-primary-400 focus:ring-primary-400 rounded-md shadow-sm"></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <x-secondary-button type="button" x-on:click="$modal('transaction-modal').close()">
                        {{ __('Batal') }}
                    </x-secondary-button>
                    <x-primary-button x-text="isEdit ? 'Simpan' : 'Tambah'"></x-primary-button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function transactionForm() {
            return {
                isEdit: false,
                method: 'POST',
                formAction: '{{ route('transactions.store') }}',
                form: {
                    id: '',
                    type: 'expense',
                    category_id: '',
                    amount: '',
                    description: '',
                    transaction_date: '{{ now()->format('Y-m-d') }}',
                },
                categories: @json($categories),

                get filteredCategories() {
                    return this.categories.filter(c => c.type === this.form.type);
                },

                resetForm() {
                    this.isEdit = false;
                    this.method = 'POST';
                    this.formAction = '{{ route('transactions.store') }}';
                    this.form = {
                        id: '',
                        type: 'expense',
                        category_id: '',
                        amount: '',
                        description: '',
                        transaction_date: '{{ now()->format('Y-m-d') }}',
                    };
                },

                editTransaction(data) {
                    this.isEdit = true;
                    this.method = 'PUT';
                    this.formAction = '{{ url('/transactions') }}/' + data.id;
                    this.form = {
                        id: data.id,
                        type: data.type,
                        category_id: data.category_id,
                        amount: data.amount,
                        description: data.description ?? '',
                        transaction_date: data.transaction_date,
                    };
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
