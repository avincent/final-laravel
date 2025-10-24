@extends('layouts.app')
@section('content')

        <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">➕ Add New Supplier</h1>
                <a href="{{ route('suppliers.create') }}"
                   class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-sm">
                   ← Back to List
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Supplier Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="contact_person" class="block text-sm font-medium mb-1">Contact Person</label>
                    <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person') }}"
                        class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="w-full border rounded p-2 focus:ring focus:ring-blue-200" required>
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="w-full border rounded p-2 focus:ring focus:ring-blue-200">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('suppliers.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Save Supplier
                    </button>
                </div>
            </form>
        </div>

@endsection
