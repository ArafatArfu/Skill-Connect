<section class="w-full px-4 py-10 sm:px-6 lg:px-8" id="volunteer">
    @php
        $volunteerImage = App\Models\SiteSetting::where('key', 'volunteer_image')->value('value');
    @endphp
    <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-rose-50">
        <div class="grid items-center gap-6 lg:grid-cols-2">
            <div class="flex justify-center p-6 lg:justify-start lg:pl-10">
                @if ($volunteerImage)
                    <img
                        src="{{ asset('storage/' . $volunteerImage) }}"
                        alt="Volunteer team illustration"
                        class="h-64 w-auto object-contain sm:h-72"
                    />
                @else
                    <img
                        src="https://csspicker.dev/api/image/?q=volunteers+team&image_type=illustration"
                        alt="Volunteer team illustration"
                        class="h-64 w-auto object-contain sm:h-72"
                    />
                @endif
            </div>
            <div class="p-6 text-center lg:pr-12 lg:text-left">
                <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">Make a Difference. Be a Volunteer!</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-600">
                    Share your time and skills to empower students and create lasting change.
                </p>
                <button onclick="openAuthModal()" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow hover:bg-rose-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    Register as Volunteer
                </button>
            </div>
        </div>
    </div>
</section>
