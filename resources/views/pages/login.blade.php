@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endif

<section class="w-full flex items-center justify-center min-h-screen bg-linear-to-r to-blue-700 via-blue-300 from-blue-400">

    <div class="w-1/2 border border-white/60 shadow-lg bg-white/10 backdrop-blur-md rounded-xl p-10 text-black font-semibold text-center hover:bg-white/20 transition-all duration-300">

        <h1 class="text-3xl mb-6">Admin Login</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-500/20 border border-red-500/50 rounded-lg text-red-900">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="flex flex-col gap-6">
            @csrf

            <input
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Phone number"
                class="p-3 rounded-lg bg-white/30 placeholder-black/70 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') ring-2 ring-red-500 @enderror"
                required
            />

            <input
                type="password"
                name="password"
                placeholder="Password"
                class="p-3 rounded-lg bg-white/30 placeholder-black/70 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
            />

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-all duration-300">
                Login
            </button>
        </form>

    </div>

</section>
