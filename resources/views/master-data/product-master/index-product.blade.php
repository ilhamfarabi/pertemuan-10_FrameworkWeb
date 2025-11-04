<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800"> {{ __('Dashboard') }} </h2>
  </x-slot>
  <div class="container px-6 py-8 mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-bold text-gray-700">Product List</h2>
      <a href="{{ route('product-create') }}">
        <button class="px-5 py-2 text-sm font-semibold text-white bg-green-500 rounded-lg shadow-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400"> + Add Product </button>
      </a>
      <a href="{{ route('product-export-excel') }}">
        <button class="px-5 py-2 text-sm font-semibold text-white bg-green-500 rounded-lg shadow-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400"> Export ke Excel </button>
      </a>
      <a href="{{ route('product-export-pdf') }}">
        <button class="px-5 py-2 text-sm font-semibold text-white bg-red-500 rounded-lg shadow-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400"> Export ke PDF </button>
      </a>
      <a href="{{ route('product-export-jpg') }}">
        <button class="px-5 py-2 text-sm font-semibold text-white bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400"> Export ke JPG </button>
      </a>
    </div> @if (session('success')) <div id="alert-success" class="mb-6 flex items-center justify-between rounded-lg border border-green-400 bg-green-50 p-4 text-green-700 shadow-md animate-fade-in">
      <div class="flex items-center space-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2l4 -4m5 2a9 9 0 1 1-18 0a9 9 0 0 1 18 0z" />
        </svg>
        <span>{{ session('success') }}</span>
      </div>
      <button onclick="document.getElementById('alert-success').remove()" class="text-green-600 hover:text-green-800"> &times; </button>
    </div> @elseif (session('error')) <div id="alert-error" class="mb-6 flex items-center justify-between rounded-lg border border-red-400 bg-red-50 p-4 text-red-700 shadow-md animate-fade-in">
      <div class="flex items-center space-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m-2-2v6m0-10V6m0 12a9 9 0 1 1 0-18a9 9 0 0 1 0 18z" />
        </svg>
        <span>{{ session('error') }}</span>
      </div>
      <button onclick="document.getElementById('alert-error').remove()" class="text-red-600 hover:text-red-800"> &times; </button>
    </div> @endif <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
      <button type="submit" class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500"> Cari </button>
    </form>
    <div class="bg-white rounded-lg shadow-lg p-4">
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
          <thead class="bg-gradient-to-r from-indigo-500 to-blue-500">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'id',
                        'direction' => request('direction') === 'asc' && request('sort') === 'id' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        ID
                        @if (request('sort') === 'id')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'product_name',
                        'direction' => request('direction') === 'asc' && request('sort') === 'product_name' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Product Name
                        @if (request('sort') === 'product_name')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'unit',
                        'direction' => request('direction') === 'asc' && request('sort') === 'unit' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Unit
                        @if (request('sort') === 'unit')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'type',
                        'direction' => request('direction') === 'asc' && request('sort') === 'type' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Type
                        @if (request('sort') === 'type')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'information',
                        'direction' => request('direction') === 'asc' && request('sort') === 'information' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Information
                        @if (request('sort') === 'information')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'qty',
                        'direction' => request('direction') === 'asc' && request('sort') === 'qty' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Qty
                        @if (request('sort') === 'qty')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-left text-sm font-semibold text-white">
                    <a href="{{ route('product-index', array_merge(request()->all(), [
                        'sort' => 'producer',
                        'direction' => request('direction') === 'asc' && request('sort') === 'producer' ? 'desc' : 'asc'
                    ])) }}" class="hover:underline">
                        Producer
                        @if (request('sort') === 'producer')
                            <span>{{ request('direction') === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </a>
                </th>

                <th class="px-4 py-3 text-center text-sm font-semibold text-white">Actions</th>
            </tr>
        </thead>

          <tbody class="divide-y divide-gray-200"> @forelse ($products as $index => $item) <tr class="transition duration-200 ease-in-out hover:bg-gray-50">
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->id }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 border">
                <a href="{{ route('product-detail', $item->id) }}" class="text-blue-600 hover:underline"> {{ $item->product_name }} </a>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->unit }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->type }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->information }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->qty }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 border">{{ $item->producer }}</td>
              <td class="px-4 py-3 text-center border">
                <div class="flex items-center justify-center space-x-3">
                  <a href="{{ route('product-edit', $item->id) }}" class="px-3 py-1 text-sm font-medium text-blue-600 bg-blue-100 rounded hover:bg-blue-200 hover:text-blue-800 transition"> Edit </a>
                  <button type="button" onclick="confirmDelete('{{ route('product-deleted', $item->id) }}')" class="px-3 py-1 text-sm font-medium text-red-600 bg-red-100 rounded hover:bg-red-200 hover:text-red-800 transition"> Delete </button>
                </div>
              </td>
            </tr> @empty <tr>
              <td colspan="8" class="px-4 py-4 text-center text-gray-500"> No products found. </td>
            </tr> @endforelse </tbody>
        </table>
      </div>
      <div class="mt-6 flex justify-center"> {{ $products->appends(['search' => request('search')])->links() }} </div>
    </div>
  </div>
  <style>
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-5px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fade-in {
      animation: fadeIn 0.5s ease-out;
    }

    th a span {
        font-size: 0.8rem;
        margin-left: 4px;
    }
  </style>
  <script>
    function confirmDelete(deleteUrl) {
      if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteUrl;
        let csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        let methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
      }
    }
  </script>
</x-app-layout>
