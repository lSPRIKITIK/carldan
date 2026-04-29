@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Products Inventory</h2>
        <a href="{{ route('products.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add New Product</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <table class="w-full text-left border-collapse border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 text-sm">
                <tr>
                    <th class="p-3 border border-gray-200 font-bold">ID</th>
                    <th class="p-3 border border-gray-200 font-bold">Product Name</th>
                    <th class="p-3 border border-gray-200 font-bold">Type</th>
                    <th class="p-3 border border-gray-200 font-bold">Materials Used</th>
                    <th class="p-3 border border-gray-200 font-bold">Available to Build</th>
                    <th class="p-3 border border-gray-200 font-bold">Price</th>
                    <th class="p-3 border border-gray-200 font-bold">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border border-gray-200 text-gray-600">{{ $product->ProductID }}</td>
                    <td class="p-3 border border-gray-200 font-semibold text-gray-800">{{ $product->ProductName }}</td>
                    <td class="p-3 border border-gray-200 text-gray-600">{{ $product->ProductType }}</td>
                    
                    <td class="p-3 border border-gray-200">
                        @if($product->materials->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($product->materials as $mat)
                                    <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs font-semibold">
                                        {{ $mat->MaterialName }} ({{ $mat->pivot->RequiredQuantity }})
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-400 italic text-xs">No material assigned</span>
                        @endif
                    </td>
                    
                    <td class="p-3 border border-gray-200 text-gray-600">{{ $product->available_stock }}</td>
                    <td class="p-3 border border-gray-200 text-gray-600">PHP {{ number_format($product->Price, 2) }}</td>
                    <td class="p-3 border border-gray-200">
                        <div class="flex gap-3">
                            <a href="{{ route('products.edit', $product->ProductID) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <form action="{{ route('products.destroy', $product->ProductID) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
@endsection
