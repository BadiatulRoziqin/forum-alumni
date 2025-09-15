@props(['id', 'title', 'action', 'method' => 'POST', 'size' => 'lg', 'show' => false])

<x-modal-layout :id="$id" :title="$title" :size="$size" :show="$show">
    <form action="{{ $action }}" method="POST" class="space-y-4 p-2">
        @csrf
        @if (in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
            @method($method)
        @endif

        {{ $slot }}

        <div class="flex justify-end space-x-2">
            <button type="button" onclick="closeModal('{{ $id }}')"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors duration-200">
                <i class="fa-solid fa-times mr-2"></i>
                Batal
            </button>
            <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition-colors duration-200"
                onclick="console.log('Submit button clicked'); this.disabled=true; this.innerHTML='<i class=\'fa-solid fa-spinner fa-spin mr-2\'></i>Menyimpan...'; this.form.submit();">
                <i class="fa-solid fa-save mr-2"></i>
                Simpan
            </button>
        </div>
    </form>
</x-modal-layout>
