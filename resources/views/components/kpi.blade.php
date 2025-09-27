@props(['title','value','prefix'=>''])
<div class="bg-white rounded-xl p-5 shadow">
  <div class="text-sm text-gray-500">{{ $title }}</div>
  <div class="text-2xl font-semibold mt-1">{{ $prefix }}{{ $value }}</div>
</div>
