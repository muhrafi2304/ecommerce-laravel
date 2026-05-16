@extends('layouts.admin')

@section('title', 'Edit Product')

@push('styles')
<style>
    .image-preview { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 8px; }
    .image-preview img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
    .existing-image { position: relative; }
    .existing-image button { position: absolute; top: -8px; right: -8px; }
</style>
@endpush

@section('content')
<header class="mb-10">
    <div class="flex items-center gap-4 mb-4">
        <a href="{{ route('"admin.products.index"') }}" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors"><span class="material-symbols-outlined text-on-surface-variant">arrow_back</span></a>
        <h2 class="font-headline-xl text-headline-xl text-on-surface">Edit Product</h2>
    </div>
    <p class="text-on-surface-variant font-body-md">Update product information.</p>
</header>

<form method="POST" action="{{ route('"admin.products.update"', $product->id ?? old('"id"')) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
    @csrf
    @method('"PUT"')

    <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
        <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Basic Information</h4>
        <div class="space-y-6">
            <div>
                <label for="name" class="block font-label-caps text-label-caps text-on-surface mb-2">Product Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
            </div>
            <div>
                <label for="slug" class="block font-label-caps text-label-caps text-on-surface mb-2">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
            </div>
            <div>
                <label for="sku" class="block font-label-caps text-label-caps text-on-surface mb-2">SKU *</label>
                <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
            </div>
            <div>
                <label for="description" class="block font-label-caps text-label-caps text-on-surface mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors resize-none">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block font-label-caps text-label-caps text-on-surface mb-2">Price *</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" step="0.01" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                </div>
                <div>
                    <label for="stock" class="block font-label-caps text-label-caps text-on-surface mb-2">Stock *</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
        <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Categorization</h4>
        <div class="space-y-6">
            <div>
                <label for="brand_id" class="block font-label-caps text-label-caps text-on-surface mb-2">Brand *</label>
                <select id="brand_id" name="brand_id" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <option value="">Select Brand</option>
                    @foreach($brands ?? [] as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category_id" class="block font-label-caps text-label-caps text-on-surface mb-2">Category *</label>
                <select id="category_id" name="category_id" required class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <option value="">Select Category</option>
                    @foreach($categories ?? [] as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="gender" class="block font-label-caps text-label-caps text-on-surface mb-2">Gender</label>
                <select id="gender" name="gender" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <option value="">Select Gender</option>
                    <option value="men" {{ old('gender', $product->gender ?? '') == 'men' ? 'selected' : '' }}>Men</option>
                    <option value="women" {{ old('gender', $product->gender ?? '') == 'women' ? 'selected' : '' }}>Women</option>
                    <option value="unisex" {{ old('gender', $product->gender ?? '') == 'unisex' ? 'selected' : '' }}>Unisex</option>
                </select>
            </div>
            <div>
                <label for="color" class="block font-label-caps text-label-caps text-on-surface mb-2">Color</label>
                <input type="text" id="color" name="color" value="{{ old('color', $product->color ?? '') }}" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
            </div>
            <div>
                <label for="release_date" class="block font-label-caps text-label-caps text-on-surface mb-2">Release Date</label>
                <input type="date" id="release_date" name="release_date" value="{{ old('release_date', $product->release_date ?? '') }}" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
            </div>
            <div>
                <label for="status" class="block font-label-caps text-label-caps text-on-surface mb-2">Status</label>
                <select id="status" name="status" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                    <option value="active" {{ old('status', $product->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} class="w-5 h-5 rounded border-outline-variant">
                <label for="is_featured" class="font-label-caps text-label-caps text-on-surface">Featured Product</label>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
        <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Product Images</h4>
        @if(isset($product) && $product->thumbnail)
        <div class="mb-6">
            <label class="block font-label-caps text-label-caps text-on-surface mb-2">Current Thumbnail</label>
            <div class="flex items-center gap-4">
                <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-24 h-24 rounded-lg object-cover">
                <span class="text-on-surface-variant text-sm">{{ $product->name }}</span>
            </div>
        </div>
        @endif
        <div class="mb-6">
            <label for="thumbnail" class="block font-label-caps text-label-caps text-on-surface mb-2">Update Thumbnail</label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-primary file:text-on-primary">
        </div>
        @if(isset($product) && $product->images && $product->images->count() > 0)
        <div class="mb-6">
            <label class="block font-label-caps text-label-caps text-on-surface mb-2">Current Images</label>
            <div class="image-preview">
                @foreach($product->images as $image)
                <div class="existing-image">
                    <img src="{{ $image->url }}" alt="Product image" class="rounded-lg">
                    <button type="button" onclick="deleteImage({{ $image->id }})" class="bg-error text-on-error w-6 h-6 rounded-full flex items-center justify-center text-sm"><span class="material-symbols-outlined text-[14px]">close</span></button>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        <div>
            <label for="images" class="block font-label-caps text-label-caps text-on-surface mb-2">Add More Images</label>
            <input type="file" id="images" name="images[]" accept="image/*" multiple class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-surface-container file:text-on-surface">
            <p class="text-[12px] text-on-surface-variant mt-1">Select multiple images (up to 10)</p>
        </div>
    </div>

    <div class="lg:col-span-2 flex justify-end gap-4">
        <a href="{{ route('"'"'admin.products.index'"'"') }}" class="px-6 py-3 border border-outline-variant rounded-lg font-label-caps text-label-caps hover:bg-surface-container-high transition-all">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-primary text-on-primary rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">Update Product</button>
    </div>
</form>
@endsection

@push('"'"'scripts'"'"')
<script>
    document.getElementById('name').addEventListener('"'"'input'"'"', function() {
        const slugInput = document.getElementById('"'"'slug'"'"');
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '"'"'-'"'"').replace(/(^-|-$)/g, '"'"''"'"');
        }
    });
    document.getElementById('"'"'slug'"'"').addEventListener('"'"'input'"'"', function() { this.dataset.manual = '"'"'true'"'"'; });

    function deleteImage(imageId) {
        if (confirm('"'"'Delete this image?'"'"')) {
            fetch('/admin/products/images/' + imageId, {
                method: '"'"'DELETE'"'"',
                headers: { '"'"'X-CSRF-TOKEN'"'"': '"{{ csrf_token() }}"', '"'"'Content-Type'"'"': '"'"'application/json'"'"' }
            }).then(response => { if (response.ok) { location.reload(); } });
        }
    }
</script>
@endpush
