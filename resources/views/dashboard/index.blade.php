<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
  </x-slot>

  <div class="py-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div class="bg-white p-4 shadow rounded"><div class="text-gray-500">Total Clients</div><div class="text-2xl font-bold">{{ $totalClients }}</div></div>
      <div class="bg-white p-4 shadow rounded"><div class="text-gray-500">Total Leads</div><div class="text-2xl font-bold">{{ $totalLeads }}</div></div>
      <div class="bg-white p-4 shadow rounded"><div class="text-gray-500">Won</div><div class="text-2xl font-bold">{{ $won }}</div></div>
      <div class="bg-white p-4 shadow rounded"><div class="text-gray-500">Conversion Rate</div><div class="text-2xl font-bold">{{ $conversionRate }}%</div></div>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white p-4 shadow rounded">
        <h3 class="font-semibold mb-2">Leads by stage</h3>
        <canvas id="leadsByStage"></canvas>
      </div>
      <div class="bg-white p-4 shadow rounded">
        <h3 class="font-semibold mb-2">Leads over time</h3>
        <canvas id="leadsOverTime"></canvas>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    new Chart(document.getElementById('leadsByStage'), {
      type: 'doughnut',
      data: {
        labels: {!! json_encode(array_keys($leadsByStage->toArray())) !!},
        datasets: [{ data: {!! json_encode(array_values($leadsByStage->toArray())) !!} }]
      }
    });
    new Chart(document.getElementById('leadsOverTime'), {
      type: 'line',
      data: {
        labels: {!! json_encode($leadsOverTime->pluck('date')) !!},
        datasets: [{ label: 'Leads', data: {!! json_encode($leadsOverTime->pluck('cnt')) !!} }]
      }
    });
  </script>
</x-app-layout>
