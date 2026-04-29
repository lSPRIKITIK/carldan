@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Edit Product: {{ $product->ProductName }}</h2>

    <form action="{{ route('products.update', $product->ProductID) }}" method="POST" class="flex flex-col gap-4 max-w-md">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="rounded border border-red-300 bg-red-50 px-4 py-3 text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label class="block font-bold mb-1">Product Name:</label>
            <input type="text" name="ProductName" value="{{ old('ProductName', $product->ProductName) }}" required class="w-full border border-gray-300 p-2 rounded">
        </div>

        <div>
            <label class="block font-bold mb-1">Product Type:</label>
            <input type="text" name="ProductType" value="{{ old('ProductType', $product->ProductType) }}" required class="w-full border border-gray-300 p-2 rounded">
        </div>

        <div class="border border-gray-300 p-4 rounded bg-white shadow-sm">
            <label class="block font-bold mb-3">Materials Used:</label>
            
            <div id="materials-container" class="flex flex-col gap-3">
                @if($product->materials->count() > 0)
                    @foreach($product->materials as $prodMat)
                        <div class="material-row flex items-center gap-2">
                            <select name="materials[]" class="w-full border border-gray-300 p-2 rounded" required>
                                <option value="" disabled>Select a material...</option>
                                @foreach($materials as $material)
                                    <option value="{{ $material->Material_ID }}" {{ $material->Material_ID == $prodMat->Material_ID ? 'selected' : '' }}>
                                        {{ $material->MaterialName }} (Stock: {{ $material->Stocks }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="quantities[]" value="{{ $prodMat->pivot->RequiredQuantity }}" placeholder="Qty Needed" min="1" class="border border-gray-300 p-2 rounded w-32" required>
                            <button type="button" class="remove-material bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-3 rounded">X</button>
                        </div>
                    @endforeach
                @else
                    <div class="material-row flex items-center gap-2">
                        <select name="materials[]" class="w-full border border-gray-300 p-2 rounded" required>
                            <option value="" disabled selected>Select a material...</option>
                            @foreach($materials as $material)
                                <option value="{{ $material->Material_ID }}">{{ $material->MaterialName }} (Stock: {{ $material->Stocks }})</option>
                            @endforeach
                        </select>
                        <input type="number" name="quantities[]" placeholder="Qty Needed" min="1" class="border border-gray-300 p-2 rounded w-32" required>
                        <button type="button" class="remove-material bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-3 rounded">X</button>
                    </div>
                @endif
            </div>

            <button type="button" id="add-material-btn" class="mt-4 border border-gray-300 bg-white hover:bg-gray-50 text-gray-800 font-bold py-2 px-4 rounded text-sm transition">
                + Add Another Material
            </button>
        </div>

        <div>
            <label class="block font-bold mb-1">Selling Price (PHP):</label>
            <input type="number" step="0.01" name="Price" value="{{ old('Price', $product->Price) }}" required class="w-full border border-gray-300 p-2 rounded">
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold px-4 py-2 rounded">Update Product</button>
            <a href="{{ route('products.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('materials-container');
            const addBtn = document.getElementById('add-material-btn');

            if (container && addBtn) {
                addBtn.addEventListener('click', function() {
                    const firstRow = container.querySelector('.material-row');
                    const newRow = firstRow.cloneNode(true);
                    
                    newRow.querySelector('select').value = '';
                    newRow.querySelector('input').value = '';
                    
                    container.appendChild(newRow);
                });

                container.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-material')) {
                        const rows = container.querySelectorAll('.material-row');
                        if (rows.length > 1) {
                            e.target.closest('.material-row').remove();
                        } else {
                            alert('A product must contain at least one material.');
                        }
                    }
                });
            }
        });
    </script>
@endsection