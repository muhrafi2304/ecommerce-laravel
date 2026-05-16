@extends('layouts.admin')

@section('title', 'Brands')

@section('content')
<header class="mb-10 flex justify-between items-end flex-wrap gap-4">
    <div>
        <h2 class="font-headline-xl text-headline-xl text-on-surface">Brands</h2>
        <p class="text-on-surface-variant font-body-md mt-2">Manage sneaker brands.</p>
    </div>
    <button onclick="openModal('create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">
        <span class="material-symbols-outlined">add</span>
        Add Brand
    </button>
</header>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low/50">
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Logo</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Name</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Slug</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Products</th>
                <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
            @forelse($brands ?? [] as $brand)
            <tr class="hover:bg-surface-container-low/30 transition-colors">
                <td class="px-8 py-4">
                    @if($brand->logo)
                    <img src="{{ $brand->logo }}" alt="{{ $brand->name }}" class="w-12 h-12 rounded-lg object-cover">
                    @else
                    <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined text-on-surface-variant">label</span></div>
                    @endif
                </td>
                <td class="px-8 py-4 font-bold text-on-surface">{{ $brand->name }}</td>
                <td class="px-8 py-4 text-on-surface-variant">{{ $brand->slug }}</td>
                <td class="px-8 py-4 text-on-surface-variant">{{ $brand->products->count() ?? 0 }}</td>
                <td class="px-8 py-4">
                    <div class="flex items-center gap-2">
                        <button onclick="openModal('edit', {{ $brand->id }})" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Edit"><span class="material-symbols-outlined text-on-surface-variant">edit</span></button>
                        <form method="POST" action="{{ route('admin.brands.destroy', $brand->id) }}" onsubmit="return confirm('Are you sure?')">@csrf @method('DELETE') <button type="submit" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Delete"><span class="material-symbols-outlined text-secondary">delete</span></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-8 py-12 text-center text-on-surface-variant">No brands found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div id="brandModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-surface-container-lowest rounded-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h3 id="modalTitle" class="font-headline-md text-headline-md text-on-surface">Add Brand</h3>
            <button onclick="closeModal()" class="p-2 hover:bg-surface-container-high rounded-lg"><span class="material-symbols-outlined text-on-surface-variant">close</span></button>
        </div>
        <form id="brandForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="name" class="block font-label-caps text-label-caps text-on-surface mb-2">Brand Name *</label>
                    <input type="text" id="brandName" name="name" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                </div>
                <div>
                    <label for="slug" class="block font-label-caps text-label-caps text-on-surface mb-2">Slug</label>
                    <input type="text" id="brandSlug" name="slug" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <p class="text-[12px] text-on-surface-variant mt-1">Auto-generated from name if empty</p>
                </div>
                <div>
                    <label for="logo" class="block font-label-caps text-label-caps text-on-surface mb-2">Logo</label>
                    <input type="file" id="brandLogo" name="logo" accept="image/*" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-primary file:text-on-primary">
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
    const brands = @json($brands ?? []);

    function openModal(mode, id) {
        const modal = document.getElementById('brandModal');
        const form = document.getElementById('brandForm');
        const title = document.getElementById('modalTitle');

        if (mode === 'create') {
            title.textContent = 'Add Brand';
            form.action = '{{ route("admin.brands.store") }}';
            document.getElementById('brandName').value = '';
            document.getElementById('brandSlug').value = '';
        } else {
            const brand = brands.find(b => b.id === id);
            if (brand) {
                title.textContent = 'Edit Brand';
                form.action = '/admin/brands/' + id;
                document.getElementById('brandName').value = brand.name;
                document.getElementById('brandSlug').value = brand.slug;
            }
        }
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('brandModal').classList.add('hidden');
    }

    document.getElementById('brandName').addEventListener('input', function() {
        const slugInput = document.getElementById('brandSlug');
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        }
    });
    document.getElementById('brandSlug').addEventListener('input', function() { this.dataset.manual = 'true'; });
</script>
@endpush
