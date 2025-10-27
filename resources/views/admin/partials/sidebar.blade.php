{{-- resources/views/admin/partials/sidebar.blade.php --}}
<aside class="w-64 bg-gray-800 text-white min-h-screen">
    <ul class="mt-6 space-y-2">
        <li>
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-700">
                <i class="fa-solid fa-chart-line mr-2"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('admin.recipients.index') }}" class="block px-4 py-2 hover:bg-gray-700">
                <i class="fa-solid fa-users mr-2"></i> Recipients
            </a>
        </li>

        <li>
            <a href="{{ route('admin.templates.index') }}" class="block px-4 py-2 hover:bg-gray-700">
                <i class="fa-solid fa-envelope-open-text mr-2"></i> Email Templates
            </a>
        </li>

        <li>
            <a href="{{ route('admin.campaigns.index') }}" class="block px-4 py-2 hover:bg-gray-700">
                <i class="fa-solid fa-bullhorn mr-2"></i> Campaigns
            </a>
        </li>
    </ul>
</aside>
