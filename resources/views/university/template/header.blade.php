<header class="bg-gray-900 text-white h-16 flex items-center px-6 justify-between">
    <h1 class="text-lg font-semibold">
        University Dashboard
    </h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            class="text-sm bg-red-600 hover:bg-red-700 px-4 py-2 rounded">
            Logout
        </button>
    </form>
</header>
