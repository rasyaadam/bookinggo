{{--
    ================================================================================================
    |   Review Section Partial                                                                     |
    |   - Displays list of reviews with pagination                                                 |
    |   - Provides form for users to submit new reviews                                            |
    |   - Handles replies to reviews                                                               |
    ================================================================================================
--}}

<div class="space-y-8">
    {{-- Form to Add a Review --}}
    <div class="p-6 border rounded-lg bg-gray-50">
        @auth
            @if ($userHasBookedAndNotReviewed)
                <h4 class="font-semibold text-lg mb-4">Bagaimana pengalaman Anda? Tulis ulasan</h4>
                <form action="{{ route('reviews.store', $lapangan->id) }}" method="POST">
                    @csrf
                    <div class="mb-4" x-data="{ rating: 0, hoverRating: 0 }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating Anda</label>
                        <div class="flex items-center space-x-1">
                            <template x-for="star in [1, 2, 3, 4, 5]">
                                <button type="button" @click="rating = star" @mouseover="hoverRating = star" @mouseleave="hoverRating = 0"
                                    class="text-gray-300 focus:outline-none transition-colors duration-150">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20" :class="{ 'text-yellow-400': hoverRating >= star || rating >= star }">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" name="rating" x-model="rating" required>
                        @error('rating') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="comment" class="sr-only">Komentar</label>
                        <textarea id="comment" name="comment" rows="3" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            placeholder="Bagikan detail pengalaman Anda di lapangan ini..."></textarea>
                        @error('comment') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="text-right">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            @elseif (!$hasCompletedBooking)
                <p class="text-center text-gray-600">Anda belum pernah melakukan booking lapangan ini. Silakan booking terlebih dahulu untuk bisa memberikan ulasan.</p>
            @elseif ($hasAlreadyReviewed)
                <p class="text-center text-gray-600">Anda sudah memberikan ulasan untuk lapangan ini. Terima kasih!</p>
            @else
                {{-- Fallback: This case should ideally not be hit if logic is fully covered --}}
                <p class="text-center text-gray-600">Maaf, Anda tidak dapat memberikan ulasan saat ini.</p>
            @endif
        @else
            <div class="text-center">
                <p class="text-gray-700 mb-3">Ingin menulis ulasan?</p>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Login untuk Menulis Ulasan
                </a>
            </div>
        @endauth
    </div>

    {{-- List of Reviews --}}
    <div class="space-y-6">
        <h3 class="text-xl font-bold text-gray-900">
            Semua Ulasan ({{ $reviews->total() }})
        </h3>
        
        @forelse ($reviews as $review)
            <div class="flex space-x-4">
                <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ $review->user->name }}">
                
                <div class="flex-1">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="font-bold text-gray-800">{{ $review->user->name }}</span>
                            <span class="text-xs text-gray-500 ml-2">{{ $review->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        @if ($review->rating)
                        <div class="flex items-center">
                             @for ($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 {{ $i < $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        @endif
                    </div>
                    <p class="mt-2 text-gray-600 prose prose-sm max-w-none">{{ $review->comment }}</p>
                </div>
            </div>
        @empty
            <div class="text-center py-8">
                <p class="text-gray-500">Belum ada ulasan untuk lapangan ini. Jadilah yang pertama!</p>
            </div>
        @endforelse

        {{-- Pagination Links --}}
        @if ($reviews->hasPages())
            <div class="mt-8 pt-4 border-t">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
