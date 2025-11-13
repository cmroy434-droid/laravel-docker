<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ isset($client) ? 'Edit Client' : 'New Client' }}</h2></x-slot>

  <div class="py-6">
    <form method="post" action="{{ isset($client) ? route('clients.update',$client) : route('clients.store') }}" class="bg-white p-4 shadow rounded max-w-xl">
      @csrf
      @if(isset($client)) @method('put') @endif

      <label class="block mb-2">Name</label>
      <input type="text" name="name" value="{{ $client->name ?? '' }}" class="border rounded w-full px-3 py-2 mb-4" required>

      <label class="block mb-2">Email</label>
      <input type="email" name="email" value="{{ $client->email ?? '' }}" class="border rounded w-full px-3 py-2 mb-4" required>

      <label class="block mb-2">Phone</label>
      <input type="tel" name="phone" value="{{ $client->phone ?? '' }}" class="border rounded w-full px-3 py-2 mb-4">

      <label class="block mb-2">Company</label>
      <input type="text" name="company" value="{{ $client->company ?? '' }}" class="border rounded w-full px-3 py-2 mb-4">

      <label class="block mb-2">Address</label>
      <textarea name="address" class="border rounded w-full px-3 py-2 mb-4" rows="3">{{ $client->address ?? '' }}</textarea>

      <button class="bg-blue-600 text-white px-4 py-2 rounded">{{ isset($client) ? 'Update' : 'Create' }}</button>
    </form>
  </div>
</x-app-layout>
