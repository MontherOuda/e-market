<x-layout-front>


    <div class="container py-4 py-lg-5 my-4 __inline-7" style="text-align: left;">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 box-shadow">
                    <div class="card-body">
                        <h2 class="h4 mb-1">Sign up</h2>
                        <p class="font-size-sm text-muted mb-4">No Account ? Register control your order
                            .</p>


                            @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-ban"></i> Validate Errors!</h5>
                                <ul>
                                    @foreach ($errors->all() as $item)
                                        <li>{{$item}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form class="needs-validation_" id="form-id"
                            action="{{ route('front.register.user')}}" method="post" id="sign-up-form">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="reg-fn">First name</label>
                                        <input class="form-control" value="{{old('first_name') }}" type="text" name="first_name"
                                            style="text-align: left;" required>
                                        <div class="invalid-feedback">Please enter your first name!</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="reg-ln">Last name</label>
                                        <input class="form-control" type="text" value="{{ old('last_name')}}" name="last_name"
                                            style="text-align: left;">
                                        <div class="invalid-feedback">Please enter your last name!</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="reg-email">Email address</label>
                                        <input class="form-control" type="email" value="{{ old('email')}}" name="email"
                                            style="text-align: left;" required>
                                        <div class="invalid-feedback">Please enter valid email address!</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="reg-phone">Phone number
                                            <small class="text-primary">( * Country code is must Like for BD 880
                                                )</small></label>
                                        <input class="form-control" type="number" value="{{ old('phone')}}" name="phone"
                                            style="text-align: left;" required>
                                        <div class="invalid-feedback">Please enter your phone number!</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="si-password">Password</label>
                                        <div class="password-toggle">
                                            <input class="form-control" name="password" type="password" id="si-password"
                                                style="text-align: left;" placeholder="Minimum 8 characters long"
                                                required>
                                            <label class="password-toggle-btn">
                                                <input class="custom-control-input" type="checkbox"><i
                                                    class="czi-eye password-toggle-indicator"></i><span
                                                    class="sr-only">Show Password </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="si-password">Confirm password</label>
                                        <div class="password-toggle">
                                            <input class="form-control" name="password_confirmation" type="password"
                                                style="text-align: left;" placeholder="Minimum 8 characters long"
                                                id="si-password" required>
                                            <label class="password-toggle-btn">
                                                <input class="custom-control-input" type="checkbox"
                                                    style="text-align: left;"><i
                                                    class="czi-eye password-toggle-indicator"></i><span
                                                    class="sr-only">Show Password </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group d-flex flex-wrap justify-content-between">
                                <label class="form-group mb-1 d-flex align-items-center">
                                    <strong>
                                        <input type="checkbox" class="mr-1"   id="inputCheckd">
                                    </strong>
                                    <span class="mb-4px d-block w-0 flex-grow pl-1"> <span>I agree to Your</span> <a
                                            class="font-size-sm" target="_blank"
                                            href="https://6valley.6amtech.com/terms">
                                            Terms and conditions
                                        </a></span>
                                </label>
                            </div>
                            <div id="recaptcha_element" class="w-100" data-type="image"></div>
                            <br />
                            <div class="flex-between row" style="direction: ltr">
                                <div class="mx-1">
                                    <div class="text-right">
                                        <button class="btn btn--primary" id="sign-up" type="submit" >
                                            <i class="czi-user mr-2 ml-n1"></i>
                                            Sign up
                                        </button>
                                    </div>
                                </div>
                                <div class="mx-1">
                                    <a class="btn btn-outline-primary"
                                        href="https://6valley.6amtech.com/customer/auth/login">
                                        <i class="fa fa-sign-in"></i> Sign in
                                    </a>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="row">
                                        <div class="col-sm-6 text-center mt-1">
                                            <a class="btn btn-outline-primary w-100"
                                                href="https://6valley.6amtech.com/customer/auth/login/google">
                                                <i class="czi-google mr-2 ml-n1"></i>
                                                Sign up with google
                                            </a>
                                        </div>
                                        <div class="col-sm-6 text-center mt-1">
                                            <a class="btn btn-outline-primary w-100"
                                                href="https://6valley.6amtech.com/customer/auth/login/facebook">
                                                <i class="czi-facebook mr-2 ml-n1"></i>
                                                Sign up with facebook
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



</x-layout-front>
