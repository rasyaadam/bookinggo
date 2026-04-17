<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifikasi Anda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">Semua Notifikasi</h3>
                        @if ($notifications->count() > 0)
                            <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors text-sm">
                                    Tandai Semua Sudah Dibaca
                                </button>
                            </form>
                        @endif
                    </div>

                    @forelse ($notifications as $notification)
                        <div class="p-4 border-b border-gray-100 last:border-b-0 {{ $notification->read_at ? 'bg-gray-50 text-gray-600' : 'bg-indigo-50 font-semibold text-indigo-800' }}">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mr-3 mt-1">
                                    @if (!$notification->read_at)
                                        <i class="fas fa-bell text-indigo-500"></i>
                                    @else
                                        <i class="far fa-bell text-gray-400"></i>
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <p class="text-sm">
                                        @if (isset($notification->data['url']))
                                            <a href="{{ $notification->data['url'] }}" class="hover:underline">
                                                {{ $notification->data['message'] ?? 'Pemberitahuan baru' }}
                                            </a>
                                        @else
                                            {{ $notification->data['message'] ?? 'Pemberitahuan baru' }}
                                        @endif
                                    </p>
                                    <p class="text-xs {{ $notification->read_at ? 'text-gray-500' : 'text-indigo-600' }} mt-1">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0 ml-3">
                                    @if (!$notification->read_at)
                                        <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors focus:outline-none">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-gray-500">
                            Tidak ada notifikasi untuk ditampilkan.
                        </div>
                    @endforelse

                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
