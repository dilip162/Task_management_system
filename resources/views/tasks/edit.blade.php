<x-app-layout>

    <div class="max-w-4xl mx-auto py-10">

        <h1 class="text-2xl font-bold mb-6">
            Create Task
        </h1>

        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @method('PUT')

            @csrf

            <div class="mb-4">
                <label>Title</label>

                <input
                    type="text"
                    name="title"
                    class="border p-2 w-full"
                    value="{{ $task->title }}"
                >
                @error('title')

                    <p class="text-red-500 text-sm">
                        {{ $message }}
                    </p>

                @enderror
            </div>

            <div class="mb-4">
                <label>Description</label>

                <textarea
                    name="description"
                    class="border p-2 w-full"
                >{{ $task->description }}</textarea>
                @error('description')

                    <p class="text-red-500 text-sm">
                        {{ $message }}
                    </p>

                @enderror
            </div>

            <div class="mb-4">
                <label>Priority</label>

                <select
                    name="priority"
                    class="border p-2 w-full"
                >
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option
                        value="high"
                        @selected($task->priority == 'high')>
                        High
                    </option>
                </select>
                @error('priority')

                    <p class="text-red-500 text-sm">
                        {{ $message }}
                    </p>

                @enderror
            </div>

            <div class="mb-4">
                <label>Status</label>

                <select name="status" class="border p-2 w-full">

                    <option value="pending">Pending</option>

                    <option value="in_progress">In Progress</option>

                    <option value="approved">Approved</option>

                    <option value="rejected">Rejected</option>

                    <option value="completed">Completed</option>

                </select>
            </div>

             <div class="mb-4">
                <label>Due Date</label>

                <input
                    type="date"
                    name="due_date"
                    class="border p-2 w-full"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                >
            </div>

            <button
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Update Task
            </button>

        </form>

    </div>

</x-app-layout>