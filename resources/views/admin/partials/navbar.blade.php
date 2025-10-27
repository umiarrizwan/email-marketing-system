{{-- resources/views/admin/partials/navbar.blade.php --}}
<nav class="bg-white shadow p-4 flex justify-between items-center">
    <div class="text-xl font-bold text-gray-800">
        📧 Email Marketing Admin
    </div>

    <div class="flex items-center space-x-4">
        <span class="text-gray-600">{{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-500 hover:text-red-700">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</nav>
