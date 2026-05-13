<div class="top">
    <div class="container">
        <div class="banner-fix-left">
            @foreach($globalBannersLeft ?? [] as $banner)
                <div class="item">
                    <a href="{{ $banner->link ?: '#' }}" target="_blank" rel="nofollow">
                        <img src="{{ asset('storage/' . $banner->image) }}" width="70" height="450" alt="{{ $banner->title }}"/>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="banner-fix-right">
            @foreach($globalBannersRight ?? [] as $banner)
                <div class="item">
                    <a href="{{ $banner->link ?: '#' }}" target="_blank" rel="nofollow">
                        <img src="{{ asset('storage/' . $banner->image) }}" width="70" height="450" alt="{{ $banner->title }}"/>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
