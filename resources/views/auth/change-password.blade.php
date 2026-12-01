@include('partials.header')
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row w-100">
                <div class="col-lg-4 mx-auto">
                    <div class="auth-form-light text-center p-5">
                        <div class="brand-logo text-center">
                            <img src="{{ asset('purple/src/assets/images/logo/arbe.png') }}" alt="Logo Arbecel"
                                class="d-block mx-auto" style="max-width: 100%;">
                        </div>

                        <h4>Change Password</h4>
                        <h6 class="font-weight-light">Enter your current and new password</h6>

                        <form method="POST" action="{{ route('user-password.update') }}" class="pt-3">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <input type="password" name="current_password" id="current_password"
                                    placeholder="Current Password"
                                    class="form-control rounded-input @error('current_password', 'updatePassword') is-invalid @enderror"
                                    autocomplete="current-password" required>
                                @error('current_password', 'updatePassword')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" id="password" placeholder="New Password"
                                    class="form-control rounded-input @error('password', 'updatePassword') is-invalid @enderror"
                                    autocomplete="new-password" required>
                                @error('password', 'updatePassword')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    placeholder="Confirm New Password" class="form-control rounded-input"
                                    autocomplete="new-password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary rounded-input">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
</div>

@include('partials.footer')
