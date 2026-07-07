<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SkillConnect</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-white border-r border-gray-200">
            <div class="flex h-16 items-center justify-center border-b border-gray-200">
                <h1 class="text-xl font-bold text-rose-600">SkillConnect</h1>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('dashboard.index') }}" class="flex items-center rounded-lg bg-rose-50 px-4 py-2 text-sm font-medium text-rose-600">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    Settings
                </a>
                <a href="{{ route('home') }}" class="flex items-center rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Back to Home
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Site Settings</h2>
                <p class="mt-1 text-sm text-gray-600">Manage images and content for your website.</p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <form id="settingsForm" method="POST" action="{{ route('dashboard.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Home Image</label>
                        <input type="file" name="home_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:file:bg-rose-100">
                        @if (!empty($settings['home_image']))
                            <img src="{{ asset('storage/' . $settings['home_image']) }}" alt="Home" class="mt-3 h-32 w-auto rounded-lg object-cover">
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Volunteer Image</label>
                        <input type="file" name="volunteer_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:file:bg-rose-100">
                        @if (!empty($settings['volunteer_image']))
                            <img src="{{ asset('storage/' . $settings['volunteer_image']) }}" alt="Volunteer" class="mt-3 h-32 w-auto rounded-lg object-cover">
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:file:bg-rose-100">
                        @if (!empty($settings['logo']))
                            <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="mt-3 h-16 w-auto rounded-lg object-contain">
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Login Button Icon</label>
                        <input type="file" name="login_icon" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-rose-600 hover:file:bg-rose-100">
                        @if (!empty($settings['login_icon']))
                            <img src="{{ asset('storage/' . $settings['login_icon']) }}" alt="Login Icon" class="mt-3 h-10 w-auto rounded-lg object-contain">
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" id="saveBtn" class="rounded-lg bg-rose-600 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-rose-700">
                            Save Changes
                        </button>
                        <a href="{{ route('home') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/skillconnect.js') }}"></script>
    <script>
        document.getElementById('settingsForm').addEventListener('submit', function() {
            const btn = document.getElementById('saveBtn');
            btn.disabled = true;
            btn.textContent = 'Saving...';
        });
    </script>
</body>
</html>
