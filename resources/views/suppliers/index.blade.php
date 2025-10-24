@extends('layouts.app')
@section('content')

    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">🏢 Suppliers List</h1>

            <a href="{{ route('suppliers.create') }}"
               class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                + Add New Supplier
            </a>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif





    <!-- ✅ Grid container -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($suppliers as $supplier)





 <x-card
    {{-- image="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&h=200&fit=crop"
--}}
     image="{{ asset('assets/nophoto.jpg') }}"
                    :title="$supplier->name"
                    :name="$supplier->contact_person"
                    :email="$supplier->email"
                    :phone="$supplier->phone"
/>


        @empty
            <p class="text-center text-gray-500 col-span-full">No suppliers found.</p>
        @endforelse
    </div>
</div>
</div>


@endsection
