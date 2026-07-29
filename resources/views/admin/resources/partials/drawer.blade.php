@php($editing = filled($resource))
<div id="{{ $drawerId }}" data-admin-drawer class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <button type="button" data-close-drawer class="absolute inset-0 bg-slate-950/55" aria-label="Close drawer"></button>
    <aside class="absolute right-0 top-0 h-full min-w-0 w-full max-w-2xl overflow-x-hidden overflow-y-auto bg-white shadow-2xl">
        <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-4 sm:px-6 sm:py-5">
            <div class="min-w-0"><p class="text-xs font-bold uppercase text-[#B7791F]">Resource manager</p><h2 class="mt-1 font-serif text-xl font-bold sm:text-2xl">{{ $editing ? 'Edit Resource' : 'Create Resource' }}</h2></div>
            <button type="button" data-close-drawer class="h-10 w-10 shrink-0 rounded-full border border-slate-200 text-xl">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.resources.update', $resource) : route('admin.resources.store') }}" class="grid min-w-0 gap-5 p-4 sm:p-6">
            @csrf @if($editing) @method('PATCH') @endif
            @php($categories = array_column(config('legal-resources.categories', []), 'label'))
            @php($currentCategory = old('category', in_array($resource?->category, $categories, true) ? $resource?->category : ($resource ? 'Other' : 'Privacy & Compliance')))
            <label class="grid min-w-0 gap-2 text-sm font-bold">Title<input name="title" data-slug-source="slug-preview-{{ $drawerId }}" required value="{{ old('title', $resource?->title) }}" class="min-w-0 w-full rounded-md border-slate-300"></label>
            <div class="break-words rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-xs text-blue-900">URL slug: <strong class="break-all">/resources/<span id="slug-preview-{{ $drawerId }}">{{ $resource?->slug ?: 'generated-from-title' }}</span></strong> <span class="text-blue-700">— generated automatically</span></div>
            <label class="grid gap-2 text-sm font-bold">Category
                <select name="category" data-category-select="category-other-{{ $drawerId }}" required class="min-w-0 w-full rounded-md border-slate-300">
                    @foreach($categories as $category)<option value="{{ $category }}" @selected($currentCategory === $category)>{{ $category }}</option>@endforeach
                    <option value="Other" @selected($currentCategory === 'Other')>Other…</option>
                </select>
            </label>
            <label id="category-other-{{ $drawerId }}" class="grid gap-2 text-sm font-bold {{ $currentCategory === 'Other' ? '' : 'hidden' }}">Custom category
                <input name="category_other" value="{{ old('category_other', $currentCategory === 'Other' ? $resource?->category : '') }}" class="min-w-0 w-full rounded-md border-slate-300">
            </label>
            <label class="grid min-w-0 gap-2 text-sm font-bold">Summary<textarea name="summary" required rows="3" class="min-w-0 w-full rounded-md border-slate-300">{{ old('summary', $resource?->summary) }}</textarea></label>
            <div class="grid min-w-0 gap-2 text-sm font-bold">Content
                <input type="hidden" id="resource-content-{{ $drawerId }}" name="content" value="{{ old('content', $resource?->content) }}">
                <div class="admin-rich-editor min-w-0 max-w-full font-normal"><div data-quill-editor data-quill-mode="content" data-input="resource-content-{{ $drawerId }}"></div></div>
            </div>
            <label class="grid min-w-0 gap-2 text-sm font-bold">Featured image
                <img data-featured-image-preview src="{{ $resource?->image_url ?: '' }}" alt="Featured image preview" class="mx-auto aspect-square w-full max-w-sm rounded-lg border border-slate-200 bg-[#EEF3FF] p-2 object-contain {{ $resource?->image_url ? '' : 'hidden' }}">
                <input data-featured-image-input type="file" name="image" accept="image/*" class="min-w-0 w-full max-w-full rounded-md border border-slate-300 p-3 font-normal">
            </label>
            <label class="grid gap-2 text-sm font-bold">Document attachment
                <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv" class="min-w-0 w-full max-w-full rounded-md border border-slate-300 bg-white p-3 font-normal">
                <span class="text-xs font-normal text-slate-500">PDF, Word, Excel, PowerPoint, text, or CSV. Maximum 10 MB.</span>
                @if($resource?->attachment_name)<span class="text-xs font-semibold text-[#0F2486]">Current: {{ $resource->attachment_name }} ({{ Number::fileSize($resource->attachment_size) }})</span>@endif
            </label>
            <label class="flex items-center gap-3 rounded-lg bg-slate-50 p-4 text-sm font-bold"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $resource?->is_published)) class="rounded border-slate-300 text-[#0F2486]"> Published</label>
            <button class="rounded-md bg-[#0F2486] px-6 py-4 font-bold text-white">{{ $editing ? 'Save Changes' : 'Create Resource' }}</button>
        </form>
    </aside>
</div>
