<x-app-layout>

    <div class="max-w-4xl mx-auto py-10">

        <h1 class="text-3xl font-bold mb-6">
            {{ $task->title }}
        </h1>

        <div class="space-y-4">

            <div>
                <strong>Description:</strong>
                <p>{{ $task->description }}</p>
            </div>

            <div>
                <strong>Status:</strong>
                {{ ucfirst($task->status) }}
            </div>

            <div>
                <strong>Priority:</strong>
                {{ ucfirst($task->priority) }}
            </div>

            <div>
                <strong>Created By:</strong>
                {{ $task->creator->name }}
            </div>

        </div>

    </div>

</x-app-layout>