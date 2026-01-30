@extends('forgetpassword')

@section('contenu')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card-body">

                <p class="mb-4">
                    Veuillez confirmer votre mot de passe avant de continuer.
                </p>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf

                    <!-- PASSWORD -->
                    <div class="form-input mb-3">
                        <label for="password" class="form-label">
                            Mot de passe <span class="text-lime-300">*</span>
                        </label>

                        <input id="password" type="password"
                               class="form-control shadow-none form-control-lg @error('password') is-invalid @enderror"
                               name="password" required autocomplete="current-password"
                               placeholder="********">

                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- BUTTONS -->
                    <div class="d-grid mt-3">
                        <button type="submit" class="w-btn-secondary-lg py-3 fs-5">
                            Confirmer le mot de passe
                        </button>
                    </div>

                    <!-- FORGOT PASSWORD -->
                    @if (Route::has('password.request'))
                        <div class="text-center mt-3">
                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        </div>
                    @endif

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
