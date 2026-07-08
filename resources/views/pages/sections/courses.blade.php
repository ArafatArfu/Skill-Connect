<section class="w-full bg-white px-4 py-14 sm:px-6 lg:px-8" id="courses">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-bold text-gray-900">Our Courses</h2>
            <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-rose-600"></div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $courses = [
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5z" />', 'title' => 'Web Development', 'description' => 'Learn HTML, CSS, JavaScript and modern frameworks to build responsive websites.', 'color' => 'bg-blue-50 text-blue-600'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a18.012 18.012 0 01-1.5-1.5M12 12.75V15m0-2.25a2.25 2.25 0 012.25-2.25h.008a2.25 2.25 0 012.25 2.25V15m0-2.25a2.25 2.25 0 00-2.25-2.25h-.008a2.25 2.25 0 00-2.25 2.25V15" />', 'title' => 'Graphic Design', 'description' => 'Master design principles and tools like Photoshop, Illustrator and Figma.', 'color' => 'bg-green-50 text-green-600'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />', 'title' => 'Digital Marketing', 'description' => 'Understand SEO, social media marketing and content strategy for growth.', 'color' => 'bg-yellow-50 text-yellow-600'],
                ];
            @endphp

            @foreach($courses as $course)
                @include('components.program-card', ['icon' => $course['icon'], 'title' => $course['title'], 'description' => $course['description'], 'color' => $course['color']])
            @endforeach
        </div>
    </div>
</section>
