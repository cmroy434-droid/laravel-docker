<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800">Leads</h2>
      <a href="{{ route('leads.kanban') }}" class="text-blue-600">Kanban view</a>
    </div>
  </x-slot>

  <div class="py-6">
    <a href="{{ route('leads.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">New Lead</a>
    <div class="mt-4 bg-white shadow rounded">
      <table class="min-w-full divide-y">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left">Client</th>
            <th class="px-4 py-2 text-left">Assigned</th>
            <th class="px-4 py-2 text-left">Stage</th>
            <th class="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach($leads as $lead)
            <tr>
              <td class="px-4 py-2">{{ $lead->client->name }}</td>
              <td class="px-4 py-2">{{ $lead->assignee?->name }}</td>
              <td class="px-4 py-2">{{ ucfirst($lead->stage) }}</td>
              <td class="px-4 py-2 text-right">
                <a href="{{ route('leads.edit',$lead) }}" class="text-blue-600 mr-2">Edit</a>
                <form method="post" action="{{ route('leads.destroy',$lead) }}" class="inline">
                  @csrf @method('delete')
                  <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="p-4">{{ $leads->links() }}</div>
    </div>
  </div>
</x-app-layout>
