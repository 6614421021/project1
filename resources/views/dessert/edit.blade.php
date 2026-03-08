<x-app-layout>

<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Edit Dessert
</h2>
</x-slot>

<div class="py-8">
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<form action="{{ route('dessert.update',$dessert) }}" method="POST">

@csrf
@method('PUT')

<div class="grid grid-cols-2 gap-4">

<input type="text" name="name"
value="{{ old('name',$dessert->name) }}"
class="border p-2 rounded">

<input type="text" name="category"
value="{{ old('category',$dessert->category) }}"
class="border p-2 rounded">

<input type="text" name="flavor"
value="{{ old('flavor',$dessert->flavor) }}"
class="border p-2 rounded">

<input type="text" name="size"
value="{{ old('size',$dessert->size) }}"
class="border p-2 rounded">

<input type="number" step="0.01" name="price"
value="{{ old('price',$dessert->price) }}"
class="border p-2 rounded">

<input type="number" name="stock"
value="{{ old('stock',$dessert->stock) }}"
class="border p-2 rounded">

<input type="number" name="calories"
value="{{ old('calories',$dessert->calories) }}"
class="border p-2 rounded">

<input type="text" name="image"
value="{{ old('image',$dessert->image) }}"
class="border p-2 rounded">

<input type="date" name="production_date"
value="{{ old('production_date',$dessert->production_date?->format('Y-m-d')) }}"
class="border p-2 rounded">

<input type="date" name="expiry_date"
value="{{ old('expiry_date',$dessert->expiry_date?->format('Y-m-d')) }}"
class="border p-2 rounded">

<input type="text" name="origin"
value="{{ old('origin',$dessert->origin) }}"
class="border p-2 rounded">

<select name="is_available" class="border p-2 rounded">

<option value="1" {{ $dessert->is_available ? 'selected' : '' }}>
Available
</option>

<option value="0" {{ !$dessert->is_available ? 'selected' : '' }}>
Not Available
</option>

</select>

</div>

<textarea name="description"
class="border p-2 rounded w-full mt-4">{{ old('description',$dessert->description) }}</textarea>

<div class="mt-6 flex gap-4">

<button class="bg-yellow-500 text-white px-4 py-2 rounded">
Update
</button>

<a href="{{ route('dessert.index') }}"
class="bg-gray-500 text-white px-4 py-2 rounded">
Back
</a>

</div>

</form>

</div>
</div>

</x-app-layout>