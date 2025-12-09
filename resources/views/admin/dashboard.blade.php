@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

  <div class="bg-white shadow rounded-xl p-6 border border-gray-200">
    <h2 class="text-lg font-semibold text-gray-700">Total Projects</h2>
    <div class="mt-4 text-3xl font-bold text-teal-600">{{ $totalProjects ?? 0 }}</div>
  </div>

  <div class="bg-white shadow rounded-xl p-6 border border-gray-200">
    <h2 class="text-lg font-semibold text-gray-700">Total Services</h2>
    <div class="mt-4 text-3xl font-bold text-teal-600">{{ $totalServices ?? 0 }}</div>
  </div>

  <div class="bg-white shadow rounded-xl p-6 border border-gray-200">
    <h2 class="text-lg font-semibold text-gray-700">Messages</h2>
    <div class="mt-4 text-3xl font-bold text-teal-600">{{ $messages ?? 0 }}</div>
  </div>

</div>
@endsection
