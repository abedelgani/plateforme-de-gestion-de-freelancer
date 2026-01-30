
<style>
    .contact-card {
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .contact-card h5 {
        margin: 0;
        font-size: 1.2rem;
        color: #333;
    }

    .contact-card a {
        background-color: #007bff;
        color: white;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    .contact-card a:hover {
        background-color: #0056b3;
    }

    .contact-section {
        max-width: 700px;
        margin: 30px auto;
        padding: 20px;
    }

    .contact-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 2rem;
        font-weight: 600;
        color: #333;
    }
</style>

<div class="contact-section">
    <h2 class="contact-title">Contacter un clients</h2>

    @forelse($freelancers as $freelancer)
        <div class="contact-card">
            <h5>{{ $freelancer->nom }} {{ $freelancer->prenom }}</h5>
            <a href="{{ route('messages.show', $freelancer->id) }}">📩 Envoyer un message</a>
        </div>
    @empty
        <p>Aucun enseignant disponible pour le moment.</p>
    @endforelse
</div>

