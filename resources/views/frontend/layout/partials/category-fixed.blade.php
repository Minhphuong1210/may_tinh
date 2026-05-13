<div id="category-fixed">
    @foreach($globalCategories ?? [] as $cat)
    <a href="{{ route('products.category', $cat->slug) }}" id="cat{{ $cat->id }}">
        <i class="fa"></i>
        <span class="title">{{ $cat->name }}</span>
    </a>
    @endforeach
</div>
