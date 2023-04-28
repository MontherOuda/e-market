<x-layout-front>


    {{ $header ?? ''}}
    <div class="container pb-5 mb-2 mb-md-4 rtl">
        <div class="row">

            <div class="sidebarR col-lg-3 col-md-3 pr-lg-3 pr-xl-4">

                <div class="__customer-sidebar" id="shop-sidebar">
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/account-oder ">My order</a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/wallet ">My wallet </a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/loyalty ">My loyalty point</a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/track-order ">Track your order</a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/wishlists"> Wish List </a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/chat/seller">Chat with seller</a>
                        </div>
                    </div>
                    <div>
                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/chat/delivery-man">Chat with
                                delivery-man</a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="active-menu" href="https://6valley.6amtech.com/user-account">
                                Profile Info
                            </a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/account-address">Address </a>
                        </div>
                    </div>
                    <div>

                        <div class="widget-title">
                            <a class="" href="https://6valley.6amtech.com/account-tickets">Support Ticket</a>
                        </div>
                    </div>
                </div>
            </div>

 {{$slot}}
        </div>
    </div>


</x-layout-front>
