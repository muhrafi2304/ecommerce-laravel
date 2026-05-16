@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<header class="mb-10 flex justify-between items-end flex-wrap gap-4">
    <div>
        <h2 class="font-headline-xl text-headline-xl text-on-surface">Categories</h2>
        <p class="text-on-surface-variant font-body-md mt-2">Manage product categories.</p>
    </div>
    <button onclick="openModal('create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">
        <span class="material-symbols-outlined">add</span>
        Add Category
    </button>
</header>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low/50">
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Name</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Slug</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Products</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
            @forelse($categories ?? [] as $category)
            <tr class="hover:bg-surface-container-low/30 transition-colors">
                <td class="px-8 py-4 font-bold text-on-surface">{{ $category->name }}</td>
                <td class="px-8 py-4 text-on-surface-variant">{{ $category->slug }}</td>
                <td class="px-8 py-4 text-on-surface-variant">{{ $category->products->count() ?? 0 }}</td>
                <td class="px-8 py-4">
                    <div class="flex items-center gap-2">
                        <button onclick="openModal('edit', {{ $category->id }})" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Edit"><span class="material-symbols-outlined text-on-surface-variant">edit</span></button>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure?')">@csrf @method('DELETE') <button type="submit" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Delete"><span class="material-symbols-outlined text-secondary">delete</span></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-8 py-12 text-center text-on-surface-variant">No categories found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="categoryModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-surface-container-lowest rounded-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h3 id="modalTitle" class="font-headline-md text-headline-md text-on-surface">Add Category</h3>
            <button onclick="closeModal()" class="p-2 hover:bg-surface-container-high rounded-lg"><span class="material-symbols-outlined text-on-surface-variant">close</span></button>
        </div>
        <form id="categoryForm" method="POST">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="name" class="block font-label-caps text-label-caps text-on-surface mb-2">Category Name *</label>
                    <input type="text" id="categoryName" name="name" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                </div>
                <div>
                    <label for="slug" class="block font-label-caps text-label-caps text-on-surface mb-2">Slug</label>
                    <input type="text" id="categorySlug" name="slug" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <p class="text-[12px] text-on-surface-variant mt-1">Auto-generated from name if empty</p>
                </div>
            </div>
            <div class="flex justify-end gap-4 mt-8">
                <button type="button" onclick="closeModal()" class="px-6 py-3 border border-outline-variant rounded-lg font-label-caps text-label-caps hover:bg-surface-container-high transition-all">Cancel</button>
                <button type="submit" class="px-6 py-3 bg-primary text-on-primary rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const categories = @json($categories ?? []);

    function openModal(mode, id = null) {
        const modal = document.getElementById('categoryModal');
        const form = document.getElementById('categoryForm');
        const title = document.getElementById('modalTitle');

        if (mode === 'create') {
            title.textContent = 'Add Category';
            form.action = '{{ route("admin.categories.store") }}';
            document.getElementById('categoryName').value = '';
            document.getElementById('categorySlug').value = '';
        } else {
            const category = categories.find(c => c.id === id);
            if (category) {
                title.textContent = 'Edit Category';
                form.action = '/admin/categories/' + id;
                document.getElementById('categoryName').value = category.name;
                document.getElementById('categorySlug').value = category.slug;
            }
        }
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }

    document.getElementById('categoryName').addEventListener('input', function() {
        const slugInput = document.getElementById('categorySlug');
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        }
    });
    document.getElementById('categorySlug').addEventListener('input', function() { this.dataset.manual = 'true'; });
</script>
@endpush