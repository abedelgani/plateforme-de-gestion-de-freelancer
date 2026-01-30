@extends('forgetpassword')

@section('contenu')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- EMAIL -->
                    <div class="form-input mb-3">
                        <label for="email" class="form-label">Email <span class="text-lime-300">*</span></label>
                        <input id="email" type="email"
                               class="form-control shadow-none form-control-lg @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ $email ?? old('email') }}"
                               required autocomplete="email" autofocus
                               placeholder="exemple@email.com">
                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-input mb-3">
                        <label for="password" class="form-label">Nouveau mot de passe <span class="text-lime-300">*</span></label>
                        <input id="password" type="password"
                               class="form-control shadow-none form-control-lg @error('password') is-invalid @enderror"
                               name="password" required autocomplete="new-password"
                               placeholder="********">
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-input mb-3">
                        <label for="password-confirm" class="form-label">Confirmer le mot de passe <span class="text-lime-300">*</span></label>
                        <input id="password-confirm" type="password"
                               class="form-control shadow-none form-control-lg"
                               name="password_confirmation" required autocomplete="new-password"
                               placeholder="********">
                    </div>

                    <!-- BUTTON -->
                    <div class="d-grid mt-3">
                        <button type="submit" class="w-btn-secondary-lg py-3 fs-5">
                            Réinitialiser le mot de passe
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
