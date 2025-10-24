@extends('layouts.app')
@section('content')

            <!-- Mobile Header -->
            <div class="flex items-center justify-between mb-6 md:hidden">
                <h1 class="text-2xl font-bold">📚 Books List</h1>
                <button onclick="toggleSidebar()" class="px-3 py-2 bg-gray-800 text-white rounded">
                    ☰
                </button>
            </div>

            <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">

                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold hidden md:block">📚 Books</h1>
                    <a href="{{ route('books.create') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        ADD NEW BOOK
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-gray-300 text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Title</th>
                            <th class="border p-2">Stocks</th>
                            <th class="border p-2">Amount</th>
                            <th class="border p-2 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $book->id }}</td>
                            <td class="border p-2">{{ $book->title }}</td>
                            <td class="border p-2">{{ $book->stocks }}</td>
                            <td class="border p-2">{{ $book->amount }}</td>
                            <td class="border p-2 text-center flex justify-center gap-2">
                                {{-- Edit Button --}}
                                <button
                                    onclick='openModal(@json($book))'
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                    Edit
                                </button>

                                {{-- Delete Button --}}
                                <form action="{{ route('books.delete', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
       

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-4">Edit Book</h2>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input id="title" name="title" type="text" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="3" class="w-full border rounded p-2"></textarea>
                </div>

                <div class="flex gap-4">
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Stocks</label>
                        <input id="stocks" name="stocks" type="number" class="w-full border rounded p-2">
                    </div>
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Amount</label>
                        <input id="amount" name="amount" type="number" step="0.01" class="w-full border rounded p-2">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Save
                    </button>
                </div>
            </form>
        </div>


    <script>
        const editForm = document.getElementById('editForm');

        function openModal(book) {
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');

            document.getElementById('title').value = book.title ?? '';
            document.getElementById('description').value = book.description ?? '';
            document.getElementById('stocks').value = book.stocks ?? '';
            document.getElementById('amount').value = book.amount ?? '';

            editForm.action = `/books/${book.id}`;
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }
    </script>
@endsection
