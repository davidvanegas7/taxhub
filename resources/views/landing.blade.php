@extends('layouts.app-guest')

@section('content')
<section class="relative bg-white">
  <div class="mx-auto max-w-6xl px-6 py-16">
    <h1 class="text-4xl font-bold tracking-tight">TaxHub — Gestión Contable & Financiera con IA</h1>
    <p class="mt-4 text-lg text-gray-600">Conecta tus facturas, simula XML DIAN, habla por WhatsApp con IA y visualiza tu flujo operativo y de caja fiscal.</p>
    <div class="mt-8 flex gap-3">
      <a href="{{ route('register') }}" class="px-5 py-3 rounded-lg bg-indigo-600 text-white">Crear cuenta</a>
      <a href="{{ route('login') }}" class="px-5 py-3 rounded-lg border">Iniciar sesión</a>
    </div>
  </div>
</section>
@endsection
