<div>
   <div class="p-4 bg-white rounded shadow">
    @if (session()->has('message'))
        <div class="mb-4 text-green-600">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="registrarUsuario" class="space-y-4">
        <input type="text" wire:model="name" placeholder="Nombre" class="w-full border px-4 py-2 rounded">
        <input type="email" wire:model="email" placeholder="Correo" class="w-full border px-4 py-2 rounded">
        <input type="password" wire:model="password" placeholder="Contraseña" class="w-full border px-4 py-2 rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Registrar</button>
    </form>
</div>


</div>
