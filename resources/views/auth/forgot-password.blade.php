@include('partials.header')
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row w-100 mx-0 justify-content-center">
                <div class="col-md-8 col-lg-4">
                    <div class="auth-form-light text-center p-5">
                        <div class="brand-logo text-center">
                            <img src="{{ asset('purple/src/assets/images/logo/arbe.png') }}" alt="Logo Arbecel"
                                class="d-block mx-auto" style="max-width: 100%;">
                        </div>

                        <h4>Forgot Password?</h4>
                        <h6 class="font-weight-light">Enter your email to receive a reset link</h6>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="pt-3">
                            @csrf
                            <div class="form-group">
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control rounded-input @error('email') is-invalid @enderror"
                                    placeholder="Email" aria-label="Email" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary rounded-input">Send Reset Link</button>
                            </div>
                        </form>

                        <div class="text-center mt-4 font-weight-light">
                            <a href="{{ route('login') }}" class="auth-link text-primary">Back to Login</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.footer')
