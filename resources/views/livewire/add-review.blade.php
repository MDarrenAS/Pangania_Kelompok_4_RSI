<div class="bg-white shadow-lg rounded-lg border border-black/30 p-8">
    <h2 class="text-xl font-medium text-black mb-6">Add Review</h2>

    @if (session()->has('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 5000)"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    @auth
        <form wire:submit.prevent="submitReview">
            <div class="flex gap-4">
                <!-- User Avatar -->
                <img class="w-[45px] h-[45px] rounded-full object-cover flex-shrink-0"
                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=078080&color=fff"
                     alt="{{ Auth::user()->name }}" />

                <div class="flex-1 space-y-4">
                    <!-- Star Rating -->
                    <div>
                        <label class="block text-sm font-medium text-black mb-2">Rating</label>
                        <div class="flex gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    wire:click="$set('rating', {{ $i }})"
                                    class="focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-8 h-8 {{ $i <= $rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                         fill="currentColor"
                                         viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                            <span class="text-sm text-[#888888] ml-2 self-center">{{ $rating }}/5</span>
                        </div>
                        @error('rating') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Review Text Area -->
                    <div>
                        <div class="bg-[#F9F9F9] rounded-lg border border-[#E6E6E6]">
                            <textarea
                                wire:model="deskripsi"
                                class="w-full h-[290px] p-6 bg-transparent text-[#737373] text-sm font-normal font-['Poppins'] leading-7 tracking-wide resize-none focus:outline-none"
                                placeholder="Write your review (minimum 10 characters)"
                            ></textarea>
                        </div>
                        @error('deskripsi') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        <div class="text-xs text-gray-500 mt-1">{{ strlen($deskripsi) }}/1000 characters</div>
                    </div>

                    <!-- Photo Upload -->
                    <div>
                        <label class="px-6 py-2 bg-[#EEEEEE] rounded border border-[rgba(68,68,68,0.30)] flex items-center gap-2 hover:bg-[#E0E0E0] transition-colors cursor-pointer inline-flex">
                            <svg class="w-5 h-5 text-[#333333]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            <span class="text-[#333333] text-sm font-normal leading-7 tracking-wide">Add photo</span>
                            <input type="file" wire:model="photos" multiple accept="image/*" class="hidden" />
                        </label>
                        <div class="text-xs text-gray-500 mt-1">Maximum 2MB per photo</div>
                        @error('photos.*') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror

                        <!-- Photo Preview -->
                        @if ($photos)
                            <div class="flex gap-4 mt-4 flex-wrap">
                                @foreach($photos as $index => $photo)
                                    <div class="relative">
                                        <img src="{{ $photo->temporaryUrl() }}" class="w-[141px] h-[141px] object-cover rounded">
                                        <button
                                            type="button"
                                            wire:click="removePhoto({{ $index }})"
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors">
                                            ×
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="px-8 py-3 bg-[#078080] rounded-sm border border-[#078080] flex items-center gap-3 hover:bg-[#066666] transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="text-white text-[15px] font-extrabold">Submit Review</span>
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="text-center py-12">
            <p class="text-[#888888] text-sm mb-4">Anda harus login untuk memberikan review.</p>
            <a href="{{ route('login') }}" class="inline-block px-6 py-2 bg-[#078080] text-white rounded hover:bg-[#066666] transition-colors">
                Login
            </a>
        </div>
    @endauth
</div>
