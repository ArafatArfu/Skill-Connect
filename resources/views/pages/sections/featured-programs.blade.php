<section class="w-full bg-white px-4 py-14 sm:px-6 lg:px-8" id="programs">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-bold text-gray-900">Featured Programs</h2>
            <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-rose-600"></div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $programs = [
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01.879 2.122L12 21.75l2.121-.879a3 3 0 011.122-.879V17.25m-6.75 0h-.75a1.5 1.5 0 00-1.5 1.5v.75m9 0h.75a1.5 1.5 0 011.5 1.5v.75m-9 0h-.75m9 0H15m-6.75 0h-.75m9 0h.75" />', 'title' => 'Computer Literacy', 'description' => 'Build essential computer skills for study, work, and life.', 'color' => 'bg-blue-50 text-blue-600'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.472 5.472 0 015 21.75c0-1.367.39-2.632 1.055-3.715A5.5 5.5 0 0110.5 8.25c2.25 0 4.125.75 5.25 2.025A5.47 5.47 0 0118 8.25c.39 0 .768.036 1.132.103.364.067.71.167 1.035.298A8.25 8.25 0 1021 12z" />', 'title' => 'English Skills', 'description' => 'Improve communication and open up new opportunities.', 'color' => 'bg-green-50 text-green-600'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />', 'title' => 'Road Safety Awareness', 'description' => 'Promoting safe and responsible behavior for safer communities.', 'color' => 'bg-yellow-50 text-yellow-600'],
                ];
            @endphp

            @foreach($programs as $program)
                @include('components.program-card', ['icon' => $program['icon'], 'title' => $program['title'], 'description' => $program['description'], 'color' => $program['color']])
            @endforeach
        </div>
    </div>
</section>
