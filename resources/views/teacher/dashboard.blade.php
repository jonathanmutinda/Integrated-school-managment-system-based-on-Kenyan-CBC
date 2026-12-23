<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold">
        Teacher Dashboard
    </h1>

    <p class="mt-2">
        Welcome, {{ auth()->user()->name }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

        <a href="{{ route('teacher.marks.index') }}"
           class="p-6 bg-white shadow rounded block">

            <h2 class="font-bold">
                Enter Marks
            </h2>

            <p>
                Enter and manage marks for your subjects.
            </p>

        </a>

    </div>

</div>

</x-app-layout>