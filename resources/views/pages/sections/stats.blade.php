<section class="w-full px-4 py-12 sm:px-6 lg:px-8" id="stats">
    <div class="mx-auto grid max-w-7xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @php
            $stats = [
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5z" />', 'value' => '18,560+', 'label' => 'Students Trained'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.958.386c.42 0 .772-.212 1.03-.532a1.125 1.125 0 00.248-.642c0-.42-.212-.772-.532-1.03a9.744 9.744 0 00-2.866-2.3c-.84-.42-1.54-.91-2.086-1.462a9.76 9.76 0 00-2.3-2.866c-.318-.42-.91-.742-1.53-.848a1.125 1.125 0 00-.642.248c-.42.318-.742.91-.848 1.53a9.74 9.74 0 00-.386 2.927c0 .93.13 1.84.386 2.736.257.897.61 1.74 1.056 2.528.446.787 1.03 1.462 1.74 2.028.71.566 1.54 1.016 2.478 1.348.938.332 1.958.498 3.058.498zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" />', 'value' => '2,450+', 'label' => 'Active Volunteers'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />', 'value' => '12,750+', 'label' => 'Certificates Issued'],
            ];
        @endphp

        @foreach($stats as $stat)
            @include('components.stat-card', ['icon' => $stat['icon'], 'value' => $stat['value'], 'label' => $stat['label'], 'color' => 'bg-rose-100 text-rose-600'])
        @endforeach
    </div>
</section>
