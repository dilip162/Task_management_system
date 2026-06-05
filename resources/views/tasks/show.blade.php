<x-app-layout>

    <div class="max-w-4xl mx-auto py-10">

        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold mb-6">
                {{ $task->title }}
            </h1>
            <a href="{{route('tasks.index')}}" class ="p-2 rounded bg-blue-400 text-white ">Back</a>
        </div>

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

    <!-- ----------- Comments ------------- -->

    <h2 class="text-xl font-bold mt-8 mb-4">Comments</h2>

    @forelse($task->comments()->latest()->get() as $comment)

        <div class="border p-4 rounded mb-3">

            <div class="font-bold">
                {{ $comment->user->name }}
            </div>

            <div class="text-sm text-gray-500">
                {{ $comment->created_at->diffForHumans() }}
            </div>

            <p class="mt-2">
                {{ $comment->comments }}
            </p>

        </div>

        @empty

        <p class="text-gray-400">No comments yet.</p>

    @endforelse

    <!-- -------- Comments add form -------- -->

    <form class="p-4"
    method="POST"
    action="{{ route('comments.store', $task) }}"
>

    @csrf

    <textarea
        name="comment"
        rows="2"
        class="border p-2 w-full rounded"
        placeholder="Write comment..."
    ></textarea>

    @error('comment')

        <p class="text-red-500">
            {{ $message }}
        </p>

    @enderror

    <button
        type="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded mt-3"
    >
        Add Comment
    </button>

</form>
</x-app-layout>