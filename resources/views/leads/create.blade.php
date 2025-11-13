<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ isset($lead) ? 'Edit Lead' : 'New Lead' }}</h2></x-slot>

  <div class="py-6">
    <form method="post" action="{{ isset($lead) ? route('leads.update',$lead) : route('leads.store') }}" class="bg-white p-4 shadow rounded max-w-xl">
      @csrf
      @if(isset($lead)) @method('put') @endif

      <label class="block mb-2">Client</label>
      <select name="client_id" class="border rounded w-full px-3 py-2 mb-4" required>
        @foreach($clients as $c)
          <option value="{{ $c->id }}" @selected(isset($lead) && $lead->client_id === $c->id)>{{ $c->name }}</option>
        @endforeach
      </select>

      <label class="block mb-2">Assign to</label>
      <select name="assigned_to" class="border rounded w-full px-3 py-2 mb-4" required>
        @foreach($users as $u)
          <option value="{{ $u->id }}" @selected(isset($lead) && $lead->assigned_to === $u->id)>{{ $u->name }}</option>
        @endforeach
      </select>

      <label class="block mb-2">Stage</label>
      <select name="stage" class="border rounded w-full px-3 py-2 mb-4" required>
        @foreach(['new','contacted','won','lost'] as $s)
          <option value="{{ $s }}" @selected(isset($lead) && $lead->stage === $s)>{{ ucfirst($s) }}</option>
        @endforeach
      </select>

      <label class="block mb-2">Notes</label>
      <textarea name="notes" class="border rounded w-full px-3 py-2 mb-4" rows="4">{{ $lead->notes ?? '' }}</textarea>

      <button class="bg-blue-600 text-white px-4 py-2 rounded">{{ isset($lead) ? 'Update' : 'Create' }}</button>
    </form>
  </div>
</x-app-layout>
