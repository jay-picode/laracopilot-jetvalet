@extends('layouts.admin')

@section('title', 'Categories - CinemaHub Admin')
@section('page-title', 'Categories Management')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Categories Management</h1>
            <p class="text-gray-600">Organize your movie collection by genres and categories</p>
        </div>
        <div class="mt-4 md:mt-0">
            <button onclick="openAddModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus mr-2"></i>Add Category
            </button>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tag text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $category['name'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $category['movies_count'] }} movies</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $category['status'] === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $category['status'] }}
                </span>
            </div>
            
            <div class="flex items-center justify-between">
                <div class="text-2xl font-bold text-gray-800">{{ $category['movies_count'] }}</div>
                <div class="flex space-x-2">
                    <button onclick="editCategory({{ $category['id'] }}, '{{ $category['name'] }}')" class="text-blue-600 hover:text-blue-800 p-2 rounded-lg hover:bg-blue-50">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteCategory({{ $category['id'] }}, '{{ $category['name'] }}')" class="text-red-600 hover:text-red-800 p-2 rounded-lg hover:bg-red-50">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add/Edit Category Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Add Category</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="categoryForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                <input type="text" id="categoryName" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter category name">
            </div>
            
            <div class="flex space-x-4 pt-4">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let editingCategoryId = null;

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Category';
    document.getElementById('categoryName').value = '';
    editingCategoryId = null;
    document.getElementById('categoryModal').classList.remove('hidden');
}

function editCategory(id, name) {
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('categoryName').value = name;
    editingCategoryId = id;
    document.getElementById('categoryModal').classList.remove('hidden');
}

function deleteCategory(id, name) {
    if (confirm(`Are you sure you want to delete the "${name}" category?`)) {
        // Simulate delete
        alert('Category deleted successfully!');
        location.reload();
    }
}

function closeModal() {
    document.getElementById('categoryModal').classList.add('hidden');
}

document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('categoryName').value;
    
    if (editingCategoryId) {
        alert(`Category "${name}" updated successfully!`);
    } else {
        alert(`Category "${name}" added successfully!`);
    }
    
    closeModal();
    location.reload();
});
</script>
@endsection