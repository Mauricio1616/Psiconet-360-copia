{{-- ALERTA ÉXITO --}}
@if(session()->has('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-5 py-3 rounded-lg shadow-lg z-50"
    >
        {{ session('success') }}
    </div>
@endif

{{-- ALERTA ERROR --}}
@if(session()->has('error'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-red-500 text-white px-5 py-3 rounded-lg shadow-lg z-50"
    >
        {{ session('error') }}
    </div>
@endif

{{-- ALERTA DANGER / ADVERTENCIA --}}
@if(session()->has('danger'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-yellow-500 text-white px-5 py-3 rounded-lg shadow-lg z-50"
    >
        {{ session('danger') }}
    </div>
@endif



