
<style>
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

    .student-card {
        background-color: #fefefe;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .student-card h5 {
        margin: 0;
        font-size: 1.1rem;
        color: #444;
    }

    .student-card a {
        background-color: #17a2b8;
        color: white;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    .student-card a:hover {
        background-color: #117a8b;
    }
</style>

<div class="contact-section">
    <h2 class="contact-title">Contacter un étudiant</h2>

    @forelse($clients as $client)
        <div class="student-card">
            <h5>{{ $client->nom }} {{ $client->prenom }}</h5>
            <a href="{{ route('messages.show', $client->id) }}">📩 Envoyer un message</a>
        </div>
    @empty
        <p>Aucun étudiant disponible pour le moment.</p>
    @endforelse
</div>

