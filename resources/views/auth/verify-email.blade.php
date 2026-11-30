@include('partials.header')
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row w-100 mx-0 justify-content-center">
                <div class="col-md-8 col-lg-4">
                    <div class="auth-form-light text-center p-5">

                        {{-- Logo --}}
                        <div class="brand-logo text-center">
                            <img src="{{ asset('purple/src/assets/images/logo/arbe.png') }}" alt="Logo Arbecel"
                                class="d-block mx-auto" style="height: auto; max-width: 100%;">
                        </div>

                        {{-- Pesan sukses --}}
                        @if (session('status') == 'verification-link-sent')
                            <div class="alert alert-success" role="alert">
                                A new email verification link has been emailed to you!
                            </div>
                        @endif

                        <h4>Verify Account!</h4>
                        <h6 class="font-weight-light">Please verify your email address</h6>
                        <p class="fw-bold text-break">{{ auth()->user()->email }}</p>

                        {{-- Form kirim ulang --}}
                        <form action="{{ route('verification.send') }}" method="POST" class="mt-3 d-grid">
                            @csrf
                            <button type="submit"
                                class="btn btn-primary d-flex align-items-center justify-content-center">
                                <i class="mdi mdi-email me-2"></i>
                                Resend Verification Email
                            </button>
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
