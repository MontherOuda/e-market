<x-layout-front>
    <section class="bg-transparent my-4 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col-12">
                    <div class="row rtl">
                        {{-- <div class="col-xl-3 d-none d-xl-block __top-slider-cate">
                            <div></div>
                        </div> --}}
                        <div class="col-xl-12 col-md-12 __top-slider-images"
                            style="margin-top: 3px; padding-left:10px;     flex: 0 0 calc(100%); max-width: calc(100%);">
                            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    <li data-target="#carouselExampleIndicators" data-slide-to="0"
                                        class="active">
                                    </li>
                                    <li data-target="#carouselExampleIndicators" data-slide-to="1"
                                        class="">
                                    </li>
                                </ol>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <a
                                            href="https://6valley.6amtech.com/products?id=26&amp;data_from=category&amp;page=1">
                                            <img class="d-block w-100 __slide-img"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                src="{{ asset('Front/assets/img/4e37d53762f029e522f551a0bc6ec5b3.png') }}"
                                                alt="">
                                        </a>
                                    </div>
                                    <div class="carousel-item ">
                                        <a href="https://6valley.6amtech.com/">
                                            <img class="d-block w-100 __slide-img"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                src="{{ asset('Front/assets/img/d81e265c188300d48c65bd7795bb7766.png') }}"
                                                alt="">
                                        </a>
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button"
                                    data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button"
                                    data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>

                    </div>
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
    {{-- <section class="overflow-hidden">
        <div class="container">
            <div class="flash-deal-view-all-web row d-none d-lg-flex justify-content-end"
                style="margin-right:2px;">
                <a class="text-capitalize view-all-text" href="https://6valley.6amtech.com/flash-deals/4">
                    View all
                    <i class="czi-arrow-right ml-1 mr-n1"></i>
                </a>
            </div>
            <div class="row d-flex flex-row">
                <div class="col-xl-3 col-lg-4 mt-2 countdown-card">
                    <div class="m-2">
                        <div class="flash-deal-text">
                            <span>Flash deal</span>
                        </div>
                        <div class="text-center text-white">
                            <div class="countdown-background">
                                <span class="cz-countdown d-flex justify-content-center align-items-center"
                                    data-countdown="12/08/2023 11:59:00 PM">
                                    <span class="cz-countdown-days">
                                        <span class="cz-countdown-value"></span>
                                        <span>Day</span>
                                    </span>
                                    <span class="cz-countdown-value p-1">:</span>
                                    <span class="cz-countdown-hours">
                                        <span class="cz-countdown-value"></span>
                                        <span>Hrs</span>
                                    </span>
                                    <span class="cz-countdown-value p-1">:</span>
                                    <span class="cz-countdown-minutes">
                                        <span class="cz-countdown-value"></span>
                                        <span>Min</span>
                                    </span>
                                    <span class="cz-countdown-value p-1">:</span>
                                    <span class="cz-countdown-seconds">
                                        <span class="cz-countdown-value"></span>
                                        <span>Sec</span>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flash-deal-view-all-mobile col-lg-12 d-block d-xl-none" style="margin-right:2px;">
                </div>
                <div class="col-xl-9 col-lg-8 pl-md-4">
                    <div class="d-lg-none text-right">
                        <a class="mt-2 text-capitalize view-all-text"
                            href="https://6valley.6amtech.com/flash-deals/4">
                            View all
                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                        </a>
                    </div>
                    <div class="carousel-wrap">
                        <div class="owl-carousel owl-theme mt-2" id="flash-deal-slider">
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-1-DcD1hE'">
                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                    10%
                                    Off
                                </span>
                                <div class=" d-flex">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fe69f72cce.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div
                                        class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Women&#039;s long-sleeve lightweight french terry fleece
                                                    quarter-zip top
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike
                                                    style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-6-Pg6Hpj'">
                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                    10%
                                    Off
                                </span>
                                <div class=" d-flex">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-6263633d3b0a6.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div
                                        class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Exclusive &amp; Fashionable Suit For Men
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike
                                                    style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/demo-product-1-DuHk4E'">
                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                    10%
                                    Off
                                </span>
                                <div class=" d-flex">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-19-625e6fdf2fbb9.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div
                                        class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Fashionable bag for women
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <label class="badge-style2">
                                                    ( 0 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike
                                                    style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $50.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $45.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/subrtex-1-piece-knit-jacquard-spandex-stretch-sofa-milky-0uKU4j'">
                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                    10%
                                    Off
                                </span>
                                <div class=" d-flex">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fe4bc22bd3.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div
                                        class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Hot Selling Sneakers, Sneakers Men Casual Shoes Men Fashion
                                                    Sneakers Fly knit Li
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike
                                                    style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $5,000.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $4,500.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-1-H27JWE'">
                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                    10%
                                    Off
                                </span>
                                <div class=" d-flex">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fea103fa22.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div
                                        class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Latest Cool headphone with Bluetooth version 5.0
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <label class="badge-style2">
                                                    ( 0 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike
                                                    style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    {{-- <section class="container rtl mt-3">

        <div class="section-header">
            <div class="text-black font-bold __text-22px">
                <span> Brands</span>
            </div>
            <div class="__mr-2px">
                <a class="text-capitalize view-all-text" href="https://6valley.6amtech.com/brands">
                    View all
                    <i class="czi-arrow-right ml-1 mr-n1"></i>
                </a>
            </div>
        </div>

        <div class="mt-sm-3 mb-3 brand-slider">
            <div class="owl-carousel owl-theme p-2" id="brands-slider">
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=1&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566afd08cb0.png"
                            alt="Great Hall">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=4&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-16-625a46d2ebbe5.png"
                            alt="Tell us">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=5&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-16-625a46eca6f04.png"
                            alt="Arkohub">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=6&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-16-625a472c9f231.png"
                            alt="Centre Point">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=7&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-16-625a470ab00d1.png"
                            alt="TrueMake">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=8&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-16-625a468e11386.png"
                            alt="The Wall">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=9&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566ad879288.png"
                            alt="Dynamova">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=10&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566ac36e4cd.png"
                            alt="Crave">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=11&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566aaad1d50.png"
                            alt="Framerce">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=12&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566a9764bbf.png"
                            alt="Modentum">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=13&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566a7e9e163.png"
                            alt="Axxelus">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=14&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-04-13-62566a6b87e0f.png"
                            alt="Vivatiqo">
                    </a>
                </div>
                <div class="text-center">
                    <a href="https://6valley.6amtech.com/products?id=17&amp;data_from=brand&amp;page=1"
                        class="__brand-item">
                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/brand/2022-10-12-6346901ec36ab.png"
                            alt="Digital Product House">
                    </a>
                </div>
            </div>
        </div>
    </section> --}}

    <div class="container mb-4">
        <div class="row __inline-62">
            <div class="col-md-12">
                <div class="feature-product-title">
                    Featured Products
                </div>
            </div>
            <div class="col-md-12">
                <div class="feature-product">
                    <div class="carousel-wrap p-1">
                        <div class="owl-carousel owl-theme " id="featured_products_list">

                            @foreach ($products as $product)
                                <div>
                                    <div class="product-single-hover">
                                        <div class="overflow-hidden position-relative">
                                            <div class="inline_product clickable rtl" style="background:#3b71de10;">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                                <a href="https://6valley.6amtech.com/product/test-6-Pg6Hpj">
                                                    <img src="{{ $product->image_path }}"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                            <div class="single-product-details">
                                                <div class="text-left pl-3">
                                                    <a href="{{ route('front.products.show',$product->id ) }}">
                                                        {{ $product->name}}
                                                    </a>
                                                </div>
                                                <div class="rating-show justify-content-between text-center">
                                                    <span class="d-inline-block font-size-sm text-body">
                                                        <i class="sr-star czi-star-filled active"></i>
                                                        <i class="sr-star czi-star-filled active"></i>
                                                        <i class="sr-star czi-star-filled active"></i>
                                                        <i class="sr-star czi-star-filled active"></i>
                                                        <i class="sr-star czi-star-filled active"></i>
                                                        <label class="badge-style">( 1 )</label>
                                                    </span>
                                                </div>
                                                <div class="justify-content-between text-center">
                                                    <div class="product-price text-center">
                                                        <strike
                                                            style="font-size: 12px!important;color: #E96A6A!important;">
                                                            $500.0
                                                        </strike><br>
                                                        <span class="text-accent">
                                                            <x-currency :amount="$product->price" />

                                                         </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center quick-view">
                                                <a class="btn btn--primary btn-sm" href="javascript:"
                                                    onclick="quickView('5')">
                                                    <i class="czi-eye align-middle mr-1"></i>
                                                    Quick View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            @endforeach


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
                                        <span class="font-semibold">Categories</span>
                                    </div>
                                    <div class="categories-view-all">
                                        <a class="text-capitalize view-all-text"
                                            href="https://6valley.6amtech.com/categories">View all
                                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    @foreach ($categories as $category )
                                    <div class="text-center __m-5px __cate-item">
                                        <a
                                            href="{{ route('front.category.show', $category->id )}}">
                                            <div class="__img">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="{{ $category->image_path }}"
                                                    alt="Bags &amp; Shoes">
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
                                        <span class="font-semibold">Sellers</span>
                                    </div>
                                    <div class="seller-list-view-all">
                                        <a class="text-capitalize view-all-text"
                                            href="https://6valley.6amtech.com/sellers">View all
                                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/1">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f790349f7.png">
                                            </div>
                                            <p class="text-center small mt-2">Deluxe Online</p>
                                        </a>
                                    </div>
    
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/2">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f6e190f4c.png">
                                            </div>
                                            <p class="text-center small mt-2">Mart Morning</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/3">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f38e9ce54.png">
                                            </div>
                                            <p class="text-center small mt-2">Wellness Fair</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/10">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-10-12-63463d0b9a0da.png">
                                            </div>
                                            <p class="text-center small mt-2">Digital Seller</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/4">
                                            <div class="__img circle position-relative">
                                                <span class="temporary-closed">
                                                    <small>Closed now</small>
                                                </span>
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f30a58846.png">
                                            </div>
                                            <p class="text-center small mt-2">Bicycle Shop</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/5">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f29f4a3bd.png">
                                            </div>
                                            <p class="text-center small mt-2">KR Fashion</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/6">
                                            <div class="__img circle position-relative">
                                                <span class="temporary-closed">
                                                    <small>Closed now</small>
                                                </span>
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f23c79774.png">
                                            </div>
                                            <p class="text-center small mt-2">Country Fair</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/7">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f1feb5be0.png">
                                            </div>
                                            <p class="text-center small mt-2">Morning Mart</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/8">
                                            <div class="__img circle position-relative">
                                                <span class="temporary-closed">
                                                    <small>Closed now</small>
                                                </span>
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f140b5c50.png">
                                            </div>
                                            <p class="text-center small mt-2">Royal Crown</p>
                                        </a>
                                    </div>
                                    <div class="__m-5px __cate-item">
                                        <a href="https://6valley.6amtech.com/shopView/9">
                                            <div class="__img circle position-relative">
                                                <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                    src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-23-626405e4d6205.png">
                                            </div>
                                            <p class="text-center small mt-2">Super Store On...</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        {{-- <section class="featured_deal rtl">
            <div class="container">
                <div class="row __featured-deal-wrap" style="background: #3b71de;">
                    <div class="col-12 pb-2">
                        <div class="text-right mr-lg-3">
                            <a class="text-capitalize text-white"
                                href="https://6valley.6amtech.com/products?data_from=featured_deal">
                                View all
                                <i class="czi-arrow-right ml-1 text-white"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <div class="m-lg-4 mb-4">
                            <span class="featured_deal_title __pt-12">Featured deal</span>
                            <br>
                            <span class="text-white text-left">See the latest deals and exciting new offers !</span>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8 d-flex align-items-center justify-content-center pr-md-4">
                        <div class="owl-carousel owl-theme" id="web-feature-deal-slider">
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-1-DcD1hE'">
                                <div class="d-flex" style="top:0;position:absolute;">
                                    <span class="for-discoutn-value p-1 pl-2 pr-2"
                                        style="border-radius:5px 0px;background:#FF5555 !important;">
                                        10%
                                        Off
                                    </span>
                                </div>
                                <div class=" d-flex" style="">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fe69f72cce.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Women&#039;s long-sleeve lightweight french terry fleece quarter-zip
                                                    top
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-6-Pg6Hpj'">
                                <div class="d-flex" style="top:0;position:absolute;">
                                    <span class="for-discoutn-value p-1 pl-2 pr-2"
                                        style="border-radius:5px 0px;background:#FF5555 !important;">
                                        10%
                                        Off
                                    </span>
                                </div>
                                <div class=" d-flex" style="">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-6263633d3b0a6.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Exclusive &amp; Fashionable Suit For Men
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-3-ibgkHB'">
                                <div class=" d-flex" style="">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-62636369a0855.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Ladies Winter Long Sleeve Sweater
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <label class="badge-style2">
                                                    ( 3 )
                                                </label>
                                            </div>
                                            <div>
                                            </div>
                                            <div class="flash-product-price">
                                                $5,000.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/product-1-9x9CNa'">
                                <div class="d-flex" style="top:0;position:absolute;">
                                    <span class="for-discoutn-value p-1 pl-2 pr-2"
                                        style="border-radius:5px 0px;background:#FF5555 !important;">
                                        10%
                                        Off
                                    </span>
                                </div>
                                <div class=" d-flex" style="">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625f76257cdf2.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Classic Sneakers For Men
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star-filled active"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <label class="badge-style2">
                                                    ( 1 )
                                                </label>
                                            </div>
                                            <div>
                                                <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                                    $500.0
                                                </strike>
                                            </div>
                                            <div class="flash-product-price">
                                                $450.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flash_deal_product rtl"
                                onclick="location.href='https://6valley.6amtech.com/product/test-7-3spYrs'">
                                <div class=" d-flex" style="">
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="padding-left:12px;padding-top:12px;">
                                        <div class="flash-deals-background-image">
                                            <img class="__img-125px"
                                                src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-16-625a26a3dfe7b.png"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                        </div>
                                    </div>
                                    <div class="flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                        <div>
                                            <div>
                                                <span class="flash-product-title">
                                                    Sneakers man new design fabrics shoes with high lace up design and
                                                    rubber materi
                                                </span>
                                            </div>
                                            <div class="flash-product-review">
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                                <label class="badge-style2">
                                                    ( 0 )
                                                </label>
                                            </div>
                                            <div>
                                            </div>
                                            <div class="flash-product-price">
                                                $500.0
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <div class="container rtl">
            <div class="row g-4 pt-2 mt-0 mb-4 pb-2 __deal-of">
                <div class="col-xl-3 col-md-4">
                    <div class="deal_of_the_day h-100" style="background: #3b71de">
                        <div class="d-flex justify-content-center align-items-center __w-70p mx-auto">
                            <h1 class="align-items-center text-white"> Deal of the day</h1>
                        </div>
                        <div class="recomanded-product-card">
                            <div class="d-flex justify-content-center align-items-center __pt-20 __m-20-r">
                                <img class="__rounded-top"
                                    src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-19-625e6fb8d4217.png"
                                    onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                    alt="">
                            </div>
                            <div class="__i-1">
                                <div class="text-left __p-20px">
                                    <div class="rating-show">
                                        <h5 class="font-semibold" style="color: #3b71de">
                                            Artificial Leather Shoes for M...
                                        </h5>
                                        <span class="d-inline-block font-size-sm text-body">
                                            <i class="p-0 sr-star czi-star __color-fea569"></i>
                                            <i class="p-0 sr-star czi-star __color-fea569"></i>
                                            <i class="p-0 sr-star czi-star __color-fea569"></i>
                                            <i class="p-0 sr-star czi-star __color-fea569"></i>
                                            <i class="p-0 sr-star czi-star __color-fea569"></i>
                                            <label class="badge-style">( 0 )</label>
                                        </span>
                                    </div>
                                    <div class="">
                                        <strike class="__text-12px __color-E96A6A __pl-2">
                                            $55.0
                                        </strike>
                                        <span class="text-accent __text-22px __m-10px">
                                            $49.5
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="recomanded-buy-button">
                            <button class="buy_btn" style="color:#3b71de"
                                onclick="location.href='https://6valley.6amtech.com/product/demo-product-23-iLZaLC'">Buy
                                now
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-md-8 mt-2">
                    <div class="latest-product-margin">
                        <div class="d-flex justify-content-between">
                            <div class="text-center">
                                <span class="for-feature-title __text-22px font-bold text-center">Latest
                                    Products</span>
                            </div>
                            <div class="mr-1">
                                <a class="text-capitalize view-all-text"
                                    href="https://6valley.6amtech.com/products?data_from=latest">
                                    View all
                                    <i class="czi-arrow-right ml-1 mr-n1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="row mt-0 g-3">
                            @foreach ($last_products as $product)
                                <div class="col-xl-3 col-sm-4 col-md-6 col-lg-4 col-6">
                                    <div>
                                        <div class="product-single-hover">
                                            <div class="overflow-hidden position-relative">
                                                <div class=" inline_product clickable d-flex justify-content-center"
                                                    style="background:#3b71de10;">
                                                    <div class="d-flex">
                                                        <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                            10%
                                                            Off
                                                        </span>
                                                    </div>
                                                    <div class="d-flex d-block">
                                                        <a
                                                            href="https://6valley.6amtech.com/product/comic-book-pdf-VZQshl">
                                                            <img src="{{ $product->image_path }}"
                                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="single-product-details">
                                                    <div class="text-left pl-3">
                                                        <a
                                                            href="{{ $product->permalink }}">
                                                            {{ $product->name }}
                                                        </a>
                                                    </div>
                                                    <div class="rating-show justify-content-between text-center">
                                                        <span class="d-inline-block font-size-sm text-body">
                                                            <i class="sr-star czi-star"
                                                                style="color:#fea569 !important"></i>
                                                            <i class="sr-star czi-star"
                                                                style="color:#fea569 !important"></i>
                                                            <i class="sr-star czi-star"
                                                                style="color:#fea569 !important"></i>
                                                            <i class="sr-star czi-star"
                                                                style="color:#fea569 !important"></i>
                                                            <i class="sr-star czi-star"
                                                                style="color:#fea569 !important"></i>
                                                            <label class="badge-style">( 0 )</label>
                                                        </span>
                                                    </div>
                                                    <div class="justify-content-between text-center">
                                                        <div class="product-price text-center">
                                                            <strike
                                                                style="font-size: 12px!important;color: #E96A6A!important;">
                                                                $500.0
                                                            </strike><br>
                                                            <span class="text-accent">
                                                                <x-currency :amount="$product->price" />
                                                             </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-center quick-view">
                                                    <a class="btn btn--primary btn-sm"
                                                        style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                        href="javascript:" onclick="quickView('54')">
                                                        <i class="czi-eye align-middle mr-1"></i>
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
                </div>
            </div>
        </div>

        {{-- <div class="container rtl mb-3">
            <div class="row">
                <div class="col-12 pl-0 pr-0">
                    <a href="https://6valley.6amtech.com/products?id=26&amp;data_from=category&amp;page=1"
                        class="cursor-pointer">
                        <img class="d-block footer_banner_img __inline-63"
                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                            src="https://6valley.6amtech.com/storage/app/public/banner/2022-04-21-6260beb0ca1f0.png">
                    </a>
                </div>
            </div>
        </div> --}}

        <section class="container rtl pb-4">

            <div class="__p-20px rounded bg-white">
                <div class="flex-wrap __gap-6px flex-between pl-xl-4">
                    <div class="category-product-view-title">
                        <span class="for-feature-title float-left font-bold __text-20px text-uppercase"
                            style="text-align:left;">
                            Bags &amp; Shoes
                        </span>
                    </div>
                    <div class="category-product-view-all">
                        <a class="text-capitalize view-all-text "
                            href="https://6valley.6amtech.com/products?id=27&amp;data_from=category&amp;page=1">View
                            all
                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                        </a>
                    </div>
                </div>
                <div class="row mt-2 justify-content-between g-3">
                    <div class="col-md-3 col-12">
                        <a href="https://6valley.6amtech.com/products?id=27&amp;data_from=category&amp;page=1"
                            class="cursor-pointer d-block h-100 __cate-product-side-img">
                            <img class="h-100"
                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                src="https://6valley.6amtech.com/storage/app/public/category/2022-04-13-62566cf5b061b.png">
                        </a>
                    </div>
                    <div class="col-md-9 col-12 ">
                        <div class="row g-2">
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    5%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/new-fashionable-box-balance-heel-shoes-RUFlJJ"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-10-12-63464b2f0be6a.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/new-fashionable-box-balance-heel-shoes-RUFlJJ"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    New Fashionable Bo...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $3,000.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $2,850.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('38')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/product-1-9x9CNa"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625f76257cdf2.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/product-1-9x9CNa"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Classic Sneakers F...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 1 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $500.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $450.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('8')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/demo-product-1-DuHk4E"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-19-625e6fdf2fbb9.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/demo-product-1-DuHk4E"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Fashionable bag fo...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $50.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $45.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('23')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/test-10-LQArPe"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-13-62566e1a35a9c.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/test-10-LQArPe"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Progress lighting...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $500.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $450.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('7')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="container rtl pb-4">

            <div class="__p-20px rounded bg-white">
                <div class="flex-wrap __gap-6px flex-between pl-xl-4">
                    <div class="category-product-view-title">
                        <span class="for-feature-title float-left font-bold __text-20px text-uppercase"
                            style="text-align:left;">
                            Phones &amp; Telecom
                        </span>
                    </div>
                    <div class="category-product-view-all">
                        <a class="text-capitalize view-all-text "
                            href="https://6valley.6amtech.com/products?id=26&amp;data_from=category&amp;page=1">View
                            all
                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                        </a>
                    </div>
                </div>
                <div class="row mt-2 justify-content-between g-3">
                    <div class="col-md-3 col-12">
                        <a href="https://6valley.6amtech.com/products?id=26&amp;data_from=category&amp;page=1"
                            class="cursor-pointer d-block h-100 __cate-product-side-img">
                            <img class="h-100"
                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                src="https://6valley.6amtech.com/storage/app/public/category/2022-04-13-62566d207d809.png">
                        </a>
                    </div>
                    <div class="col-md-9 col-12 ">
                        <div class="row g-2">
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/product-123-6fJ1ft"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fe97736a17.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/product-123-6fJ1ft"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Simple Mobile Carr...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <i class="sr-star czi-star-filled active"></i>
                                                    <label class="badge-style">( 2 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $500.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $450.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('17')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/test-2-IoKmGU"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-62640a15585e7.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/test-2-IoKmGU"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Kids Wood Table an...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $500.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $450.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('13')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/demo-product-22-683ZUQ"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-19-625e6f7c06567.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/demo-product-22-683ZUQ"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Demo Product 22
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $55.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $49.5
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('21')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="product-single-hover">
                                    <div class="overflow-hidden position-relative">
                                        <div class=" inline_product clickable d-flex justify-content-center"
                                            style="background:#3b71de10;">
                                            <div class="d-flex">
                                                <span class="for-discoutn-value p-1 pl-2 pr-2">
                                                    10%
                                                    Off
                                                </span>
                                            </div>
                                            <div class="d-flex d-block">
                                                <a href="https://6valley.6amtech.com/product/test-1-H27JWE"
                                                    class="d-block">
                                                    <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fea103fa22.png"
                                                        onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-product-details">
                                            <div class="text-center">
                                                <a href="https://6valley.6amtech.com/product/test-1-H27JWE"
                                                    style="font-weight: 400;
                    font-size: 13px; ">
                                                    Latest Cool headph...
                                                </a>
                                            </div>
                                            <div class="rating-show justify-content-between text-center">
                                                <span class="d-inline-block font-size-sm text-body"
                                                    style="font-weight: 400;
                font-size: 10px;">
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <i class="sr-star czi-star"
                                                        style="color:#fea569 !important"></i>
                                                    <label class="badge-style">( 0 )</label>
                                                </span>
                                            </div>
                                            <div class="justify-content-between text-center">
                                                <div class="product-price text-center"
                                                    style="font-weight: 400;
                font-size: 12px;">
                                                    <strike
                                                        style="font-size: 12px!important;color: #E96A6A!important;">
                                                        $500.0
                                                    </strike><br>
                                                    <span class="text-accent">
                                                        $450.0
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center quick-view">
                                            <a class="btn btn--primary btn-sm"
                                                style="margin-top:0px;padding-top:5px;padding-bottom:5px;padding-left:10px;padding-right:10px;"
                                                href="javascript:" onclick="quickView('15')">
                                                <i class="czi-eye align-middle mr-1"></i>
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

</x-layout-front>
 