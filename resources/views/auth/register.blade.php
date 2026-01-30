

@extends('registertheme')

@section('contenu')

<div class="container py-5">
    <div class="row justify-content-center">

        <div class="col-12"> <!-- LARGEUR TOTALE -->

            {{--  <div class="card border-0 shadow-lg p-4" style="border-radius: 20px;">  --}}

                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row gy-4">

                        <!-- RÔLE -->
                        <div class="col-md-12">
                            <label class="form-label">Choisir un rôle <span class="text-lime-300">*</span></label>
                            <select class="form-select shadow-none form-control-lg" id="role" name="role" required>
                                <option value="">-- Choisir --</option>
                                <option value="client">Client</option>
                                <option value="freelancer">Freelancer</option>
                            </select>
                        </div>

                        <!-- NOM -->
                        <div class="col-md-6">
                            <label class="form-label">Prénom <span class="text-lime-300">*</span></label>
                            <input type="text" name="nom" class="form-control shadow-none form-control-lg"
                                   placeholder="Prénom" required>
                        </div>

                        <!-- PRÉNOM -->
                        <div class="col-md-6">
                            <label class="form-label">Nom <span class="text-lime-300">*</span></label>
                            <input type="text" name="prenom" class="form-control shadow-none form-control-lg"
                                   placeholder="Nom" required>
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-12">
                            <label class="form-label">Email <span class="text-lime-300">*</span></label>
                            <input type="email" name="email" class="form-control shadow-none form-control-lg"
                                   placeholder="exemple@email.com" required>
                        </div>

                        <!-- MOT DE PASSE -->
                        <div class="col-md-6">
                            <label class="form-label">Mot de passe <span class="text-lime-300">*</span></label>
                            <input type="password" name="password" class="form-control shadow-none form-control-lg"
                                   placeholder="********" required>
                        </div>

                        <!-- CONFIRMATION -->
                        <div class="col-md-12">
                            <label class="form-label">Confirmer le mot de passe <span class="text-lime-300">*</span></label>
                            <input type="password" name="password_confirmation"
                                   class="form-control shadow-none form-control-lg"
                                   placeholder="********" required>
                        </div>

                        <!-- FREELANCER -->
                        <div id="freelancer-form" style="display:none;">
                            <hr>
                            <h4 class="fw-bold mt-3">Informations Freelancer</h4>

                            <div class="col-md-12 mt-3">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control shadow-none form-control-lg">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control shadow-none form-control-lg"
                                          placeholder="Écrivez une courte bio..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Compétences</label>
                                <input type="text" name="competence"
                                       class="form-control shadow-none form-control-lg"
                                       placeholder="Vos compétences">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Expérience</label>
                                <input type="text" name="experience"
                                       class="form-control shadow-none form-control-lg"
                                       placeholder="Années d'expérience">
                            </div>
                        </div>

                        <!-- CLIENT -->
                        <div id="client-form" style="display:none;">
                            <hr>
                            <h4 class="fw-bold mt-3">Informations Client</h4>

                            <div class="col-md-6 mt-3">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="telephone" class="form-control shadow-none form-control-lg"
                                       placeholder="01403817190">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Adresse</label>
                                <input type="text" name="adresse" class="form-control shadow-none form-control-lg"
                                       placeholder="Votre adresse">
                            </div>
                        </div>

                    </div>

                    <div class="d-grid mt-4">
                        <button class="w-btn-secondary-lg py-3 fs-5">Créer un compte</button>
                    </div>

                </form>

            {{--  </div>  --}}
        </div>
    </div>
</div>


<script>
document.getElementById('role').addEventListener('change', function() {
    let role = this.value;

    document.getElementById('freelancer-form').style.display = (role === 'freelancer') ? 'block' : 'none';
    document.getElementById('client-form').style.display = (role === 'client') ? 'block' : 'none';
});
</script>

@endsection
