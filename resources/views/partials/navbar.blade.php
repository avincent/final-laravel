<!-- Sidebar -->
<aside class="fixed top-0 left-0 h-full bg-gray-800 text-white w-64 flex flex-col z-40">
    <div class="p-6 border-b border-gray-700">
        <h2 class="text-2xl font-bold">📚 Books Inventory</h2>
    </div>
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <a href="{{ route('books.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Books List</a>
        <a href="{{ route('suppliers.index')}}" class="block px-3 py-2 rounded hover:bg-gray-700">View Supplier</a>
        <a href="#" class="block px-3 py-2 rounded hover:bg-gray-700">Settings</a>
    </nav>
    <div class="p-4 border-t border-gray-700">
       <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">
        Logout
    </button>
</form>
    </div>
</aside>
