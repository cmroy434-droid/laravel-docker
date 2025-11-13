<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $client->name }}</h2></x-slot>

  <div class="py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-4 shadow rounded md:col-span-1">
      <div class="text-gray-500">Email</div><div>{{ $client->email }}</div>
      <div class="text-gray-500 mt-2">Phone</div><div>{{ $client->phone }}</div>
      <div class="text-gray-500 mt-2">Company</div><div>{{ $client->company }}</div>
      <div class="text-gray-500 mt-2">Address</div><div>{{ $client->address }}</div>
    </div>

    <div class="bg-white p-4 shadow rounded md:col-span-2">
      <h3 class="font-semibold mb-2">Leads</h3>
      <ul class="divide-y">
        @foreach($client->leads as $lead)
          <li class="py-2 flex justify-between">
            <div>
              <div class="font-semibold">{{ ucfirst($lead->stage) }}</div>
              <div class="text-gray-600">{{ $lead->notes }}</div>
            </div>
            <div class="text-gray-500">Assigned: {{ $lead->assignee?->name }}</div>
          </li>
        @endforeach
      </ul>

      <h3 class="font-semibold mt-6 mb-2">Activities</h3>
      <ul class="divide-y">
        @foreach($client->activities as $act)
          <li class="py-2">
            <div class="text-sm text-gray-500">{{ $act->date }} • {{ $act->activity_type }} • {{ $act->user->name }}</div>
            <div>{{ $act->note }}</div>
          </li>
        @endforeach
      </ul>

      <form method="post" action="{{ route('activities.store') }}" class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-2">
        @csrf
        <input type="hidden" name="client_id" value="{{ $client->id }}">
        <input name="date" type="datetime-local" class="border rounded px-3 py-2 md:col-span-1" required>
        <input name="activity_type" class="border rounded px-3 py-2 md:col-span-1" placeholder="call/meeting/email" required>
        <input name="note" class="border rounded px-3 py-2 md:col-span-2" placeholder="Notes">
        <button class="bg-blue-600 text-white px-4 py-2 rounded md:col-span-4">Log Activity</button>
      </form>
    </div>
  </div>
</x-app-layout>
