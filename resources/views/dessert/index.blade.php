<x-app-layout>

<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Dessert Management
</h2>

<div class="mb-4 text-right">
<a href="{{ route('dessert.create') }}"
class="bg-green-600 text-white px-4 py-2 rounded">
+ Add New Dessert
</a>
</div>

</x-slot>

<div class="py-8">
<div class="w-11/12 mx-auto overflow-x-auto">

<table class="table-auto border-collapse border border-gray-800 w-full text-center text-sm">

<thead class="bg-gray-200">

<tr>
<th class="border px-2 py-2">ID</th>
<th class="border px-2 py-2">Name</th>
<th class="border px-2 py-2">Category</th>
<th class="border px-2 py-2">Flavor</th>
<th class="border px-2 py-2">Price</th>
<th class="border px-2 py-2">Stock</th>
<th class="border px-2 py-2">Action</th>
</tr>

</thead>

<tbody>

@foreach ($desserts as $item)

<tr>

<td class="border px-2 py-2">{{ $item->id }}</td>
<td class="border px-2 py-2">{{ $item->name }}</td>
<td class="border px-2 py-2">{{ $item->category }}</td>
<td class="border px-2 py-2">{{ $item->flavor }}</td>

<td class="border px-2 py-2">
{{ number_format($item->price,2) }}
</td>

<td class="border px-2 py-2">
{{ $item->stock }}
</td>

<td class="border px-2 py-2">

<a href="{{ route('dessert.show',$item->id) }}"
class="bg-blue-500 text-white px-3 py-1 rounded text-xs">
View
</a>

<a href="{{ route('dessert.edit',$item->id) }}"
class="bg-yellow-500 text-white px-3 py-1 rounded text-xs">
Edit
</a>

<form action="{{ route('dessert.destroy',$item->id) }}"
method="POST"
class="inline">

@csrf
@method('DELETE')

<button class="bg-red-500 text-white px-3 py-1 rounded text-xs">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
</div>

</x-app-layout>