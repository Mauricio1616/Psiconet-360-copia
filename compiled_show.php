<div>
    <?php echo $__env->make('components.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="max-w-7xl mx-auto pb-10 sm:px-6 lg:px-8">
    <!-- Portada y Perfil -->
    <div class="bg-white rounded-b-2xl shadow-xl overflow-hidden mb-6">
        <div class="h-64 sm:h-80 bg-gray-200 relative">
            <?php if($institucion->portada_photo_path): ?>
                <img src="<?php echo e(asset('storage/' . $institucion->portada_photo_path)); ?>" class="w-full h-full object-cover" alt="Portada">
            <?php else: ?>
                <div class="w-full h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
            <?php endif; ?>
        </div>
        
        <div class="px-6 sm:px-10 pb-6 relative">
            <div class="flex flex-col sm:flex-row sm:items-end -mt-16 sm:-mt-24 mb-4 gap-6">
                <!-- Foto de Perfil -->
                <div class="relative inline-block">
                    <?php if($institucion->profile_photo_path): ?>
                        <img src="<?php echo e(asset('storage/' . $institucion->profile_photo_path)); ?>" class="w-32 h-32 sm:w-40 sm:h-40 rounded-full border-4 border-white shadow-xl object-cover bg-white">
                    <?php else: ?>
                        <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-full border-4 border-white shadow-xl bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-5xl">
                            <?php echo e(substr($institucion->nombre, 0, 1)); ?>

                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Info principal y Botones -->
                <div class="flex-1 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 pb-2">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900"><?php echo e($institucion->nombre); ?></h1>
                        <p class="text-sm font-medium text-gray-500 mt-1">
                            <?php echo e($institucion->seguidores()->count()); ?> seguidores
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->id !== $institucion->user_id): ?>
                                <button wire:click="toggleFollow" class="flex-1 sm:flex-none inline-flex justify-center items-center px-4 py-2 border rounded-lg font-semibold text-sm transition shadow-sm <?php echo e($institucion->seguidores()->where('user_id', auth()->id())->exists() ? 'bg-gray-200 text-gray-800 border-transparent hover:bg-gray-300' : 'bg-indigo-600 border-transparent text-white hover:bg-indigo-700'); ?>">
                                    <?php if($institucion->seguidores()->where('user_id', auth()->id())->exists()): ?>
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Siguiendo
                                    <?php else: ?>
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        Seguir
                                    <?php endif; ?>
                                </button>
                            <?php else: ?>
                                <a href="<?php echo e(route('estudiante.instituciones.edit', $institucion->slug)); ?>" class="flex-1 sm:flex-none inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Editar Perfil
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php if($institucion->descripcion): ?>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-gray-700"><?php echo e($institucion->descripcion); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Feed de la Institución -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Columna Izquierda: Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Información</h3>
                <div class="space-y-4">
                    <?php if($institucion->email): ?>
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <?php echo e($institucion->email); ?>

                    </div>
                    <?php endif; ?>
                    <?php if($institucion->telefono): ?>
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <?php echo e($institucion->telefono); ?>

                    </div>
                    <?php endif; ?>
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Creado el <?php echo e($institucion->created_at->format('d M, Y')); ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Publicaciones -->
        <div class="lg:col-span-2 space-y-6">
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->id === $institucion->user_id): ?>
                    <!-- Componente para crear publicación, pasando el institucion_id -->
                    <div class="bg-white rounded-2xl shadow p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Crear Publicación</h3>
                        <p class="text-sm text-gray-500 mb-4">Publica en nombre de <?php echo e($institucion->nombre); ?>.</p>
                        <!-- Botón para abrir modal de publicación -->
                        <button wire:click="abrirModal"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 flex items-center space-x-3 hover:bg-gray-100 transition">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold">
                                <?php echo e(substr($institucion->nombre, 0, 1)); ?>

                            </div>
                            <span class="text-gray-500">Escribe algo como <?php echo e($institucion->nombre); ?>...</span>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Lista de Publicaciones -->
            <?php $__empty_1 = true; $__currentLoopData = $publicaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <!-- Aquí se reutiliza la vista de un post del feed, por ahora mockeamos -->
                <div class="bg-white rounded-2xl shadow p-6 relative">
                    
                    <?php if(auth()->guard()->check()): ?>
                        <?php if($post->user_id === auth()->id()): ?>
                            <div x-data="{ open: false }" @click.outside="open = false" class="absolute top-4 right-4 z-10">
                                <button @click="open = !open" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 transition">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg">
                                    <button wire:click="togglePin(<?php echo e($post->id); ?>)" class="block w-full text-left text-sm text-gray-700 px-4 py-2 hover:bg-gray-50 rounded-t-lg font-medium">
                                        <i class="fa-solid fa-thumbtack mr-2"></i> 
                                        <?php echo e($post->is_pinned ? 'Desanclar' : 'Anclar publicación'); ?>

                                    </button>
                                    <button @click="$dispatch('confirm-delete', { id: <?php echo e($post->id); ?> })" class="block w-full text-left text-sm text-red-600 px-4 py-2 hover:bg-red-50 rounded-b-lg font-medium border-t border-gray-100">
                                        <i class="fa-solid fa-trash mr-2"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <div class="flex items-center space-x-3 mb-4">
                        <?php if($institucion->profile_photo_path): ?>
                            <img src="<?php echo e(asset('storage/' . $institucion->profile_photo_path)); ?>" class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold">
                                <?php echo e(substr($institucion->nombre, 0, 1)); ?>

                            </div>
                        <?php endif; ?>
                        <div>
                            <h4 class="font-bold text-gray-900"><?php echo e($institucion->nombre); ?></h4>
                            <div class="flex items-center text-xs text-gray-500">
                                <span><?php echo e($post->created_at->diffForHumans()); ?></span>
                                <?php if($post->is_pinned): ?>
                                    <span class="mx-1">&middot;</span>
                                    <i class="fa-solid fa-thumbtack text-[10px]" title="Publicación anclada"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="text-gray-800 mb-4 px-4" x-data="{ expanded: false }">
                        <?php if(mb_strlen($post->contenidoPost) > 300): ?>
                            <span x-show="!expanded">
                                <?php echo \App\Helpers\HashtagHelper::render(Str::limit($post->contenidoPost, 300, '...')); ?>

                                <button @click="expanded = true" class="text-blue-600 font-semibold hover:underline">Ver más</button>
                            </span>
                            <span x-show="expanded" style="display: none;">
                                <?php echo \App\Helpers\HashtagHelper::render($post->contenidoPost); ?>

                                <button @click="expanded = false" class="text-blue-600 font-semibold hover:underline">Ver menos</button>
                            </span>
                        <?php else: ?>
                            <?php echo \App\Helpers\HashtagHelper::render($post->contenidoPost); ?>

                        <?php endif; ?>
                    </div>

                    
                    <div wire:click="abrirModalComentario(<?php echo e($post->id); ?>)" class="cursor-pointer">
                        <?php if (isset($component)) { $__componentOriginal9276e5c963cc268b2546cbc4863d20f9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9276e5c963cc268b2546cbc4863d20f9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.post-images','data' => ['imagenes' => $post->imagenes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('post-images'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['imagenes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->imagenes)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9276e5c963cc268b2546cbc4863d20f9)): ?>
<?php $attributes = $__attributesOriginal9276e5c963cc268b2546cbc4863d20f9; ?>
<?php unset($__attributesOriginal9276e5c963cc268b2546cbc4863d20f9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9276e5c963cc268b2546cbc4863d20f9)): ?>
<?php $component = $__componentOriginal9276e5c963cc268b2546cbc4863d20f9; ?>
<?php unset($__componentOriginal9276e5c963cc268b2546cbc4863d20f9); ?>
<?php endif; ?>
                    </div>

                    
                    <div class="px-4 py-2.5 mx-4 flex items-center justify-between text-gray-500 text-[14px] border-b border-gray-200">
                        <div class="flex items-center space-x-1.5 cursor-pointer hover:underline">
                            <div class="bg-red-500 rounded-full flex items-center justify-center w-5 h-5">
                                <i class="fa-solid fa-heart text-white text-[10px]"></i>
                            </div>
                            <span><?php echo e($post->reacciones->where('tipo', 'like')->count()); ?></span>
                        </div>
                        <div class="flex space-x-3">
                            <span class="hover:underline cursor-pointer" wire:click="abrirModalComentario(<?php echo e($post->id); ?>)">
                                <?php echo e($post->comentarios->where('contenido', '!=', null)->count()); ?> comentarios
                            </span>
                        </div>
                    </div>

                    
                    <div class="px-4 py-1 flex items-center justify-between">
                        <button wire:click="reaccionar(<?php echo e($post->id); ?>, 'like')"
                            class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-100 transition <?php echo e($post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count() ? 'text-red-500 font-bold' : 'text-gray-600'); ?>">
                            <i class="fa-<?php echo e($post->reacciones->where('tipo', 'like')->where('user_id', auth()->id())->count() ? 'solid' : 'regular'); ?> fa-heart text-xl"></i>
                            <span class="text-[14px]">Me gusta</span>
                        </button>

                        <button wire:click="abrirModalComentario(<?php echo e($post->id); ?>)"
                            class="flex-1 flex items-center justify-center space-x-2 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600">
                            <i class="fa-regular fa-comment text-xl"></i>
                            <span class="text-[14px]">Comentar</span>
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="bg-white rounded-2xl shadow p-12 text-center">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Sin publicaciones</h3>
                    <p class="text-gray-500 text-sm">Esta institución aún no ha publicado nada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <?php echo $__env->make('livewire.institucion.comentar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if($openModal): ?>
        <?php echo $__env->make('livewire.institucion.modal-create-post', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
</div>
