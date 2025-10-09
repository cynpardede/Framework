<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->name }}</h1>
                <p class="text-sm text-gray-600 mb-4">Selamat datang di {{ config('app.name') }}</p>

                <p class="text-base mb-4">
                    Role Anda adalah: <span class="font-semibold">{{ Auth::user()->role }}</span>
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>