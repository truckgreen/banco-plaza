<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Reporte: #') . $reporte->id }} 🏦
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('reportes.update', $reporte) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nombre del Cliente:</label>
                        <input type="text" name="cliente" value="{{ $reporte->cliente }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Monto ($):</label>
                        <input type="number" name="monto" step="0.01" value="{{ $reporte->monto }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Tipo de Transacción:</label>
                        <select name="tipo_transaccion" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="Deposito" {{ $reporte->tipo_transaccion == 'Deposito' ? 'selected' : '' }}>Depósito</option>
                            <option value="Retiro" {{ $reporte->tipo_transaccion == 'Retiro' ? 'selected' : '' }}>Retiro</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow transition">
                            Actualizar Reporte
                        </button>
                        <a href="{{ route('reportes.index') }}" class="text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
