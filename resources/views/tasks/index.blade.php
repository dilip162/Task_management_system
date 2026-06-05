<x-app-layout>

    <div class="max-w-7xl mx-auto py-10">

        <div class="flex justify-between mb-6">

            <h1 class="text-2xl font-bold">
                Tasks
            </h1>

            <a
                href="{{ route('tasks.create') }}"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Create Task
            </a>

        </div>

        {{-- Success Message --}}
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>

        @endif

        <form method="GET" action="{{ route('tasks.index') }}" class="mb-6">

    <div class="grid grid-cols-4 gap-4">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search title..."
            class="border p-2 rounded"
        >

        <select
            name="status"
            class="border p-2 rounded"
        >

            <option value="">
                All Statuses
            </option>

            <option value="pending"
                @selected(request('status') == 'pending')
            >
                Pending
            </option>

            <option value="in_progress"
                @selected(request('status') == 'in_progress')
            >
                In Progress
            </option>

            <option value="approved"
                @selected(request('status') == 'approved')
            >
                Approved
            </option>

            <option value="rejected"
                @selected(request('status') == 'rejected')
            >
                Rejected
            </option>

            <option value="completed"
                @selected(request('status') == 'completed')
            >
                Completed
            </option>

        </select>

        <select
            name="priority"
            class="border p-2 rounded"
        >

            <option value="">
                All Priorities
            </option>

            <option value="low"
                @selected(request('priority') == 'low')
            >
                Low
            </option>

            <option value="medium"
                @selected(request('priority') == 'medium')
            >
                Medium
            </option>

            <option value="high"
                @selected(request('priority') == 'high')
            >
                High
            </option>

        </select>

        <select
            name="assigned_to"
            class="border p-2 rounded"
        >

            <option value="">
                All Users
            </option>

            @foreach($users as $user)

                <option
                    value="{{ $user->id }}"
                    @selected(request('assigned_to') == $user->id)
                >
                    {{ $user->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mt-4">

        <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded"
        >
            Apply Filters
        </button>

        <a
            href="{{ route('tasks.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded"
        >
            Clear Filters
        </a>

    </div>

    </form>

    @if(
        request('search') ||
        request('status') ||
        request('priority') ||
        request('assigned_to')
    )

    <div class="bg-blue-100 p-3 rounded mb-4">

        Active Filters Applied

    </div>

    @endif

        <table class="w-full border">

            <thead class="bg-gray-100">

                <tr>
                    <th class="border p-2">Title</th>
                    <th class="border p-2">Priority</th>
                    <th class="border p-2 ">Status</th>
                    <th class="border p-2">Created By</th>
                    <th class="border p-2">Assigned To</th>
                    <th class="border p-2">Due Date</th>
                    <th class="border p-2">Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($tasks as $task)

                    <tr>

                        <td class="border p-2">
                            {{ $task->title }}
                        </td>

                        <td class="border p-2">
                            {{ ucfirst($task->priority) }}
                        </td>

                        <td class="border p-2 {{ $task->status_color }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </td>


                        <td class="border p-2">
                            {{ $task->creator->name }}
                        </td>

                        <td class="border p-2">
                            {{ $task->assignedUser?->name ?? 'Not Assigned' }}
                        </td>

                       <td>
                            {{ $task->due_date?->format('d F Y') ?? 'NO DATE FOUND' }}
                        </td>

                        <td class="border p-2 flex gap-2">

                            <a
                                href="{{ route('tasks.show', $task->id) }}"
                                class="bg-green-500 text-white px-2 py-1 rounded"
                            >
                                View
                            </a>
                            @can('update', $task)
                            <a
                                href="{{ route('tasks.edit', $task->id) }}"
                                class="bg-yellow-500 text-white px-2 py-1 rounded"
                            >
                                Edit
                            </a>
                            @endcan
                            
                            @can('delete', $task)
                                <form
                                    action="{{ route('tasks.destroy', $task->id) }}"
                                    method="POST"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-500 text-white px-2 py-1 rounded"
                                    >
                                        Delete
                                    </button>

                                </form>
                            @endcan

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center p-4">
                            No Tasks Found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-6">
            {{ $tasks->appends(request()->query())->links() }}
        </div>

    </div>

</x-app-layout>