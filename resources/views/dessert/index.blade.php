<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dessert Management
        </h2>

        <div class="mb-4 text-right">
            <a href="{{ route('dessert.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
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
                        <th class="border px-2 py-2">Size</th>
                        <th class="border px-2 py-2">Calories</th>
                        <th class="border px-2 py-2">Price</th>
                        <th class="border px-2 py-2">Stock</th>
                        <th class="border px-2 py-2">Available</th>
                        <th class="border px-2 py-2">Production</th>
                        <th class="border px-2 py-2">Expiry</th>
                        <th class="border px-2 py-2">Origin</th>
                        <th class="border px-2 py-2">Image</th>
                        <th class="border px-2 py-2">Description</th>
                        <th class="border px-2 py-2">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($dessert as $item)
                    <tr class="hover:bg-gray-50">

                        <td class="border px-2 py-2">{{ $item->id }}</td>

                        <td class="border px-2 py-2">{{ $item->name }}</td>

                        <td class="border px-2 py-2">{{ $item->category }}</td>

                        <td class="border px-2 py-2">{{ $item->flavor }}</td>

                        <td class="border px-2 py-2">{{ $item->size }}</td>

                        <td class="border px-2 py-2">{{ $item->calories }}</td>

                        <td class="border px-2 py-2">
                            {{ number_format($item->price,2) }}
                        </td>

                        <td class="border px-2 py-2">{{ $item->stock }}</td>

                        <td class="border px-2 py-2">
                            {{ $item->is_available ? 'Yes 🍰' : 'No' }}
                        </td>

                        <td class="border px-2 py-2">
                            {{ $item->production_date ? $item->production_date->format('d/m/Y') : '-' }}
                        </td>

                        <td class="border px-2 py-2">
                            {{ $item->expiry_date ? $item->expiry_date->format('d/m/Y') : '-' }}
                        </td>

                        <td class="border px-2 py-2">{{ $item->origin }}</td>

                        <td class="border px-2 py-2">
                            {{ $item->image }}
                        </td>

                        <td class="border px-2 py-2">
                            {{ $item->description }}
                        </td>

                        <td class="border px-2 py-2">
                            <div class="flex flex-col gap-2 items-center">

                                <a href="{{ route('dessert.show',$item->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded text-xs w-20 text-center">
                                    View
                                </a>

                                <a href="{{ route('dessert.edit',$item->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-xs w-20">
                                    Edit
                                </a>

                                <form action="{{ route('dessert.destroy',$item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this dessert?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-xs w-20">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</x-app-layout>