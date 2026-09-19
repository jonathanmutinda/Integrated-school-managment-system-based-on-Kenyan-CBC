<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold">
        Admin Dashboard
    </h1>

    <p class="mt-2">
        Welcome, {{ auth()->user()->name }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Teachers</h2>
            <p>Manage teachers</p>
        </div>

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Students</h2>
            <p>Manage students</p>
        </div>

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Activities</h2>
            <p>View teacher activities</p>
        </div>

    </div>

</div>

</x-app-layout>