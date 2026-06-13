<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gerenciar Pagamentos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Solicitar Novo Pagamento</h3>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payments.store') }}">
                        @csrf
                        <div class="grid grid-cols-4 gap-4">
                            <div class="col-span-3">
                                <x-input-label for="amount" :value="__('Valor')" />
                                <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" min="0" name="amount" :value="old('amount')" required autofocus />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>
                            <div class="col-span-1">
                                <x-input-label for="currency" :value="__('Moeda')" />
                                <select id="currency" name="currency" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required style="height: 42px;">
                                    @foreach($currencies as $currency)
                                        <option value="{{ $currency }}" {{ old('currency', 'BRL') == $currency ? 'selected' : '' }}>
                                            {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('currency')" class="mt-2" />
                            </div>
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Enviar Solicitação') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Minhas Solicitações de Pagamento</h3>

                    <div class="mb-4">
                        <form method="GET" action="{{ route('payments.index') }}">
                            <x-input-label for="status_filter" :value="__('Filtrar por Status')" class="sr-only" />
                            <select name="status" id="status_filter" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Todos</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Aprovado</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeitado</option>
                                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expirado</option>
                            </select>
                            <x-primary-button class="ml-2">
                                {{ __('Filtrar') }}
                            </x-primary-button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuário</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor Local</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor em EUR</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taxa de Câmbio</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                    @if (Auth::user()->is_finance)
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($payments as $payment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">€{{ number_format($payment->amount_in_eur, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->exchange_rate, 6) }} ({{ $payment->exchange_rate_source }})</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ ['pending' => 'bg-yellow-100 text-yellow-800', 'approved' => 'bg-green-100 text-green-800', 'rejected' => 'bg-red-100 text-red-800', 'expired' => 'bg-gray-100 text-gray-800'][$payment->status] }}">
                                                {{ [
                                                    'pending' => 'Pendente',
                                                    'approved' => 'Aprovado',
                                                    'rejected' => 'Rejeitado',
                                                    'expired' => 'Expirado'
                                                ][$payment->status] ?? $payment->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                        @if (Auth::user()->is_finance && $payment->status == 'pending')
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <form method="POST" action="{{ route('payments.update', $payment) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <x-primary-button class="bg-green-500 hover:bg-green-700">Aprovar</x-primary-button>
                                                </form>
                                                <form method="POST" action="{{ route('payments.update', $payment) }}" class="inline ml-2">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <x-text-input type="text" name="reason" placeholder="Motivo da rejeição" class="text-sm py-1 px-2" />
                                                    <x-danger-button class="ml-1">Rejeitar</x-danger-button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->is_finance ? '9' : '7' }}" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Nenhuma solicitação de pagamento encontrada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
