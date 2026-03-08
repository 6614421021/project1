<x-app-layout>

<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Add New Dessert
</h2>
</x-slot>

<div class="py-8">
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

{{-- แสดง Error --}}
@if ($errors->any())
<div class="bg-red-200 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
<strong>เกิดข้อผิดพลาด:</strong>
<ul class="list-disc ml-6">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('dessert.store') }}" method="POST">

@csrf

<div class="grid grid-cols-2 gap-4">

<input type="text"
name="name"
placeholder="Name"
value="{{ old('name') }}"
class="border p-2 rounded">

<input type="text"
name="category"
placeholder="Category"
value="{{ old('category') }}"
class="border p-2 rounded">

<input type="text"
name="flavor"
placeholder="Flavor"
value="{{ old('flavor') }}"
class="border p-2 rounded">

<input type="text"
name="size"
placeholder="Size"
value="{{ old('size') }}"
class="border p-2 rounded">

<input type="number"
step="0.01"
name="price"
placeholder="Price"
value="{{ old('price') }}"
class="border p-2 rounded">

<input type="number"
name="stock"
placeholder="Stock"
value="{{ old('stock') }}"
class="border p-2 rounded">

<input type="number"
name="calories"
placeholder="Calories"
value="{{ old('calories') }}"
class="border p-2 rounded">

<input type="text"
name="image"
placeholder="Image URL"
value="{{ old('image') }}"
class="border p-2 rounded">

<input type="date"
name="production_date"
value="{{ old('production_date') }}"
class="border p-2 rounded">

<input type="date"
name="expiry_date"
value="{{ old('expiry_date') }}"
class="border p-2 rounded">

<input type="text"
name="origin"
placeholder="Origin"
value="{{ old('origin') }}"
class="border p-2 rounded">

<select name="is_available" class="border p-2 rounded">

<option value="1" {{ old('is_available') == '1' ? 'selected' : '' }}>
Available
</option>

<option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>
Not Available
</option>

</select>

</div>

<textarea
name="description"
placeholder="Description"
class="border p-2 rounded w-full mt-4">{{ old('description') }}</textarea>

<div class="mt-6 flex gap-4">

<button type="submit"
class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
Save
</button>

<a href="{{ route('dessert.index') }}"
class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
Back
</a>

</div>

</form>

</div>
</div>

</x-app-layout>