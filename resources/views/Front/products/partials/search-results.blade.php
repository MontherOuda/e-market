@if (empty($products) || count($products) === 0)
    <div class="text-center text-muted py-3">{{ __('No items found') }}</div>
@else
    <ul class="list-unstyled mb-0">
        @foreach ($products as $product)
            @if (!$product)
                @continue
            @endif
            <li class="d-flex align-items-center py-2 border-bottom">
                <a href="{{ route('front.products.show', $product->id) }}" class="d-flex align-items-center w-100">
                    <img src="{{ $product->image_path ?? asset('Admin/assets/media/svg/files/blank-image.svg') }}"
                        alt="{{ $product->name ?? '' }}" class="rounded"
                        style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                    <span class="text-dark">{{ $product->name ?? '' }}</span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
