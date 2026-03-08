<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dessert Detail
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow space-y-3">

            <p><strong>Name:</strong> {{ $dessert->name }}</p>

            <p><strong>Category:</strong> {{ $dessert->category }}</p>

            <p><strong>Flavor:</strong> {{ $dessert->flavor }}</p>

            <p><strong>Size:</strong> {{ $dessert->size }}</p>

            <p><strong>Calories:</strong> {{ $dessert->calories }}</p>

            <p><strong>Price:</strong> {{ number_format($dessert->price,2) }}</p>

            <p><strong>Stock:</strong> {{ $dessert->stock }}</p>

            <p><strong>Available:</strong>
                {{ $dessert->is_available ? 'Yes 🍰' : 'No' }}
            </p>

            <p><strong>Production Date:</strong>
                {{ $dessert->production_date?->format('d/m/Y') }}
            </p>

            <p><strong>Expiry Date:</strong>
                {{ $dessert->expiry_date?->format('d/m/Y') }}
            </p>

            <p><strong>Origin:</strong> {{ $dessert->origin }}</p>

            <p><strong>Description:</strong> {{ $dessert->description }}</p>

            <div>
                <strong>Image:</strong><br>
                {{ $dessert->image }}

            </div>

            <div class="mt-4 flex gap-4">

                <a href="{{ route('dessert.edit',$dessert->id) }}"
                   class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Edit
                </a>

                <a href="{{ route('dessert.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded">
                    Back
                </a>

            </div>

        </div>
    </div>
</x-app-layout>