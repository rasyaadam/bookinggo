<div class="flex flex-col items-center justify-center p-8 bg-white rounded-lg shadow-md border border-gray-200 text-center mx-auto max-w-lg my-10">
    @if(isset($icon))
        <div class="text-gray-400 mb-4">
            <i class="{{ $icon }} fa-5x"></i>
        </div>
    @endif
    <h3 class="text-xl font-semibold text-gray-700 mb-2">{{ $title }}</h3>
    @if(isset($description))
        <p class="text-gray-500 mb-4">{{ $description }}</p>
    @endif
    @if(isset($buttonText) && isset($buttonRoute))
        <a href="{{ route($buttonRoute) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
            {{ $buttonText }}
        </a>
    @endif
</div>
