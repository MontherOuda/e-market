<x-layout-front>
    @if ($errors->any())
    <div class="alert alert-danger">
        Error!
        <ul>
            @foreach($errors->all() as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="__inline-23">

        <div class="container mt-4 rtl" style="text-align: left;">

            <div class="row ">

                <div class="col-lg-9 col-12">
                    <div class="row">
                        <div class="col-lg-5 col-md-4 col-12">
                            <div class="cz-product-gallery">
                                <div class="cz-preview">
                                    <div class="cz-preview-item d-flex align-items-center justify-content-center active">
                                        <img class="cz-image-zoom img-responsive w-100 __max-h-323px"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                            src="{{ $product->image_path }}" data-zoom="{{ $product->image_path }}"
                                            alt="Product image" width="">
                                        <div class="cz-image-zoom-pane"></div>
                                    </div>
                                    @foreach ($product->gallaries as $item)
                                        <div class="cz-preview-item d-flex align-items-center justify-content-center   "
                                            id="image{{ $loop->index }}">
                                            <img class="cz-image-zoom img-responsive w-100 __max-h-323px"
                                                onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                src="{{ $item->image_url }}" data-zoom="{{ $item->image_url }}"
                                                alt="Product image" width="">
                                            <div class="cz-image-zoom-pane"></div>
                                        </div>
                                    @endforeach

                                </div>
                                <div class="cz">
                                    <div class="table-responsive __max-h-515px">
                                        <div class="d-flex">
                                            @foreach ($product->gallaries as $item)
                                                <div class="cz-thumblist">
                                                    <a class="cz-thumblist-item  active d-flex align-items-center justify-content-center"
                                                        id="preview-img{{ $loop->index }}"
                                                        href="#image{{ $loop->index }}">
                                                        <img onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                                            src="{{ $item->image_url }}" alt="Product thumb">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7 col-md-8 col-12 mt-md-0 mt-sm-3" style="direction: ltr">
                            <div class="details __h-100">
                                <span class="mb-2 __inline-24">{{ $product->name }}</span>
                                <div class="d-flex flex-wrap align-items-center mb-2 pro">
                                    <span
                                        class="d-inline-block  align-middle mt-1 mr-md-2 mr-sm-0 pr-2 __color-FE961C">5.00</span>
                                    <div class="star-rating" style="margin-right: 25px;">
                                        <i class="sr-star czi-star-filled active"></i>
                                        <i class="sr-star czi-star-filled active"></i>
                                        <i class="sr-star czi-star-filled active"></i>
                                        <i class="sr-star czi-star-filled active"></i>
                                        <i class="sr-star czi-star-filled active"></i>
                                    </div>
                                    <span
                                        class="font-regular font-for-tab d-inline-block font-size-sm text-body align-middle mt-1 ml-1 mr-md-2 mr-1 pl-md-2 pl-sm-1 pr-md-2 pr-sm-1">3
                                        Reviews</span>
                                    <span class="__inline-25"></span>
                                    <span
                                        class="font-regular font-for-tab d-inline-block font-size-sm text-body align-middle mt-1 ml-1 mr-md-2 mr-1 pl-md-2 pl-sm-1 pr-md-2 pr-sm-1">13
                                        Orders </span>
                                    <span class="__inline-25"> </span>
                                    <span
                                        class="font-regular font-for-tab d-inline-block font-size-sm text-body align-middle mt-1 ml-1 mr-md-2 mr-0 pl-md-2 pl-sm-1 pr-md-2 pr-sm-1 text-capitalize">
                                        0 Wish listed </span>
                                </div>
                                <div class="mb-3">
                                    <span class="h3 font-weight-normal text-accent ">
                                        ${{ $product->price }}
                                    </span>
                                    <span class="ml-2 __text-12px font-regular">
                                        (<span>Tax : </span>
                                        <span id="set-tax-amount"></span>)
                                    </span>
                                </div>
                                <form id="add-to-cart-form" method="post" action="{{ route('front.cart') }}" class="mb-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="position-relative mr-n4 mb-2">
                                        <div class="flex-start">
                                            <div class="product-description-label mt-2 text-body">Color:
                                            </div>
                                            <div>
                                                <ul class="list-inline checkbox-color mb-1 flex-start ml-2"
                                                    style="padding-left: 0;">
                                                    <div>
                                                        <li>
                                                            <input type="radio" id="3-color-9966CC" name="color"
                                                                value="#9966CC" checked>
                                                            <label style="background: #9966CC;" for="3-color-9966CC"
                                                                data-toggle="tooltip"
                                                                onclick="focus_preview_image_by_color('9966CC')">
                                                                <span class="outline"></span></label>
                                                        </li>
                                                    </div>
                                                    <div>
                                                        <li>
                                                            <input type="radio" id="3-color-FAEBD7" name="color"
                                                                value="#FAEBD7">
                                                            <label style="background: #FAEBD7;" for="3-color-FAEBD7"
                                                                data-toggle="tooltip"
                                                                onclick="focus_preview_image_by_color('FAEBD7')">
                                                                <span class="outline"></span></label>
                                                        </li>
                                                    </div>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row flex-start mx-0">
                                        <div class="product-description-label text-body mt-2 pr-2">type
                                            :
                                        </div>
                                        <div>
                                            <ul class="list-inline checkbox-alphanumeric checkbox-alphanumeric--style-1 mb-2 mx-1 flex-start row"
                                                style="padding-left: 0;">
                                                <div>
                                                    <li class="for-mobile-capacity">
                                                        <input type="radio" id="choice_2-a" name="choice_2"
                                                            value="a" checked>
                                                        <label class="__text-12px" for="choice_2-a">a</label>
                                                    </li>
                                                </div>
                                                <div>
                                                    <li class="for-mobile-capacity">
                                                        <input type="radio" id="choice_2-                    \b"
                                                            name="choice_2" value="                    \b">
                                                        <label class="__text-12px"
                                                            for="choice_2-                    \b"> \b</label>
                                                    </li>
                                                </div>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <div class="product-quantity d-flex flex-wrap align-items-center __gap-15">
                                            <div class="d-flex align-items-center">
                                                <div class="product-description-label text-body mt-2">Quantity:
                                                </div>
                                                <div class="d-flex justify-content-center align-items-center __w-160px"
                                                    style="color: #3b71de">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-number __p-10" type="button"
                                                            data-type="minus" data-field="quantity"
                                                            disabled="disabled" style="color: #3b71de">
                                                            -
                                                        </button>
                                                    </span>
                                                    <input type="text" name="quantity"
                                                        class="form-control input-number text-center cart-qty-field __inline-29"
                                                        placeholder="1" value="{{ $product->quantity }}"
                                                        product-type="physical" min="1" max="100">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-number __p-10" type="button"
                                                            product-type="physical" data-type="plus"
                                                            data-field="quantity" style="color: #3b71de">
                                                            +
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div id="chosen_price_div">
                                                <div class="d-flex justify-content-center align-items-center mr-2">
                                                    <div class="product-description-label"><strong>Total
                                                            price</strong> : </div>
                                                    &nbsp; <strong id="chosen_price"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row no-gutters d-none mt-2 flex-start d-flex">
                                        <div class="col-12">
                                        </div>
                                    </div>
                                    <div class="__btn-grp mt-2 mb-3">
                                        <button class="btn btn-secondary element-center __iniline-26 btn-gap-right"
                                                onclick="buy_now()" type="button">
                                                <span class="string-limit">Buy now</span>
                                            </button>
                                        <button type="submit"  class="btn btn--primary element-center btn-gap-right" />
                                            <span class="string-limit">Add to cart</span>
                                        </button>
                                         <button type="button"  
                                                class="btn __text-18px text-danger">
                                                <i class="fa fa-heart-o " aria-hidden="true"></i>
                                                <span class="countWishlist-3">0</span>
                                            </button>
                                    </div>
                                {{-- </form> --}}
                                <div style="text-align:left;" class="sharethis-inline-share-buttons"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mt-4 rtl col-12" style="text-align: left;">
                            <div class="row">
                                <div class="col-12">
                                    <div class=" mt-1">

                                        <ul class="nav nav-tabs d-flex justify-content-center __mt-35" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link __inline-27 active " href="#overview"
                                                    data-toggle="tab" role="tab">
                                                    Overview
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link __inline-27" href="#reviews" data-toggle="tab"
                                                    role="tab">
                                                    Reviews
                                                </a>
                                            </li>
                                        </ul>
                                        <div
                                            class="px-4 pt-lg-3 pb-3 mb-3 mr-0 mr-md-2 bg-white __review-overview __rounded-10">
                                            <div class="tab-content px-lg-3">

                                                <div class="tab-pane fade show active" id="overview"
                                                    role="tabpanel">
                                                    <div class="row pt-2 specification">
                                                        <div class="text-body col-lg-12 col-md-12 overflow-scroll">
                                                            <h2>Product details of Ladies Winter Long Sleeve Open
                                                                Cardian Sweater with Button</h2>
                                                            <ul>
                                                                <li>Brand&nbsp; : J &amp; Z Sourcing</li>
                                                                <li>Material : 100% Acrylic</li>
                                                                <li>Closer : Belt &amp; Button</li>
                                                                <li>Neck : Open Cardigan</li>
                                                                <li>Occasion: Winter</li>
                                                                <li>Wash : Hand Wash</li>
                                                                <li>Measurement : &nbsp;Length- 36&rsquo;&rsquo;
                                                                    &nbsp;Chest -40&rsquo;&rsquo;</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="reviews" role="tabpanel">
                                                    <div class="row pt-2 pb-3">
                                                        <div class="col-lg-4 col-md-5 ">
                                                            <div
                                                                class=" row d-flex justify-content-center align-items-center">
                                                                <div
                                                                    class="col-12 d-flex justify-content-center align-items-center">
                                                                    <h2 class="overall_review mb-2 __inline-28">
                                                                        3
                                                                    </h2>
                                                                </div>
                                                                <div
                                                                    class="d-flex justify-content-center align-items-center star-rating ">
                                                                    <i
                                                                        class="czi-star-filled font-size-sm text-accent mr-1"></i>
                                                                    <i
                                                                        class="czi-star-filled font-size-sm text-accent mr-1"></i>
                                                                    <i
                                                                        class="czi-star-filled font-size-sm text-accent mr-1"></i>
                                                                    <i
                                                                        class="czi-star-filled font-size-sm text-accent mr-1"></i>
                                                                    <i
                                                                        class="czi-star-filled font-size-sm text-accent mr-1"></i>
                                                                </div>
                                                                <div
                                                                    class="col-12 d-flex justify-content-center align-items-center mt-2">
                                                                    <span class="text-center">
                                                                        3 Ratings
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8 col-md-7 pt-sm-3 pt-md-0">
                                                            <div class="d-flex align-items-center mb-2 font-size-sm">
                                                                <div class="__rev-txt"><span
                                                                        class="d-inline-block align-middle text-body">Excellent</span>
                                                                </div>
                                                                <div class="w-0 flex-grow">
                                                                    <div class="progress text-body __h-5px">
                                                                        <div class="progress-bar " role="progressbar"
                                                                            style="background-color: #3b71de !important;width: 100%;"
                                                                            aria-valuenow="60" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1 text-body">
                                                                    <span class=" ml-3 float-right ">
                                                                        3
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex align-items-center mb-2 text-body font-size-sm">
                                                                <div class="__rev-txt"><span
                                                                        class="d-inline-block align-middle ">Good</span>
                                                                </div>
                                                                <div class="w-0 flex-grow">
                                                                    <div class="progress __h-5px">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="background-color: #3b71de !important;width: 0%; background-color: #a7e453;"
                                                                            aria-valuenow="27" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1">
                                                                    <span class="ml-3 float-right">
                                                                        0
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex align-items-center mb-2 text-body font-size-sm">
                                                                <div class="__rev-txt"><span
                                                                        class="d-inline-block align-middle ">Average</span>
                                                                </div>
                                                                <div class="w-0 flex-grow">
                                                                    <div class="progress __h-5px">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="background-color: #3b71de !important;width: 0%; background-color: #ffda75;"
                                                                            aria-valuenow="17" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1">
                                                                    <span class="ml-3 float-right">
                                                                        0
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex align-items-center mb-2 text-body font-size-sm">
                                                                <div class="__rev-txt "><span
                                                                        class="d-inline-block align-middle">Below
                                                                        Average</span>
                                                                </div>
                                                                <div class="w-0 flex-grow">
                                                                    <div class="progress __h-5px">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="background-color: #3b71de !important;width: 0%; background-color: #fea569;"
                                                                            aria-valuenow="9" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1">
                                                                    <span class="ml-3 float-right">
                                                                        0
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex align-items-center text-body font-size-sm">
                                                                <div class="__rev-txt"><span
                                                                        class="d-inline-block align-middle ">Poor</span>
                                                                </div>
                                                                <div class="w-0 flex-grow">
                                                                    <div class="progress __h-5px">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="background-color: #3b71de !important;backbround-color:#3b71de;width: 0%;"
                                                                            aria-valuenow="4" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1">
                                                                    <span class="ml-3 float-right">
                                                                        0
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row pb-4 mb-3">
                                                        <div class="__inline-30">
                                                            <span class="text-capitalize">Product Review</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pb-4">
                                                        <div class="col-12" id="product-review-list">
                                                        </div>
                                                        <div class="col-12">
                                                            <div
                                                                class="card-footer d-flex justify-content-center align-items-center">
                                                                <button class="btn text-white"
                                                                    style="background: #3b71de;"
                                                                    onclick="load_review()">View more</button>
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
                    </div>
                </div>
                <div class="col-lg-3 ">
                    <div class="product-details-shipping-details">
                        <div class="shipping-details-bottom-border">
                            <div class="px-3 py-3">
                                <img class="mr-2 __img-20"
                                    src="https://6valley.6amtech.com/public/assets/front-end/png/Payment.png"
                                    alt="">
                                <span>Safe Payment</span>
                            </div>
                        </div>
                        <div class="shipping-details-bottom-border">
                            <div class="px-3 py-3">
                                <img class="mr-2 __img-20"
                                    src="https://6valley.6amtech.com/public/assets/front-end/png/money.png"
                                    alt="">
                                <span>7 Days Return Policy</span>
                            </div>
                        </div>
                        <div class="shipping-details-bottom-border">
                            <div class="px-3 py-3">
                                <img class="mr-2 __img-20"
                                    src="https://6valley.6amtech.com/public/assets/front-end/png/Genuine.png"
                                    alt="">
                                <span>100% Authentic Products</span>
                            </div>
                        </div>
                    </div>
                    <div class="__inline-31">
                        <div class="row">
                            <div class="col-12 position-relative">
                                <div class="d-flex __seller-author align-items-center">
                                    <div>
                                        <img class="__img-60 img-circle"
                                            src="https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f790349f7.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'"
                                            alt="">
                                    </div>
                                    <div class="ml-2 w-0 flex-grow">
                                        <h6>
                                            Deluxe Online
                                        </h6>
                                        <span>Seller info</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <a href="https://6valley.6amtech.com/customer/auth/login">
                                        <div class="__chat-seller-btn" style="color:#3b71de;">
                                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M12.25 0.875C12.4821 0.875 12.7046 0.967187 12.8687 1.13128C13.0328 1.29538 13.125 1.51794 13.125 1.75V8.75C13.125 8.98206 13.0328 9.20462 12.8687 9.36872C12.7046 9.53281 12.4821 9.625 12.25 9.625H3.86225C3.39816 9.6251 2.95311 9.80954 2.625 10.1378L0.875 11.8878V1.75C0.875 1.51794 0.967187 1.29538 1.13128 1.13128C1.29538 0.967187 1.51794 0.875 1.75 0.875H12.25ZM1.75 0C1.28587 0 0.840752 0.184374 0.512563 0.512563C0.184374 0.840752 0 1.28587 0 1.75L0 12.9439C1.8388e-05 13.0304 0.0257185 13.1151 0.0738476 13.187C0.121977 13.259 0.190371 13.315 0.270374 13.3481C0.350378 13.3812 0.438393 13.3898 0.523282 13.3728C0.60817 13.3558 0.686114 13.314 0.74725 13.2528L3.24362 10.7564C3.40768 10.5923 3.6302 10.5 3.86225 10.5H12.25C12.7141 10.5 13.1592 10.3156 13.4874 9.98744C13.8156 9.65925 14 9.21413 14 8.75V1.75C14 1.28587 13.8156 0.840752 13.4874 0.512563C13.1592 0.184374 12.7141 0 12.25 0L1.75 0Z"
                                                    fill="#3b71de" />
                                                <path
                                                    d="M4.375 5.25C4.375 5.48206 4.28281 5.70462 4.11872 5.86872C3.95462 6.03281 3.73206 6.125 3.5 6.125C3.26794 6.125 3.04538 6.03281 2.88128 5.86872C2.71719 5.70462 2.625 5.48206 2.625 5.25C2.625 5.01794 2.71719 4.79538 2.88128 4.63128C3.04538 4.46719 3.26794 4.375 3.5 4.375C3.73206 4.375 3.95462 4.46719 4.11872 4.63128C4.28281 4.79538 4.375 5.01794 4.375 5.25ZM7.875 5.25C7.875 5.48206 7.78281 5.70462 7.61872 5.86872C7.45462 6.03281 7.23206 6.125 7 6.125C6.76794 6.125 6.54538 6.03281 6.38128 5.86872C6.21719 5.70462 6.125 5.48206 6.125 5.25C6.125 5.01794 6.21719 4.79538 6.38128 4.63128C6.54538 4.46719 6.76794 4.375 7 4.375C7.23206 4.375 7.45462 4.46719 7.61872 4.63128C7.78281 4.79538 7.875 5.01794 7.875 5.25ZM11.375 5.25C11.375 5.48206 11.2828 5.70462 11.1187 5.86872C10.9546 6.03281 10.7321 6.125 10.5 6.125C10.2679 6.125 10.0454 6.03281 9.88128 5.86872C9.71719 5.70462 9.625 5.48206 9.625 5.25C9.625 5.01794 9.71719 4.79538 9.88128 4.63128C10.0454 4.46719 10.2679 4.375 10.5 4.375C10.7321 4.375 10.9546 4.46719 11.1187 4.63128C11.2828 4.79538 11.375 5.01794 11.375 5.25Z"
                                                    fill="#3b71de" />
                                            </svg>
                                            <span>Chat</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 msg-option mt-2" id="msg-option">
                                <form action="">
                                    <input type="text" class="seller_id" hidden seller-id="1">
                                    <textarea shop-id="1" class="chatInputBox form-control" id="chatInputBox" rows="5"> </textarea>
                                    <div class="d-flex mt-2 __gap-15">
                                        <button class="btn btn-secondary text-white d-block w-47"
                                            id="cancelBtn">Cancel
                                        </button>
                                        <button class="btn btn-success text-white d-block w-47"
                                            id="sendBtn">Send</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-12 mt-2">
                                <div class="row d-flex justify-content-between">
                                    <div class="col-6 ">
                                        <div class="d-flex justify-content-center align-items-center rounded __h-79px"
                                            style="background:#3b71de10;">
                                            <div class="text-center">
                                                <span
                                                    style="color: #3b71de;font-weight: 700;
                                                        font-size: 26px;">
                                                    9
                                                </span><br>
                                                <span class="__text-12px">
                                                    Reviews
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex justify-content-center align-items-center rounded __h-79px"
                                            style="background:#3b71de10;">
                                            <div class="text-center">
                                                <span
                                                    style="color: #3b71de;font-weight: 700;
                                                        font-size: 26px;">
                                                    8
                                                </span><br>
                                                <span class="__text-12px">
                                                    Products
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div>
                                    <a href="https://6valley.6amtech.com/shopView/1"
                                        class="w-100 d-block text-center">
                                        <button class="btn w-100 d-block text-center"
                                            style="background: #3b71de;color:#ffffff">
                                            <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                                            Visit Store
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 py-3">
                        <div class="row d-flex justify-content-center">
                            <span class="text-center __text-16px font-bold">
                                More From The Store
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="flash_deal_product rtl" style="cursor: pointer; height:155px; margin-bottom:10px;"
                            onclick="location.href='https://6valley.6amtech.com/product/premium-business-presentation-file-tpQnva'">
                            <div class="d-flex" style="position:absolute;z-index:2;">
                                <span class="for-discoutn-value p-1 pl-2 pr-2" style="border-radius:5px 0px;">
                                    5%
                                    Off
                                </span>
                            </div>
                            <div class=" d-flex" style="">
                                <div class=" d-flex align-items-center justify-content-center"
                                    style="padding-left:14px;padding-top:14px;">
                                    <div class="flash-deals-background-image" style="background: #3b71de10">
                                        <img class="__img-125px"
                                            src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-10-12-63465538d7aaa.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                    </div>
                                </div>
                                <div class=" flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                    <div>
                                        <div>
                                            <span class="flash-product-title">
                                                pdf Book best seller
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
                                            <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                                $450.0
                                            </strike>
                                        </div>
                                        <div class="flash-product-price">
                                            $427.5
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flash_deal_product rtl" style="cursor: pointer; height:155px; margin-bottom:10px;"
                            onclick="location.href='https://6valley.6amtech.com/product/cooking-recipe-books-ctwCkl'">
                            <div class="d-flex" style="position:absolute;z-index:2;">
                                <span class="for-discoutn-value p-1 pl-2 pr-2" style="border-radius:5px 0px;">
                                    5%
                                    Off
                                </span>
                            </div>
                            <div class=" d-flex" style="">
                                <div class=" d-flex align-items-center justify-content-center"
                                    style="padding-left:14px;padding-top:14px;">
                                    <div class="flash-deals-background-image" style="background: #3b71de10">
                                        <img class="__img-125px"
                                            src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-10-12-634655c9e7337.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                    </div>
                                </div>
                                <div class=" flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                    <div>
                                        <div>
                                            <span class="flash-product-title">
                                                Cooking Recipe Books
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
                                            <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                                $500.0
                                            </strike>
                                        </div>
                                        <div class="flash-product-price">
                                            $475.0
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flash_deal_product rtl" style="cursor: pointer; height:155px; margin-bottom:10px;"
                            onclick="location.href='https://6valley.6amtech.com/product/test-20-c1xeH7'">
                            <div class="d-flex" style="position:absolute;z-index:2;">
                                <span class="for-discoutn-value p-1 pl-2 pr-2" style="border-radius:5px 0px;">
                                    10%
                                    Off
                                </span>
                            </div>
                            <div class=" d-flex" style="">
                                <div class=" d-flex align-items-center justify-content-center"
                                    style="padding-left:14px;padding-top:14px;">
                                    <div class="flash-deals-background-image" style="background: #3b71de10">
                                        <img class="__img-125px"
                                            src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-16-625a271b671e8.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                    </div>
                                </div>
                                <div class=" flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                    <div>
                                        <div>
                                            <span class="flash-product-title">
                                                London Beauty Soap Bar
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
                        <div class="flash_deal_product rtl" style="cursor: pointer; height:155px; margin-bottom:10px;"
                            onclick="location.href='https://6valley.6amtech.com/product/test-2-IoKmGU'">
                            <div class="d-flex" style="position:absolute;z-index:2;">
                                <span class="for-discoutn-value p-1 pl-2 pr-2" style="border-radius:5px 0px;">
                                    10%
                                    Off
                                </span>
                            </div>
                            <div class=" d-flex" style="">
                                <div class=" d-flex align-items-center justify-content-center"
                                    style="padding-left:14px;padding-top:14px;">
                                    <div class="flash-deals-background-image" style="background: #3b71de10">
                                        <img class="__img-125px"
                                            src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-62640a15585e7.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                    </div>
                                </div>
                                <div class=" flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                    <div>
                                        <div>
                                            <span class="flash-product-title">
                                                Kids Wood Table and 4 Chair Set, Natural Table, Assorted Color
                                                Chairs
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
                        <div class="flash_deal_product rtl" style="cursor: pointer; height:155px; margin-bottom:10px;"
                            onclick="location.href='https://6valley.6amtech.com/product/test-1-w3PUfR'">
                            <div class="d-flex" style="position:absolute;z-index:2;">
                                <span class="for-discoutn-value p-1 pl-2 pr-2" style="border-radius:5px 0px;">
                                    10%
                                    Off
                                </span>
                            </div>
                            <div class=" d-flex" style="">
                                <div class=" d-flex align-items-center justify-content-center"
                                    style="padding-left:14px;padding-top:14px;">
                                    <div class="flash-deals-background-image" style="background: #3b71de10">
                                        <img class="__img-125px"
                                            src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-23-626362bcdbc49.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'" />
                                    </div>
                                </div>
                                <div class=" flash_deal_product_details pl-3 pr-3 pr-1 d-flex align-items-center">
                                    <div>
                                        <div>
                                            <span class="flash-product-title">
                                                The school of life - emotional baggage tote bag - canvas tote bag
                                                (navy)
                                            </span>
                                        </div>
                                        <div class="flash-product-review">
                                            <i class="sr-star czi-star-filled active"></i>
                                            <i class="sr-star czi-star-filled active"></i>
                                            <i class="sr-star czi-star-filled active"></i>
                                            <i class="sr-star czi-star-filled active"></i>
                                            <i class="sr-star czi-star-filled active"></i>
                                            <label class="badge-style2">
                                                ( 4 )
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
                    </div>
                </div>
            </div>
        </div>

        <div class="container  mb-3 rtl" style="text-align: left;">
            <div class="row flex-between">
                <div class="text-capitalize font-bold __text-30px" style="margin-left: 5px;">
                    <span>Similar products</span>
                </div>
                <div class="view_all d-flex justify-content-center align-items-center">
                    <div>
                        <a class="text-capitalize view-all-text" style="color:#3b71de !important;margin-right: 8px;"
                            href="https://6valley.6amtech.com/products?id=11&amp;data_from=category&amp;page=1">View
                            all
                            <i class="czi-arrow-right ml-1 mr-n1"></i>
                        </a>
                    </div>
                </div>
            </div>


            <div class="row mt-4">
                <div class="col-xl-2 col-sm-3 col-6 mb-4">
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
                                    <a href="https://6valley.6amtech.com/product/test-1-DcD1hE">
                                        <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-04-20-625fe69f72cce.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                    </a>
                                </div>
                            </div>
                            <div class="single-product-details">
                                <div class="text-left pl-3">
                                    <a href="https://6valley.6amtech.com/product/test-1-DcD1hE">
                                        Women&#039;s long-sleeve lig...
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
                                        <strike style="font-size: 12px!important;color: #E96A6A!important;">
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
                                    href="https://6valley.6amtech.com/product/test-1-DcD1hE">
                                    <i class="czi-forward align-middle mr-1"></i>
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-3 col-6 mb-4">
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
                                    <a href="https://6valley.6amtech.com/product/womens-shoes-Cg8NFh">
                                        <img src="https://6valley.6amtech.com/storage/app/public/product/thumbnail/2022-10-12-6346670e3427e.png"
                                            onerror="this.src='https://6valley.6amtech.com/public/assets/front-end/img/image-place-holder.png'">
                                    </a>
                                </div>
                            </div>
                            <div class="single-product-details">
                                <div class="text-left pl-3">
                                    <a href="https://6valley.6amtech.com/product/womens-shoes-Cg8NFh">
                                        women&#039;s shoes
                                    </a>
                                </div>
                                <div class="rating-show justify-content-between text-center">
                                    <span class="d-inline-block font-size-sm text-body">
                                        <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                        <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                        <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                        <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                        <i class="sr-star czi-star" style="color:#fea569 !important"></i>
                                        <label class="badge-style">( 0 )</label>
                                    </span>
                                </div>
                                <div class="justify-content-between text-center">
                                    <div class="product-price text-center">
                                        <strike style="font-size: 12px!important;color: #E96A6A!important;">
                                            $5,000.0
                                        </strike><br>
                                        <span class="text-accent">
                                            $4,500.0
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center quick-view">
                                <a class="btn btn--primary btn-sm"
                                    href="https://6valley.6amtech.com/product/womens-shoes-Cg8NFh">
                                    <i class="czi-forward align-middle mr-1"></i>
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade rtl" id="show-modal-view" tabindex="-1" role="dialog"
            aria-labelledby="show-modal-image" aria-hidden="true" style="text-align: left;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body flex justify-content-center">
                        <button class="btn btn-default __inline-33" style="right: -7px;" data-dismiss="modal">
                            <i class="fa fa-close"></i>
                        </button>
                        <img class="element-center" id="attachment-view" src="">
                    </div>
                </div>
            </div>
        </div>
    </div>



    <style>
        .social-media :hover {
            color: #f58300 !important;
        }

        .start_address_under_line {
            width: 331px;
        }
    </style>





</x-layout-front>
