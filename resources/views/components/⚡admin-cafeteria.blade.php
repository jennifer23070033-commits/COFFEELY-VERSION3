<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Producto;
use App\Models\Pedido;

new class extends Component
{
    use WithFileUploads;

    public $tabActiva = 'pedidos'; // 'pedidos' o 'productos'

    public $nombre = '';
    public $descripcion = '';
    public $precio = '';
    public $categoria = 'desayunos';
    public $imagen;

    public function agregarProducto()
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'precio' => 'required|numeric|min:1',
            'categoria' => 'required',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $rutaImagen = $this->imagen ? '/storage/' . $this->imagen->store('productos', 'public') : null;

        Producto::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio,
            'categoria' => $this->categoria,
            'imagen' => $rutaImagen,
            'disponible' => true,
        ]);

        $this->reset(['nombre', 'descripcion', 'precio', 'imagen']);
        session()->flash('status', 'Producto agregado al menú.');
    }

    public function actualizarPrecio($id, $nuevoPrecio)
    {
        if ($nuevoPrecio > 0) {
            Producto::where('id', $id)->update(['precio' => $nuevoPrecio]);
            session()->flash('status', 'Precio actualizado correctamente.');
        }
    }

    public function toggleDisponible($id)
    {
        $prod = Producto::findOrFail($id);
        $prod->update(['disponible' => !$prod->disponible]);
    }

    public function marcarListo($pedidoId)
    {
        Pedido::where('id', $pedidoId)->update(['estatus' => 'listo']);
        session()->flash('status', '¡Pedido marcado como LISTO para recoger!');
    }

    public function marcarEntregado($pedidoId)
    {
        Pedido::where('id', $pedidoId)->update(['estatus' => 'entregado']);
        session()->flash('status', 'Pedido entregado y cerrado.');
    }

    public function with(): array
    {
        return [
            'productos' => Producto::orderBy('categoria')->get(),
            'pedidos' => Pedido::with('detalles.producto')
                ->whereIn('estatus', ['pendiente', 'listo'])
                ->latest()
                ->get(),
        ];
    }
};
?>

<div class="min-h-screen bg-stone-200 flex justify-center" wire:poll.5s>
    <div class="w-full max-w-4xl bg-[#FAF8F5] border-x-[14px] border-[#8B4513] shadow-2xl flex flex-col min-h-screen">

        <!-- BARRA SUPERIOR DE NAVEGACIÓN -->
        <nav class="flex flex-wrap items-center justify-between px-6 py-3 border-b-2 border-zinc-300 bg-white gap-3">
            <div class="flex items-center gap-3">
                <span class="text-2xl font-black text-amber-500 lowercase">coffeely</span>
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-[#8B4513] border border-amber-300">
                    Cafetería
                </span>
            </div>

            <div class="flex items-center gap-2 text-sm font-bold">
                <button wire:click="$set('tabActiva', 'pedidos')"
                        class="px-3 py-1.5 rounded-md transition {{ $tabActiva === 'pedidos' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Pedidos de Alumnos ({{ count($pedidos) }})
                </button>
                <button wire:click="$set('tabActiva', 'productos')"
                        class="px-3 py-1.5 rounded-md transition {{ $tabActiva === 'productos' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Editar Menú y Precios
                </button>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs font-bold text-zinc-600 hover:text-amber-600">
                    Ver Menú
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1 text-xs font-bold rounded-full border border-zinc-400 hover:bg-zinc-200">
                        Salir
                    </button>
                </form>
            </div>
        </nav>

        @if (session()->has('status'))
            <div class="bg-emerald-100 border-b border-emerald-400 text-emerald-800 px-4 py-2 text-center text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <main class="flex-1 p-6 sm:p-8">

            <!-- PESTAÑA 1: PEDIDOS DE ALUMNOS -->
            @if ($tabActiva === 'pedidos')
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-extrabold text-zinc-800">Pedidos Activos de Alumnos</h2>
                    <span class="text-xs text-zinc-500 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Actualizando en vivo
                    </span>
                </div>

                @if ($pedidos->isEmpty())
                    <div class="bg-white border-2 border-zinc-300 rounded-2xl p-12 text-center">
                        <p class="text-zinc-500 font-medium">No hay pedidos pendientes por el momento.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($pedidos as $ped)
                            <div class="p-5 bg-white border-2 {{ $ped->estatus === 'listo' ? 'border-emerald-500 bg-emerald-50/30' : 'border-zinc-400' }} rounded-2xl shadow-sm">
                                <div class="flex flex-col sm:flex-row justify-between gap-4">
                                    <!-- Datos del alumno y productos -->
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full {{ $ped->estatus === 'listo' ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-zinc-900' }}">
                                                {{ $ped->estatus === 'listo' ? '✓ LISTO · PUEDE PASAR A BUSCAR' : '⏳ EN PREPARACIÓN' }}
                                            </span>
                                            <span class="text-xs text-zinc-500">Pedido #{{ $ped->id }} · {{ $ped->created_at->diffForHumans() }}</span>
                                        </div>

                                        <h3 class="text-lg font-extrabold text-zinc-900">
                                            {{ $ped->nombre_alumno }}
                                            <span class="text-sm font-normal text-[#8B3A2B]">({{ $ped->carrera }} · {{ $ped->semestre }})</span>
                                        </h3>
                                        <p class="text-xs font-semibold text-zinc-600">Teléfono: {{ $ped->telefono }}</p>

                                        <!-- Lista de platillos -->
                                        <ul class="pt-2 border-t border-zinc-200 space-y-1 text-sm font-medium text-zinc-800">
                                            @foreach ($ped->detalles as $det)
                                                <li class="flex justify-between max-w-sm">
                                                    <span><strong>{{ $det->cantidad }}x</strong> {{ $det->producto->nombre }}</span>
                                                    <span class="text-zinc-500">${{ number_format($det->subtotal, 2) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Total y Botones de acción -->
                                    <div class="flex flex-col justify-between items-start sm:items-end border-t sm:border-t-0 pt-3 sm:pt-0 border-zinc-200 gap-3">
                                        <p class="text-xl font-extrabold text-emerald-600">
                                            Total: ${{ number_format($ped->total, 2) }} MXN
                                        </p>

                                        <div class="flex flex-col gap-2 w-full sm:w-auto">
                                            @if ($ped->estatus === 'pendiente')
                                                <button wire:click="marcarListo({{ $ped->id }})"
                                                        class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs rounded-full shadow transition cursor-pointer">
                                                    ✓ Pedido listo: puede pasar a buscar
                                                </button>
                                            @else
                                                @php
                                                    $telLimpio = preg_replace('/[^0-9]/', '', $ped->telefono);
                                                    $msgWa = urlencode("Hola {$ped->nombre_alumno}, tu pedido #{$ped->id} de COFFEELY ya está listo. ¡Puedes pasar a buscarlo a la cafetería!");
                                                @endphp
                                                <a href="https://wa.me/52{{ $telLimpio }}?text={{ $msgWa }}" target="_blank"
                                                   class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-full text-center shadow transition">
                                                    📲 Avisar por WhatsApp
                                                </a>

                                                <button wire:click="marcarEntregado({{ $ped->id }})"
                                                        class="px-4 py-2 bg-zinc-800 hover:bg-zinc-900 text-white font-bold text-xs rounded-full transition cursor-pointer">
                                                    Confirmar Entregado
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif

            <!-- PESTAÑA 2: EDITAR MENÚ Y PRECIOS -->
            @if ($tabActiva === 'productos')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Formulario nuevo producto -->
                    <div class="bg-white border-2 border-zinc-400 p-5 rounded-2xl h-fit">
                        <h3 class="text-lg font-extrabold text-[#8B4513] mb-4">Nuevo Producto</h3>
                        <form wire:submit="agregarProducto" class="space-y-3 text-sm">
                            <div>
                                <label class="block font-bold mb-1">Nombre:</label>
                                <input type="text" wire:model="nombre" class="w-full px-3 py-1.5 rounded-lg border border-zinc-400">
                                @error('nombre') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block font-bold mb-1">Descripción:</label>
                                <textarea wire:model="descripcion" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-zinc-400"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold mb-1">Precio:</label>
                                    <input type="number" step="0.50" wire:model="precio" class="w-full px-3 py-1.5 rounded-lg border border-zinc-400">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Categoría:</label>
                                    <select wire:model="categoria" class="w-full px-2 py-1.5 rounded-lg border border-zinc-400">
                                        <option value="desayunos">Desayunos</option>
                                        <option value="snacks">Sabritas</option>
                                        <option value="dulces">Dulces</option>
                                        <option value="bebidas">Refrescos</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold mb-1">Foto:</label>
                                <input type="file" wire:model="imagen" class="w-full text-xs">
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-amber-400 hover:bg-amber-500 font-extrabold rounded-full">
                                Guardar Producto
                            </button>
                        </form>
                    </div>

                    <!-- Lista editable de productos -->
                    <div class="md:col-span-2 bg-white border-2 border-zinc-400 p-5 rounded-2xl">
                        <h3 class="text-lg font-extrabold text-[#8B4513] mb-4">Precios y Disponibilidad</h3>
                        <div class="divide-y divide-zinc-200">
                            @foreach ($productos as $prod)
                                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-zinc-900">{{ $prod->nombre }}</p>
                                        <p class="text-xs text-[#8B3A2B] capitalize">{{ $prod->categoria }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center gap-1">
                                            <span class="text-sm font-bold text-emerald-700">$</span>
                                            <input type="number" step="0.50"
                                                   value="{{ $prod->precio }}"
                                                   wire:change="actualizarPrecio({{ $prod->id }}, $event.target.value)"
                                                   class="w-20 px-2 py-1 rounded border border-zinc-400 text-sm font-bold text-emerald-700">
                                        </div>
                                        <button wire:click="toggleDisponible({{ $prod->id }})"
                                                class="px-3 py-1 rounded-full text-xs font-extrabold {{ $prod->disponible ? 'bg-emerald-100 text-emerald-800 border border-emerald-400' : 'bg-red-100 text-red-800 border border-red-400' }}">
                                            {{ $prod->disponible ? 'Disponible' : 'Agotado' }}
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </main>
    </div>
</div>
