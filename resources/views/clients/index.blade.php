<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Clients</h2></x-slot>

  <div class="py-6">
    <div class="flex items-center justify-between mb-4">
      <form method="get" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" class="border rounded px-3 py-2" placeholder="Search name or email">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
      </form>
      <a href="{{ route('clients.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">New Client</a>
    </div>

    <div class="bg-white shadow rounded">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Company</th>
            <th class="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($items as $c)
            <tr>
              <td class="px-4 py-2"><a class="text-blue-600" href="{{ route('clients.show',$c) }}">{{ $c->name }}</a></td>
              <td class="px-4 py-2">{{ $c->email }}</td>
              <td class="px-4 py-2">{{ $c->company }}</td>
              <td class="px-4 py-2 text-right">
                <a href="{{ route('clients.edit',$c) }}" class="text-blue-600 mr-2">Edit</a>
                <form method="post" action="{{ route('clients.destroy',$c) }}" class="inline">
                  @csrf @method('delete')
                  <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="p-4">{{ $items->links() }}</div>
    </div>
  </div>
</x-app-layout>
