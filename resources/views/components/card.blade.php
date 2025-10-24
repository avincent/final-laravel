<article class="max-w-sm bg-white rounded-2xl shadow-md overflow-hidden flex flex-col sm:flex-row gap-4 p-4 items-center">
    {{-- Image --}}
    <div class="flex-shrink-0 w-28 h-28 sm:w-24 sm:h-24 rounded-lg overflow-hidden bg-gray-100 grid place-items-center">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }} photo" class="object-cover w-full h-full">
        @else
            <span class="text-sm text-gray-500">No image</span>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex-1 w-full">
        <header class="flex items-start justify-between gap-2">
            <div>
                <h3 class="text-lg font-semibold leading-tight truncate">{{ $title }}</h3>
                <p class="text-sm text-gray-600 truncate">{{ $name }}</p>
            </div>
        </header>

        <dl class="mt-3 text-sm text-gray-700 space-y-1">
            <div class="flex items-center gap-2">
                <dt class="w-20 text-gray-500">Phone</dt>
                <dd class="truncate">{{ $phone }}</dd>
            </div>
            <div class="flex items-center gap-2">
                <dt class="w-20 text-gray-500">Email</dt>
                <dd class="truncate">{{ $email }}</dd>
            </div>
        </dl>

        {{-- Buttons --}}
        <div class="mt-4 flex gap-2">
            <a href="#"
               class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-transparent text-sm font-medium shadow-sm transition-transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-400">
               ✏️ Edit
            </a>

            <form action="#" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-transparent text-sm font-medium shadow-sm bg-red-50 hover:bg-red-100 active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-300">
                        🗑️ Delete
                </button>
            </form>
        </div>
    </div>
</article>
