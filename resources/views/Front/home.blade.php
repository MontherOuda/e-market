<x-layout-front>

    <section class="bg-transparent mb-3">
        <div class="container">
            <div class="row ">
                <div class="col-12">
                    <div class="row rtl">

                        <div class="col-xl-12 col-md-12 __top-slider-images">
                            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                                        class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                                        aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                                        aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <a href="{{ route('front.products.index') }}">
                                            <img class="d-block w-100 __slide-img"
                                                onerror="this.src='{{ asset('storage/category/person.png') }}'"
                                                src="{{ asset('storage/Gemini_Generated_Image_2corfo2corfo2cor.png') }}"
                                                alt="">
                                        </a>
                                    </div>
                                    <div class="carousel-item">
                                        <a href="{{ route('front.products.index') }}">
                                            <img class="d-block w-100 __slide-img"
                                                onerror="this.src='{{ asset('storage/category/person.png') }}'"
                                                src="{{ asset('storage/Gemini_Generated_Image_65qpj65qpj65qpj6.png') }}"
                                                alt="">
                                        </a>
                                    </div>
                                    <div class="carousel-item">
                                        <a href="{{ route('front.products.index') }}">
                                            <img class="d-block w-100 __slide-img"
                                                onerror="this.src='{{ asset('storage/category/person.png') }}'"
                                                src="{{ asset('storage/Gemini_Generated_Image_7tspds7tspds7tsp.png') }}"
                                                alt="">
                                        </a>
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button"
                                    data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">{{ __('Previous') }}</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button"
                                    data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">{{ __('Next') }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                    <style>
                        /* Full Width Hero Slider */
                        @media(min-width: 1280px) {
                            .__top-slider-images {
                                width: 100% !important;
                                max-width: 100% !important;
                                flex: 0 0 100% !important;
                                padding: 0 15px !important;
                            }
                            .__top-slider-images .carousel {
                                max-width: 100% !important;
                            }
                        }
                        
                        .__top-slider-images {
                            margin-top: 18px;
                            margin-bottom: 26px;
                            display: flex;
                            justify-content: center;
                        }
                        .__top-slider-images .carousel {
                            width: 100%;
                            border-radius: 16px;
                            overflow: hidden;
                            box-shadow: 0 12px 30px rgba(17, 38, 82, 0.08);
                        }
                        .__top-slider-images .__slide-img {
                            height: 420px !important;
                            object-fit: cover !important;
                            object-position: center !important;
                            background: #eef3f9;
                        }
                        @media (max-width: 992px) {
                            .__top-slider-images .__slide-img {
                                height: 320px !important;
                            }
                        }
                        @media (max-width: 576px) {
                            .__top-slider-images {
                                padding: 0 6px;
                            }
                            .__top-slider-images .__slide-img {
                                height: 180px !important;
                            }
                        }

                        /* Premium Carousel Indicators */
                        .carousel-indicators button {
                            width: 8px !important;
                            height: 8px !important;
                            border-radius: 50% !important;
                            background-color: rgba(255, 255, 255, 0.4) !important;
                            border: none !important;
                            transition: all 0.3s ease !important;
                            margin: 0 5px !important;
                        }
                        .carousel-indicators .active {
                            width: 24px !important;
                            border-radius: 4px !important;
                            background-color: #ffffff !important;
                        }

                        /* Floating Navigation Controls */
                        .carousel-control-prev, .carousel-control-next {
                            width: 44px !important;
                            height: 44px !important;
                            top: 50% !important;
                            transform: translateY(-50%) !important;
                            background: rgba(15, 23, 42, 0.35) !important;
                            backdrop-filter: blur(8px) !important;
                            border-radius: 50% !important;
                            opacity: 0 !important;
                            transition: all 0.3s ease !important;
                            border: 1px solid rgba(255, 255, 255, 0.1) !important;
                        }
                        .__top-slider-images:hover .carousel-control-prev,
                        .__top-slider-images:hover .carousel-control-next {
                            opacity: 1 !important;
                        }
                        .carousel-control-prev {
                            left: 20px !important;
                        }
                        .carousel-control-next {
                            right: 20px !important;
                        }
                        .carousel-control-prev:hover, .carousel-control-next:hover {
                            background: var(--primary-clr) !important;
                            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3) !important;
                            opacity: 1 !important;
                        }
                        .carousel-control-prev-icon, .carousel-control-next-icon {
                            width: 16px !important;
                            height: 16px !important;
                        }
                    </style>
                    <script>
                        $(function() {
                            $('.list-group-item').on('click', function() {
                                $('.glyphicon', this)
                                    .toggleClass('glyphicon-chevron-right')
                                    .toggleClass('glyphicon-chevron-down');
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </section>



    <div class="container mb-4">
        <div class="row __inline-62">
            <div class="col-md-12">
                <div class="feature-product-title">
                    {{ __('Featured Products') }}
                </div>
            </div>
            <div class="col-md-12">
                <div class="feature-product">
                    <div class="carousel-wrap p-1">
                        <div class="owl-carousel owl-theme owl-loaded owl-drag" id="featured_products_list">
                            <div class="owl-stage-outer">
                                <div class="owl-stage"
                                    style="transform: translate3d(-1394px, 0px, 0px); transition: all 0s ease 0s; width: 5578px;">
                                    @foreach ($products as $product)
                                        <div class="owl-item cloned" style="width: 212.4px; margin-right: 20px;">
                                            <div>
                                                <div class="product-single-hover">
                                                    <div class="overflow-hidden position-relative">
                                                        <div class="inline_product clickable rtl"
                                                            style="background:#1455ac10;">
                                                            <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                                @php
                                                                    $previousPrice = (float) ($product->previous_price ?? 0);
                                                                    $discountValue = $previousPrice - (float) ($product->price ?? 0);
                                                                    $discountPercentage = $previousPrice > 0
                                                                        ? ($discountValue / $previousPrice) * 100
                                                                        : 0;
                                                                @endphp
                                                                {{ number_format($discountPercentage, 0) }}% {{ __('Off')}}
                                                            </span>
                                                            <a href="{{ route('front.products.show', $product->id) }}">
                                                                <img src="{{ $product->image_path }}"
                                                                    onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                            </a>
                                                        </div>
                                                        <div class="single-product-details">
                                                            <div class="text-left pl-3">
                                                                <a
                                                                    href="{{ route('front.products.show', $product->id) }}">
                                                                    {{ $product->name }}
                                                                </a>
                                                            </div>
                                                            <div
                                                                class="rating-show justify-content-between text-center">
                                                                <span class="d-inline-block font-size-sm text-body">
                                                                    @php
                                                                        $averageRating = number_format($product->averageRating(), 1);
                                                                    @endphp

                                                                    @php
                                                                        $rating = $averageRating;
                                                                        $maxRating = 5;
                                                                    @endphp

                                                                    @for ($i = 1; $i <= $maxRating; $i++)
                                                                        @if ($i <= $rating)
                                                                            <i class="fas fa-star active"
                                                                                style="color: #fea569 !important;"></i>
                                                                        @else
                                                                            <i class="fas fa-star"></i>
                                                                        @endif
                                                                    @endfor
                                                                    <label class="badge-style">(
                                                                        {{ $product->countRatings() }} )</label>
                                                                </span>
                                                            </div>
                                                            <div class="justify-content-between text-center">
                                                                <div class="product-price text-center">
                                                                    <strike
                                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                                        <x-currency :amount="$product->previous_price" />
                                                                    </strike><br>
                                                                    <span class="text-accent">
                                                                        <x-currency :amount="$product->price" />
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="text-center quick-view">
                                                            <a class="btn btn--primary btn-sm"
                                                                href="{{ route('front.products.show', $product->id) }}"
                                                                onclick="quickView('12')">
                                                                <i class="fa-solid fa-eye align-middle mr-1"></i>
                                                                Quick View
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><i
                                        class="czi-arrow-left"></i></button><button type="button" role="presentation"
                                    class="owl-next"><i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                            <div class="owl-dots disabled"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>






    {{-- Categories  --}}
    <div class="container rtl">
        <div class="row">
            <div class="col-md-6">
                <div class="card __shadow h-100">
                    <div class="card-body">
                        <div class="row d-flex justify-content-between">
                            <div class="categories-title">
                                <span class="font-semibold">{{ __('Categories') }}</span>
                            </div>
                            <div class="categories-view-all">
                                <a class="text-capitalize view-all-text"
                                    href="{{ route('front.categories.index') }}">{{ __('View all') }}
                                    <i class="fas fa-arrow-right ml-1 mr-n1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="row mt-3">
                            @foreach ($categories as $category)
                                <div class="text-center __m-5px __cate-item">
                                    <a href="{{ route('front.category.show', $category->id) }}">
                                        <div class="__img">
                                            <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                src="{{ $category->image_path }}" alt="Bags &amp; Shoes">
                                        </div>
                                        <p class="text-center small mt-2"> {{ $category->name }} </p>
                                    </a>
                                </div>
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-2 mt-md-0 seller-card">
                <div class="card __shadow h-100">
                    <div class="card-body">
                        <div class="row d-flex justify-content-between">
                            <div class="seller-list-title">
                                <span class="font-semibold">{{ __('Sellers') }}</span>
                            </div>
                            <div class="seller-list-view-all">
                                <a class="text-capitalize view-all-text"
                                    href="{{ route('front.sellers.index') }}">{{ __('View all') }}
                                    <i class="fas fa-arrow-right ml-1 mr-n1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="row mt-3">
                            @foreach ($stores as $store)
                                <div class="__m-5px __cate-item">
                                    <a href="{{ route('front.sellers.show', $store->id) }}">
                                        <div class="__img circle position-relative">
                                            <img onerror="this.src='{{ asset('storage/category/person.png') }}'"
                                                src="{{ $store->image_path ?? asset('storage/category/person.png') }}">
                                        </div>
                                        <p class="text-center small mt-2">{{ $store->name }}</p>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>






    <div class="container rtl">
        <div class="row g-4 pt-2 mt-0 mb-4 pb-2 __deal-of">
            <div class="col-xl-3 col-md-4">
                @php
                    $dealProduct = $products->first();
                @endphp
                @if($dealProduct)
                <div class="deal_of_the_day h-100 pb-3" style="background: #3b71de; border-radius: 8px;">
                    <div class="d-flex justify-content-center align-items-center __w-70p mx-auto py-3">
                        <h1 class="align-items-center text-white mb-0" style="font-size: 20px;"> {{ __('Deal of the day') }}</h1>
                    </div>
                    <div class="recomanded-product-card mx-3" style="background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <div class="d-flex justify-content-center align-items-center" style="height: 180px; overflow: hidden; background: #fff; padding: 10px;">
                            <img class="img-fluid"
                                src="{{ $dealProduct->image_path }}"
                                onerror="this.src='{{ asset('storage/category/person.png') }}'"
                                style="max-height: 100%; max-width: 100%; object-fit: contain;"
                                alt="{{ $dealProduct->name }}">
                        </div>
                        <div class="p-3" style="border-top: 1px solid #f1f5f9;">
                            <div class="text-left">
                                <div class="rating-show">
                                    <h5 class="font-semibold text-truncate mb-1" style="color: #3b71de;">
                                        <a href="{{ route('front.products.show', $dealProduct->id) }}" style="color: inherit; text-decoration: none;">
                                            {{ $dealProduct->name }}
                                        </a>
                                    </h5>
                                    <span class="d-inline-block font-size-sm text-body">
                                        @php
                                            $rating = $dealProduct->averageRating() ?: 5;
                                            $maxRating = 5;
                                        @endphp
                                        @for ($i = 1; $i <= $maxRating; $i++)
                                            @if ($i <= $rating)
                                                <i class="fas fa-star active" style="color: #fea569 !important;"></i>
                                            @else
                                                <i class="fas fa-star"></i>
                                            @endif
                                        @endfor
                                        <label class="badge-style">({{ $dealProduct->countRatings() }})</label>
                                    </span>
                                </div>
                                <div class="mt-2 d-flex align-items-center">
                                    @if($dealProduct->previous_price)
                                        <strike class="__text-12px __color-E96A6A mr-2">
                                            <x-currency :amount="$dealProduct->previous_price" />
                                        </strike>
                                    @endif
                                    <span class="text-accent __text-22px font-bold">
                                        <x-currency :amount="$dealProduct->price" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="recomanded-buy-button px-3 mt-3">
                        <a href="{{ route('front.products.show', $dealProduct->id) }}" class="buy_btn btn w-100 d-block text-center py-2" style="background-color: #fff; color: #3b71de; font-weight: 700; border-radius: 6px; text-decoration: none; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;">
                            {{ __('Buy now') }}
                        </a>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-xl-9 col-md-8 mt-2">
                <div class="latest-product-margin">
                    <div class="d-flex justify-content-between">
                        <div class="text-center">
                            <span
                                class="for-feature-title __text-22px font-bold text-center">{{ __('Latest Products') }}</span>
                        </div>
                        <div class="mr-1">
                            <a class="text-capitalize view-all-text" href="{{ route('front.products.index') }}">
                                {{ __('View all') }}
                                <i class="fas fa-arrow-right ml-1 mr-n1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row mt-0 g-3">
                        @foreach ($last_products as $product)
                            <div class="col-xl-3 col-sm-4 col-md-6 col-lg-4 col-6">
                                <div>
                                    <div class="product-single-hover">
                                        <x-product-card :product="$product" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container rtl mb-3">
        <div class="row">
            <div class="col-12 pl-0 pr-0">
                <a href="{{ route('front.products.index') }}" class="cursor-pointer d-block" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);">
                    <img class="d-block footer_banner_img __inline-63 w-100"
                        style="height: 250px; object-fit: cover; object-position: center;"
                        onerror="this.src='{{ asset('storage/Gemini_Generated_Image_2corfo2corfo2cor.png') }}'"
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1200&auto=format&fit=crop&q=80">
                </a>
            </div>
        </div>
    </div>





    @foreach ($popular_categories as $key => $popular_category)
        @php
            $hasPopularImage = !empty($popular_category->image_path);
        @endphp
        <section class="container rtl pb-4">

            <div class="__p-20px rounded bg-white">
                <div class="flex-wrap __gap-6px flex-between pl-xl-4">
                    <div class="category-product-view-title">
                        <span class="for-feature-title float-left font-bold __text-20px text-uppercase"
                            style="text-align:left;">
                            {{ $popular_category->name }}
                        </span>
                    </div>
                    <div class="category-product-view-all">
                        <a class="text-capitalize view-all-text "
                            href="{{ route('front.categories.index') }}">{{ __('View all') }}
                            <i class="fas fa-arrow-right ml-1 mr-n1"></i>
                        </a>
                    </div>
                </div>
                <div class="row mt-2 justify-content-between g-3">
                    @if ($hasPopularImage)
                        <div class="col-md-3 col-12">
                            <a href="{{ route('front.category.show', $popular_category->id) }}"
                                class="cursor-pointer d-block h-100 __cate-product-side-img">
                                <img class="h-100"
                                    onerror="this.closest('.col-md-3').remove()"
                                    src="{{ $popular_category->image_path }}">
                            </a>
                        </div>
                    @endif
                    <div class="{{ $hasPopularImage ? 'col-md-9' : 'col-md-12' }} col-12">
                        <div class="row g-2">
                            @foreach ($popular_category->products()->take(4)->get() as $product)
                                <div class="col-md-3 col-sm-4 col-6">
                                    <x-product-card :product="$product" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @if ($key == 1)
            <div class="container rtl py-4 ">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('front.products.index') }}" class="d-block" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                            <img class="footer_banner_img w-100"
                                style="height: 200px; object-fit: cover;"
                                onerror="this.src='{{ asset('storage/Gemini_Generated_Image_65qpj65qpj65qpj6.png') }}'"
                                src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&auto=format&fit=crop&q=80">
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('front.products.index') }}" class="d-block" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                            <img class="footer_banner_img w-100"
                                style="height: 200px; object-fit: cover;"
                                onerror="this.src='{{ asset('storage/Gemini_Generated_Image_7tspds7tspds7tsp.png') }}'"
                                src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80">
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
    <script src="https://6valley.6amtech.com/public/assets/front-end/js/owl.carousel.min.js"></script>

</x-layout-front>
