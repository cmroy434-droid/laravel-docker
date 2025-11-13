<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Leads Pipeline</h2></x-slot>

  <div x-data="kanban()" class="py-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      @foreach($stages as $stage)
        <div class="bg-gray-50 rounded shadow p-3"
             @dragover.prevent
             @drop="onDrop('{{ $stage }}', $event)">
          <div class="flex items-center justify-between mb-2">
            <h3 class="font-semibold">{{ ucfirst($stage) }}</h3>
            <span class="text-sm text-gray-500">{{ count($columns[$stage]) }}</span>
          </div>
          <div class="space-y-2 min-h-[200px]">
            @foreach($columns[$stage] as $lead)
              <div class="bg-white border rounded p-2 shadow-sm"
                   draggable="true"
                   @dragstart="onDragStart({ id: {{ $lead->id }}, from: '{{ $stage }}' })">
                <div class="text-sm font-semibold">{{ $lead->client->name }}</div>
                <div class="text-xs text-gray-600">Assigned: {{ $lead->assignee?->name }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($lead->notes, 80) }}</div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script>
    function kanban() {
      return {
        dragged: null,
        onDragStart(payload) { this.dragged = payload; },
        async onDrop(stage, event) {
          if (!this.dragged || this.dragged.from === stage) return;
          const resp = await fetch('{{ url('leads') }}/' + this.dragged.id + '/move', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: new URLSearchParams({ stage })
          });
          if (resp.ok) location.reload();
        }
      }
    }
  </script>
</x-app-layout>
