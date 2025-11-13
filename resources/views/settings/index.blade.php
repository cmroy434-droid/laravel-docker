<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Settings</h2></x-slot>

  <div class="py-6">
    <form method="post" action="{{ route('settings.update') }}" class="bg-white p-4 shadow rounded max-w-xl">
      @csrf
      <label class="flex items-center gap-2 mb-4">
        <input type="checkbox" name="audit_mode" value="1" @checked($setting->audit_mode)>
        <span>Audit mode (log access to sensitive routes)</span>
      </label>
      <label class="flex items-center gap-2 mb-6">
        <input type="checkbox" name="simulate_insecure_endpoint" value="1" @checked($setting->simulate_insecure_endpoint)>
        <span>Simulate insecure endpoint (demo only)</span>
      </label>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
    </form>

    <div class="mt-6">
      <form method="post" action="{{ route('import') }}" enctype="multipart/form-data" class="bg-white p-4 shadow rounded max-w-xl">
        @csrf
        <label class="block mb-2">Import clients (CSV)</label>
        <input type="file" name="file" class="border rounded w-full px-3 py-2 mb-4" required>
        <button class="bg-green-600 text-white px-4 py-2 rounded">Import</button>
        <a href="{{ route('export') }}" class="ml-2 text-blue-600">Export CSV</a>
      </form>
    </div>
  </div>
</x-app-layout>
