@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
  <h2 class="text-2xl font-semibold">Hola, {{ auth()->user()->name }} — {{ $company->name }}</h2>

  <div class="grid md:grid-cols-4 gap-4 mt-6">
    <x-kpi title="Ingresos (mes)" :value="number_format($series->last()['ingresos'] ?? 0,0,',','.')" prefix="$" />
    <x-kpi title="Egresos (mes)" :value="number_format($series->last()['egresos'] ?? 0,0,',','.')" prefix="$" />
    <x-kpi title="Nómina (mes)"  :value="number_format($series->last()['nomina'] ?? 0,0,',','.')" prefix="$" />
    <x-kpi title="Flujo Operativo (mes)" :value="number_format($series->last()['operating_flow'] ?? 0,0,',','.')" prefix="$" />
  </div>

  <div class="grid md:grid-cols-2 gap-6 mt-8">
    <div class="bg-white rounded-xl p-5 shadow">
      <h3 class="font-semibold mb-3">Flujo Operativo (12m)</h3>
      <canvas id="opFlow"></canvas>
    </div>
    <div class="bg-white rounded-xl p-5 shadow">
      <h3 class="font-semibold mb-3">Flujo de Caja Fiscal (12m)</h3>
      <canvas id="fiscalFlow"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const series = @json($series);
const labels = series.map(s => new Date(s.month).toLocaleDateString('es-CO',{year:'2-digit',month:'short'}));

new Chart(document.getElementById('opFlow'), {
  type:'line',
  data:{ labels, datasets:[{ label:'Flujo Operativo', data: series.map(s=>s.operating_flow) }] },
  options:{ tension:.3 }
});
new Chart(document.getElementById('fiscalFlow'), {
  type:'line',
  data:{ labels, datasets:[{ label:'Flujo Caja Fiscal', data: series.map(s=>s.fiscal_cash_flow) }] },
  options:{ tension:.3 }
});
</script>
@endsection
