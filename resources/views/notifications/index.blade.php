<x-app-layout>

<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-4">
        Notifications
    </h1>

    @foreach($notifications as $notification)

        <div class="border p-4 rounded mb-3">

            {{ $notification->data['message'] }}

        </div>

    @endforeach

</div>

</x-app-layout>