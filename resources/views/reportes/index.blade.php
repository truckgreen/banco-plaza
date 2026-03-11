<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Panel de Gestión de Reportes') }}
            </h2>
            <a href="{{ route('reportes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                + Crear Reporte
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">Cliente</th>
                            <th class="p-3 border">Monto</th>
                            <th class="p-3 border">Tipo</th>
                            <th class="p-3 border">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reportes as $reporte)
                            <tr>
                                <td class="p-3 border">{{ $reporte->cliente }}</td>
                                <td class="p-3 border font-bold text-green-700">${{ number_format($reporte->monto, 2) }}</td>
                                <td class="p-3 border">{{ $reporte->tipo_transaccion }}</td>
                                <td class="p-3 border">
                                    @can('admin-action')
                                        <div class="flex gap-2">
                                            <a href="{{ route('reportes.edit', $reporte) }}" class="text-blue-600 hover:underline">Editar</a>
                                            <form action="{{ route('reportes.destroy', $reporte) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Solo lectura</span>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
