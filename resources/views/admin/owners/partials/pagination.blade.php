@if ($owners->hasPages())
<div class="px-6 py-4 border-t border-gray-200">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
            Menampilkan 
            <span class="font-medium">{{ $owners->firstItem() ?? 0 }}</span> 
            sampai 
            <span class="font-medium">{{ $owners->lastItem() ?? 0 }}</span> 
            dari 
            <span class="font-medium">{{ $owners->total() ?? 0 }}</span> 
            owner
        </div>
        <div class="flex items-center space-x-2">
            {{-- Previous Page Link --}}
            @if ($owners->onFirstPage())
                <span class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-400 cursor-not-allowed">
                    Previous
                </span>
            @else
                <a href="{{ $owners->previousPageUrl() }}" 
                   @click.prevent="loadPage('{{ $owners->previousPageUrl() }}')"
                   class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Previous
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($owners->getUrlRange(1, $owners->lastPage()) as $page => $url)
                @if ($page == $owners->currentPage())
                    <span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm font-medium">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" 
                       @click.prevent="loadPage('{{ $url }}')"
                       class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($owners->hasMorePages())
                <a href="{{ $owners->nextPageUrl() }}" 
                   @click.prevent="loadPage('{{ $owners->nextPageUrl() }}')"
                   class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Next
                </a>
            @else
                <span class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-400 cursor-not-allowed">
                    Next
                </span>
            @endif
        </div>
    </div>
</div>
@endif
