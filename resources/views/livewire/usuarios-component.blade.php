<div>
    <h1 class="text-2xl font-bold mb-4">Usuarios</h1>
    <p>Gestión de usuarios.</p>

     <form wire:submit.prevent="registrarUsuario" class="space-y-4">
        <input type="text" wire:model="name" placeholder="Nombre" class="w-full border px-4 py-2 rounded">
        <input type="email" wire:model="email" placeholder="Correo" class="w-full border px-4 py-2 rounded">
        <input type="password" wire:model="password" placeholder="Contraseña" class="w-full border px-4 py-2 rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Registrar</button>
    </form>

</div>
