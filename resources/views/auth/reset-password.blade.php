@include('partials.header')
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row w-100 mx-0 justify-content-center">
                <div class="col-md-8 col-lg-4">
                    <div class="auth-form-light text-center p-5">
                        <div class="brand-logo">
                            <img src="{{ asset('purple/src/assets/images/logo/arbe.png') }}" style=" height: auto;">
                        </div>
                        <h4>Reset Password</h4>

                        <form method="POST" action="{{ route('password.update') }}" class="pt-3">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="form-group">
                                <input type="email" name="email" value="{{ old('email', $request->email) }}"
                                    class="form-control rounded-input @error('email') is-invalid @enderror"
                                    placeholder="Email" aria-label="Email" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password"
                                    class="form-control rounded-input @error('password') is-invalid @enderror"
                                    placeholder="New Password" aria-label="New Password" autocomplete="new-password"
                                    required>
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password_confirmation" class="form-control rounded-input"
                                    placeholder="Confirm Password" aria-label="Confirm Password"
                                    autocomplete="new-password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.footer')
