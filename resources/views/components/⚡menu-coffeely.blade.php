<?php

use Livewire\Component;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\DetallePedido;

new class extends Component
{
    public $vistaActual = 'inicio'; // 'inicio', 'menu', 'carrito', 'confirmacion'
    public $categoriaSeleccionada = 'desayunos';
    public $carrito = [];
    public $mostrarTerminos = false;

    public $nombre_alumno = '';
    public $correo_alumno = '';
    public $carrera = 'Ing. Sistemas';
    public $semestre = '5° Semestre';
    public $telefono = '';

    public $ultimoPedido = null;

    public function cambiarVista($vista, $categoria = null)
    {
        $this->vistaActual = $vista;
        if ($categoria) {
            $this->categoriaSeleccionada = $categoria;
        }
    }

    public function agregarAlPedido($productoId)
    {
        $producto = Producto::findOrFail($productoId);

        if (isset($this->carrito[$productoId])) {
            $this->carrito[$productoId]['cantidad']++;
        } else {
            $this->carrito[$productoId] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'imagen' => $producto->imagen,
            ];
        }
        session()->flash('mensaje', "¡{$producto->nombre} agregado al pedido!");
    }

    public function cambiarCantidad($productoId, $delta)
    {
        if (!isset($this->carrito[$productoId])) return;

        $this->carrito[$productoId]['cantidad'] += $delta;

        if ($this->carrito[$productoId]['cantidad'] <= 0) {
            unset($this->carrito[$productoId]);
        }
    }

    public function getTotalProperty()
    {
        return collect($this->carrito)->sum(fn($item) => $item['precio'] * $item['cantidad']);
    }

    public function realizarPedido()
    {
        $this->validate([
            'nombre_alumno' => 'required|min:3',
            'correo_alumno' => ['required', 'email', 'regex:/^.+@.+\.edu\.mx$/i'],
            'carrera' => 'required',
            'semestre' => 'required',
            'telefono' => 'required|min:10',
        ], [
            'correo_alumno.regex' => 'Debes ingresar tu correo institucional terminado en .edu.mx (ej. alumno@itsmotul.edu.mx).',
        ]);

        if (empty($this->carrito)) return;

        $pedido = Pedido::create([
            'nombre_alumno' => $this->nombre_alumno,
            'correo_alumno' => $this->correo_alumno,
            'carrera' => $this->carrera,
            'semestre' => $this->semestre,
            'telefono' => $this->telefono,
            'total' => $this->total,
        ]);

        foreach ($this->carrito as $id => $item) {
            DetallePedido::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $id,
                'cantidad' => $item['cantidad'],
                'subtotal' => $item['precio'] * $item['cantidad'],
            ]);
        }

        $this->ultimoPedido = Pedido::with('detalles.producto')->find($pedido->id);
        $this->carrito = [];
        $this->vistaActual = 'confirmacion';
    }

    public function with(): array
    {
        return [
            'productos' => Producto::where('categoria', $this->categoriaSeleccionada)
                                   ->where('disponible', true)
                                   ->get(),
        ];
    }
};
?>

<!-- Contenedor principal tipo carpeta/menú con bordes café madera -->
<div class="min-h-screen bg-stone-200 flex justify-center">
    <div class="w-full max-w-4xl bg-[#FAF8F5] border-x-[14px] border-[#8B4513] shadow-2xl flex flex-col min-h-screen relative overflow-hidden">

        <!-- BARRA SUPERIOR DE NAVEGACIÓN -->
        <nav class="relative z-10 flex items-center justify-between px-6 py-3 border-b-2 border-zinc-300 bg-white">
            <div class="flex flex-wrap items-center gap-2 sm:gap-5 text-sm sm:text-base font-semibold">
                <button wire:click="cambiarVista('inicio')"
                        class="px-3 py-1 rounded-md transition {{ $vistaActual === 'inicio' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Inicio
                </button>
                <button wire:click="cambiarVista('menu', 'desayunos')"
                        class="px-3 py-1 rounded-md transition {{ $vistaActual === 'menu' && $categoriaSeleccionada === 'desayunos' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Desayunos
                </button>
                <button wire:click="cambiarVista('menu', 'snacks')"
                        class="px-3 py-1 rounded-md transition {{ $vistaActual === 'menu' && $categoriaSeleccionada === 'snacks' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Sabritas
                </button>
                <button wire:click="cambiarVista('menu', 'dulces')"
                        class="px-3 py-1 rounded-md transition {{ $vistaActual === 'menu' && $categoriaSeleccionada === 'dulces' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Dulces
                </button>
                <button wire:click="cambiarVista('menu', 'bebidas')"
                        class="px-3 py-1 rounded-md transition {{ $vistaActual === 'menu' && $categoriaSeleccionada === 'bebidas' ? 'bg-amber-400 text-zinc-900 border border-zinc-800' : 'text-zinc-700 hover:text-amber-600' }}">
                    Refrescos
                </button>
            </div>

            <!-- Icono Carrito a la derecha -->
            <button wire:click="cambiarVista('carrito')"
                    class="relative flex items-center gap-1.5 px-3 py-1.5 rounded-lg border-2 {{ $vistaActual === 'carrito' ? 'border-amber-500 bg-amber-100' : 'border-zinc-400 hover:border-amber-500' }} transition">
                <span class="text-xl">🛒</span>
                @if(count($carrito) > 0)
                    <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ array_sum(array_column($carrito, 'cantidad')) }}
                    </span>
                @endif
            </button>
        </nav>

        <!-- Mensaje flash discreto al agregar producto -->
        @if (session()->has('mensaje'))
            <div class="relative z-10 bg-emerald-100 border-b border-emerald-400 text-emerald-800 px-4 py-2 text-center text-sm font-medium">
                {{ session('mensaje') }}
            </div>
        @endif

        <!-- CONTENIDO DINÁMICO -->
        <main class="flex-1 flex flex-col relative">

            <!-- VENTANA 1: PORTADA COFFEELY CON FONDO DECORATIVO Y ACCESO DUAL -->
            @if ($vistaActual === 'inicio')
                <div class="relative flex-1 flex flex-col items-center justify-between text-center px-6 py-12 overflow-hidden">

                    <!-- Decoración de fondo suave temática de cafetería -->
                    <div class="pointer-events-none absolute inset-0 overflow-hidden">
                        <div class="absolute -top-24 -left-24 w-80 h-80 bg-amber-300/25 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-orange-300/25 rounded-full blur-3xl"></div>
                        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(#d97706 1px, transparent 1px); background-size: 26px 26px;"></div>
                        <span class="absolute top-10 left-10 text-6xl opacity-15 -rotate-12 select-none">☕</span>
                        <span class="absolute top-16 right-12 text-5xl opacity-15 rotate-12 select-none">🥐</span>
                        <span class="absolute bottom-20 left-14 text-5xl opacity-15 rotate-12 select-none">🥪</span>
                        <span class="absolute bottom-16 right-12 text-6xl opacity-15 -rotate-12 select-none">🍩</span>
                    </div>

                    <div></div>

                    <!-- Bloque central: Logo + Bienvenida + Dos botones de acceso -->
                    <div class="relative z-10 flex flex-col items-center max-w-lg">
                        <span class="px-3 py-1 mb-3 text-xs font-bold uppercase tracking-widest text-amber-800 bg-amber-200/70 rounded-full border border-amber-300">
                            Cafetería Universitaria · ITS Motul
                        </span>

                        <h1 class="text-7xl sm:text-8xl font-black text-amber-500 tracking-tight mb-4 lowercase drop-shadow-sm">
                            coffeely
                        </h1>

                        <p class="text-zinc-700 text-base sm:text-lg max-w-md mb-8 leading-relaxed">
                            Bienvenido. Elige tu desayuno favorito y comienza el día con el mejor sabor.
                        </p>

                        <!-- Botones de rol: Alumno vs Cafetería -->
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full">
                            <!-- Acceso Alumno -> Menú -->
                            <button wire:click="cambiarVista('menu', 'desayunos')"
                                    class="w-64 py-3.5 px-6 bg-amber-400 hover:bg-amber-500 text-zinc-900 font-extrabold rounded-full text-base shadow-md hover:shadow-lg transition cursor-pointer flex items-center justify-center gap-2">
                                <span>🎓</span>
                                <span>Soy Alumno · Ver Menú</span>
                            </button>

                            <!-- Acceso Cafetería (Cliente) -> Ver Pedidos de Alumnos -->
                            <a href="{{ route('cafeteria.admin') }}"
                               class="w-64 py-3.5 px-6 bg-white/90 hover:bg-[#8B4513] text-[#8B4513] hover:text-white border-2 border-[#8B4513] font-bold rounded-full text-base shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                                <span>☕</span>
                                <span>Soy Cafetería · Pedidos</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pie de portada con Aviso de Términos y Condiciones -->
                    <div class="relative z-10 mt-12 pt-4 border-t border-amber-900/10 w-full max-w-md text-xs text-zinc-500 space-y-1">
                        <p>
                            Al realizar un pedido aceptas nuestros
                            <button type="button" wire:click="$set('mostrarTerminos', true)"
                                    class="underline font-semibold text-[#8B4513] hover:text-amber-600 cursor-pointer">
                                Términos y Condiciones de Servicio
                            </button>.
                        </p>
                        <p class="text-[11px] text-zinc-400">COFFEELY · Instituto Tecnológico Superior de Motul</p>
                    </div>

                    <!-- Modal de Términos y Condiciones -->
                    @if ($mostrarTerminos)
                        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
                            <div class="bg-[#FAF8F5] border-4 border-[#8B4513] rounded-2xl max-w-md w-full p-6 text-left shadow-2xl">
                                <div class="flex justify-between items-center border-b border-zinc-300 pb-3 mb-4">
                                    <h3 class="text-lg font-extrabold text-[#8B4513]">Términos y Condiciones</h3>
                                    <button wire:click="$set('mostrarTerminos', false)" class="text-zinc-500 hover:text-zinc-900 font-bold text-xl">✕</button>
                                </div>
                                <div class="space-y-2.5 text-sm text-zinc-700 leading-relaxed max-h-64 overflow-y-auto pr-1">
                                    <p><strong>1. Uso exclusivo escolar:</strong> Plataforma destinada a estudiantes y personal del ITS Motul para agilizar pedidos en cafetería.</p>
                                    <p><strong>2. Veracidad de datos:</strong> El alumno debe ingresar su nombre, correo institucional (.edu.mx), carrera, semestre y teléfono reales para identificar su orden al entregar.</p>
                                    <p><strong>3. Pago y recolección:</strong> Los pedidos se preparan al momento y se liquidan directamente en barra al recogerlos.</p>
                                    <p><strong>4. Disponibilidad:</strong> Los precios y existencias están sujetos a actualización en tiempo real por el personal de la cafetería.</p>
                                </div>
                                <div class="mt-6 text-right">
                                    <button wire:click="$set('mostrarTerminos', false)"
                                            class="px-6 py-2 bg-amber-400 hover:bg-amber-500 text-zinc-900 font-bold rounded-full text-sm">
                                        Entendido
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- VENTANA 2: MENÚ POR CATEGORÍA -->
            @if ($vistaActual === 'menu')
                <div class="p-6 sm:p-10">
                    @php
                        $titulos = [
                            'desayunos' => 'Menú de desayunos',
                            'snacks' => 'Menú de sabritas',
                            'dulces' => 'Menú de dulces',
                            'bebidas' => 'Menú de refrescos',
                        ];
                    @endphp

                    <h2 class="text-3xl font-bold text-center text-zinc-800 mb-8">
                        {{ $titulos[$categoriaSeleccionada] ?? 'Menú' }}
                    </h2>

                    <div class="space-y-5">
                        @foreach ($productos as $prod)
                            <div class="flex items-center justify-between p-4 bg-white border-2 border-zinc-400 rounded-2xl shadow-sm gap-4">
                                <div class="space-y-1.5 flex-1">
                                    <h3 class="text-xl font-bold text-zinc-900">{{ $prod->nombre }}</h3>
                                    <p class="text-sm text-[#8B3A2B] leading-snug">{{ $prod->descripcion }}</p>
                                    <p class="text-emerald-600 font-extrabold text-base pt-1">
                                        ${{ number_format($prod->precio, 2) }} MXN
                                    </p>
                                    <div class="pt-1">
                                        <button wire:click="agregarAlPedido({{ $prod->id }})"
                                                class="px-5 py-1.5 bg-white border-[3px] border-orange-500 text-zinc-900 font-bold text-sm rounded-full hover:bg-orange-500 hover:text-white transition cursor-pointer">
                                            Agregar al pedido
                                        </button>
                                    </div>
                                </div>

                                <div class="w-32 h-28 sm:w-40 sm:h-32 border-2 border-zinc-500 bg-zinc-100 flex items-center justify-center text-zinc-600 font-semibold text-sm shrink-0 overflow-hidden">
                                    @if($prod->imagen)
                                        <img src="{{ $prod->imagen }}" alt="{{ $prod->nombre }}" class="w-full h-full object-cover">
                                    @else
                                        Foto
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- VENTANA 3: CARRITO DE COMPRAS -->
            @if ($vistaActual === 'carrito')
                <div class="p-6 sm:p-10">
                    <h2 class="text-3xl font-bold text-center text-zinc-800 mb-6">Carrito de compras</h2>

                    @if (empty($carrito))
                        <div class="text-center py-16 space-y-4">
                            <p class="text-zinc-500 text-lg">Aún no has agregado productos a tu pedido.</p>
                            <button wire:click="cambiarVista('menu', 'desayunos')"
                                    class="px-6 py-2 bg-amber-400 text-zinc-900 font-bold rounded-full hover:bg-amber-500">
                                Ir al menú
                            </button>
                        </div>
                    @else
                        <div class="divide-y-2 divide-zinc-300 border-y-2 border-zinc-400 bg-white mb-6">
                            @foreach ($carrito as $id => $item)
                                <div class="flex items-center justify-between p-4 gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-14 border border-zinc-400 bg-zinc-100 flex items-center justify-center text-xs text-zinc-500 shrink-0">
                                            @if($item['imagen'])
                                                <img src="{{ $item['imagen'] }}" class="w-full h-full object-cover">
                                            @else
                                                Foto
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-zinc-900">{{ $item['nombre'] }}</h4>
                                            <p class="text-emerald-600 font-bold text-sm">${{ number_format($item['precio'], 2) }} MXN</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button wire:click="cambiarCantidad({{ $id }}, -1)"
                                                class="w-7 h-7 rounded-full border-2 border-zinc-600 flex items-center justify-center font-bold text-zinc-700 hover:bg-zinc-200">
                                            -
                                        </button>
                                        <span class="font-bold text-base w-4 text-center">{{ $item['cantidad'] }}</span>
                                        <button wire:click="cambiarCantidad({{ $id }}, 1)"
                                                class="w-7 h-7 rounded-full border-2 border-zinc-600 flex items-center justify-center font-bold text-zinc-700 hover:bg-zinc-200">
                                            +
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <form wire:submit="realizarPedido" class="border-t-4 border-orange-500 pt-5 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <label class="w-32 font-semibold text-zinc-800">Nombre:</label>
                                <input type="text" wire:model="nombre_alumno" placeholder="Tu nombre completo"
                                       class="flex-1 px-4 py-1.5 rounded-full border-2 border-zinc-500 bg-white focus:border-orange-500 focus:outline-none">
                            </div>
                            @error('nombre_alumno') <p class="text-red-600 text-xs sm:ml-32 font-semibold">{{ $message }}</p> @enderror

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <label class="w-32 font-semibold text-zinc-800">Correo (.edu.mx):</label>
                                <input type="email" wire:model="correo_alumno" placeholder="matricula@itsmotul.edu.mx"
                                       class="flex-1 px-4 py-1.5 rounded-full border-2 border-zinc-500 bg-white focus:border-orange-500 focus:outline-none">
                            </div>
                            @error('correo_alumno') <p class="text-red-600 text-xs sm:ml-32 font-semibold">{{ $message }}</p> @enderror

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <label class="w-32 font-semibold text-zinc-800">Carrera:</label>
                                <select wire:model="carrera"
                                        class="flex-1 px-4 py-1.5 rounded-full border-2 border-zinc-500 bg-white focus:border-orange-500 focus:outline-none">
                                    <option>Ing. Sistemas</option>
                                    <option>Ing. Industrial</option>
                                    <option>Ing. Electromecánica</option>
                                    <option>Ing. Renovables</option>
                                    <option>Ing. Electrónica</option>
                                </select>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <label class="w-32 font-semibold text-zinc-800">Semestre:</label>
                                <select wire:model="semestre"
                                        class="flex-1 px-4 py-1.5 rounded-full border-2 border-zinc-500 bg-white focus:border-orange-500 focus:outline-none">
                                    @for ($i = 1; $i <= 9; $i++)
                                        <option>{{ $i }}° Semestre</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <label class="w-32 font-semibold text-zinc-800">Teléfono:</label>
                                <input type="text" wire:model="telefono" placeholder="99-99-99-99-99"
                                       class="flex-1 px-4 py-1.5 rounded-full border-2 border-zinc-500 bg-white focus:border-orange-500 focus:outline-none">
                            </div>
                            @error('telefono') <p class="text-red-600 text-xs sm:ml-32 font-semibold">{{ $message }}</p> @enderror

                            <div class="border-t-4 border-orange-500 pt-4 mt-4">
                                <div class="flex justify-between items-center text-xl font-bold mb-5 px-2">
                                    <span class="text-zinc-700">Total</span>
                                    <span class="text-[#8B3A2B]">$ {{ number_format($this->total, 2) }} MXN</span>
                                </div>

                                <button type="submit"
                                        class="w-full py-3.5 bg-amber-400 hover:bg-amber-500 text-zinc-900 font-extrabold rounded-full text-lg shadow-md transition cursor-pointer">
                                    Realizar pedido
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @endif

            <!-- VENTANA 4: PEDIDO REALIZADO (TICKET) -->
            <!-- VENTANA 4: PEDIDO REALIZADO (TICKET) -->
                        @if ($vistaActual === 'confirmacion' && $ultimoPedido)
                            <div class="max-w-lg mx-auto p-6 sm:py-12 w-full">
                                <div class="flex flex-col items-center text-center mb-6">
                                    <div class="w-16 h-16 bg-emerald-500 text-white rounded-full flex items-center justify-center text-4xl font-bold shadow mb-3">
                                        ✓
                                    </div>
                                    <h2 class="text-2xl font-bold text-zinc-800">Pedido realizado</h2>
                                </div>

                                <div class="space-y-3 text-lg font-medium text-zinc-800 mb-4">
                                    @foreach ($ultimoPedido->detalles as $det)
                                        <div class="flex justify-between">
                                            <span>{{ $det->cantidad }} &nbsp; {{ $det->producto->nombre }}</span>
                                            <span class="font-bold">$ {{ number_format($det->subtotal, 2) }} MXN</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="border-t-2 border-zinc-800 pt-3 flex justify-between text-xl font-extrabold text-zinc-900 mb-6">
                                    <span>Total</span>
                                    <span>$ {{ number_format($ultimoPedido->total, 2) }} MXN</span>
                                </div>

                                <div class="text-base text-zinc-700 space-y-1 font-medium mb-8">
                                    <p>{{ $ultimoPedido->nombre_alumno }}</p>
                                    <p class="text-sm text-[#8B3A2B]">{{ $ultimoPedido->correo_alumno }}</p>
                                    <p>{{ $ultimoPedido->carrera }}</p>
                                    <p>{{ $ultimoPedido->semestre }}</p>
                                    <p>{{ $ultimoPedido->telefono }}</p>
                                </div>

                                <!-- Botón para regresar al menú sin salir de la página -->
                                <div class="text-center">
                                    <button wire:click="cambiarVista('menu', 'desayunos')"
                                            class="w-full py-3.5 bg-amber-400 hover:bg-amber-500 text-zinc-900 font-extrabold rounded-full text-lg shadow-md transition cursor-pointer">
                                        ← Regresar al Menú / Hacer otro pedido
                                    </button>
                                </div>
                            </div>
                        @endif
        </main>
    </div>
</div>
