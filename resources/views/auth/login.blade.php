@extends('logintheme')

@section('contenu')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12"> <!-- largeur un peu plus large -->


                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- EMAIL -->
                        <div class="form-input mb-3">
                            <label for="email" class="form-label">Email <span class="text-lime-300">*</span></label>
                            <input id="email" type="email" class="form-control shadow-none form-control-lg @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                   placeholder="exemple@email.com">
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- PASSWORD -->
                        <div class="form-input mb-3">
                            <label for="password" class="form-label">Mot de passe <span class="text-lime-300">*</span></label>
                            <input id="password" type="password"
                                   class="form-control shadow-none form-control-lg @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="current-password"
                                   placeholder="********">
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- REMEMBER ME -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                        </div>

                        <!-- BUTTON -->
                        <div class="d-grid mt-3">
                            <button type="submit" class="w-btn-secondary-lg py-3 fs-5">Se connecter</button>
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
