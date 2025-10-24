<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Book</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">📚 Create New Book</h1>
            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Back to List
            </a>
        </div>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-500 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('books.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium mb-1">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="w-full border rounded p-2 @error('title') border-red-500 @enderror"
                    required
                >
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full border rounded p-2 @error('description') border-red-500 @enderror"
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="stocks" class="block text-sm font-medium mb-1">Stocks</label>
                    <input
                        type="number"
                        id="stocks"
                        name="stocks"
                        value="{{ old('stocks', 0) }}"
                        class="w-full border rounded p-2 text-center @error('stocks') border-red-500 @enderror"
                        min="0"
                    >
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium mb-1">Amount</label>
                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        value="{{ old('amount', '0.00') }}"
                        step="0.01"
                        class="w-full border rounded p-2 @error('amount') border-red-500 @enderror"
                        min="0"
                    >
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <a
                    href="{{ route('books.index') }}"
                    class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
                >
                    Create Book
                </button>
            </div>
        </form>
    </div>
</body>
</html>
