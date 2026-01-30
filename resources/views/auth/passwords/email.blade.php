@extends('forgetpassword')

@section('contenu')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card-body">

                @if (session('status'))
                    <div class="alert alert-success mb-3">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="form-input mb-3">
                        <label for="email" class="form-label">
                            Email <span class="text-lime-300">*</span>
                        </label>
                        <input id="email" type="email"
                               class="form-control shadow-none form-control-lg @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               required autocomplete="email" autofocus
                               placeholder="exemple@email.com">

                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- BUTTON -->
                    <div class="d-grid mt-3">
                        <button type="submit" class="w-btn-secondary-lg py-3 fs-5">
                            Envoyer le lien de réinitialisation
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
