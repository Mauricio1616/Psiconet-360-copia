@props(['id' => '', 'rows' => 3])

<div wire:ignore x-data="{
        content: @entangle($attributes->wire('model')),
        init() {
            this.$refs.editor.innerHTML = this.content ? this.content : '';
            this.$watch('content', value => {
                if (document.activeElement !== this.$refs.editor) {
                    this.$refs.editor.innerHTML = value ? value : '';
                }
            });
        },
        update() {
            this.content = this.$refs.editor.innerHTML;
        },
        format(command) {
            document.execCommand(command, false, null);
            this.$refs.editor.focus();
            this.update();
        }
    }"
    class="border border-gray-300 rounded-md shadow-sm overflow-hidden focus-within:ring-1 focus-within:ring-c-pri focus-within:border-c-pri">

    {{-- Toolbar --}}
    <div class="bg-gray-50 border-b border-gray-200 p-2 flex gap-1">
        <button type="button" @click="format('bold')" title="Negrita"
            class="p-1.5 rounded text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition-colors">
            <i class="fa-solid fa-bold text-sm"></i>
        </button>
        <button type="button" @click="format('italic')" title="Cursiva"
            class="p-1.5 rounded text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition-colors">
            <i class="fa-solid fa-italic text-sm"></i>
        </button>
        <button type="button" @click="format('insertUnorderedList')" title="Lista"
            class="p-1.5 rounded text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition-colors">
            <i class="fa-solid fa-list-ul text-sm"></i>
        </button>
    </div>

    {{-- Editor Area --}}
    <div x-ref="editor" @input="update()" @blur="update()" contenteditable="true"
        class="p-3 w-full bg-white focus:outline-none min-h-[{{ $rows * 1.5 }}rem] max-h-60 overflow-y-auto text-sm text-gray-700">
    </div>

    {{-- Hidden Input for Livewire --}}
    <input type="hidden" {{ $attributes->except('class') }}>
</div>