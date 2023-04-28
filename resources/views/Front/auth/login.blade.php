<x-layout-front>


    <div class="container py-4 py-lg-5 my-4" style="text-align: left;">
        <div class="mx-auto __max-w-620">
            <div class="card border-0 box-shadow">
                <div class="card-body">
                    <h2 class="h4 mb-1">Sign in</h2>
                    <form class="needs-validation mt-2" autocomplete="off" action="{{ route('front.login.user') }}"
                        method="post" id="form-id">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h5><i class="icon fas fa-ban"></i> Alert!</h5>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="si-email">Email address
                                / Phone</label>
                            <input class="form-control" type="text" name="email" id="si-email"
                                style="text-align: left;" value=""
                                placeholder="Enter email address or phone number" required>
                            <div class="invalid-feedback">Please provide valid email or phone number
                                .
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="si-password">Password</label>
                            <div class="password-toggle">
                                <input class="form-control" name="password" type="password" id="si-password"
                                    style="text-align: left;" required>
                                <label class="password-toggle-btn">
                                    <input class="custom-control-input" type="checkbox"><i
                                        class="czi-eye password-toggle-indicator"></i><span class="sr-only">Show
                                        Password </span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group d-flex flex-wrap justify-content-between">
                            <div class="form-group">
                                <input type="checkbox" class="mr-1" name="remember" id="remember">
                                <label class="" for="remember">Remember me</label>
                            </div>
                            <a class="font-size-sm" href="https://6valley.6amtech.com/customer/auth/recover-password">
                                Forgot password?
                            </a>
                        </div>
                        <div id="recaptcha_element" class="w-100" data-type="image"></div>
                        <br />
                        <button class="btn btn--primary btn-block btn-shadow" type="submit">Sign in</button>
                    </form>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-12 d-flex flex-wrap justify-content-around justify-content-md-between align-items-center __gap-15"
                            style="direction: ltr">
                            <div class="ml-2">
                                <h6 class="m-0">No account Sign up now</h6>
                            </div>
                            <div class="">
                                <a class="btn btn-outline-primary"
                                    href="https://6valley.6amtech.com/customer/auth/sign-up">
                                    <i class="fa fa-user-circle"></i> Sign up
                                </a>
                            </div>
                        </div>
                        <div class="col-sm-6 text-center mt-3">
                            <a class="btn btn-outline-primary w-100"
                                href="https://6valley.6amtech.com/customer/auth/login/google">
                                <i class="czi-google mr-2 ml-n1"></i>Sign in with google
                            </a>
                        </div>
                        <div class="col-sm-6 text-center mt-3">
                            <a class="btn btn-outline-primary w-100"
                                href="https://6valley.6amtech.com/customer/auth/login/facebook">
                                <i class="czi-facebook mr-2 ml-n1"></i>Sign in with facebook
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-layout-front>
