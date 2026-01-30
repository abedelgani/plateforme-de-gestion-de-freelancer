
<style>
    .chat-container {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        height: 400px;
        overflow-y: auto;
        background-color: #f9f9f9;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .message {
        margin-bottom: 15px;
        padding: 10px 15px;
        border-radius: 20px;
        max-width: 70%;
        display: inline-block;
        position: relative;
        clear: both;
    }

    .message-left {
        background-color: #ffffff;
        float: left;
        text-align: left;
        border: 1px solid #ddd;
    }

    .message-right {
        background-color: #d1e7dd;
        float: right;
        text-align: right;
        border: 1px solid #bcd0c7;
    }

    .message small {
        display: block;
        font-size: 0.75rem;
        color: #666;
        margin-top: 5px;
    }

    .chat-form textarea {
        resize: none;
        width: 100%;
        height: 100px;
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }

    .chat-form button {
        margin-top: 10px;
        padding: 10px 25px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .chat-form button:hover {
        background-color: #218838;
    }
</style>

<div class="container mt-5">
    @if(session('success'))
    <div style="padding: 10px; background-color: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

    <h3 class="mb-4">💬 Conversation avec <strong>{{ $user->nom }} {{ $user->prenom }}</strong> ({{ $user->role }})</h3>
    <div class="chat-container mb-4">
        @forelse($messages as $msg)
            <div class="message {{ $msg->sender_id == auth()->id() ? 'message-right' : 'message-left' }}">
                <strong>{{ $msg->sender->nom }}:</strong><br>
                {{ $msg->message }}
                <small>{{ $msg->created_at->format('d/m/Y H:i') }}</small>
            </div>
        @empty
            <p class="text-muted">Aucun message pour le moment.</p>
        @endforelse
    </div>

    <form action="{{ route('messages.store') }}" method="POST" class="chat-form">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $user->id }}">
        <textarea name="message" required placeholder="Écris ton message ici..."></textarea>
        <button type="submit">Envoyer</button>
    </form>
</div>


<script>
    let notified = false;

    setInterval(() => {
        fetch("{{ route('messages.check', $user->id) }}")
            .then(res => res.json())
            .then(data => {
                console.log(data);
                if (data.new && !notified) {
                    notified = true;

                    const notif = document.createElement('div');
                    notif.style.position = 'fixed';
                    notif.style.bottom = '20px';
                    notif.style.right = '20px';
                    notif.style.backgroundColor = '#28a745';
                    notif.style.color = 'white';
                    notif.style.padding = '15px';
                    notif.style.borderRadius = '8px';
                    notif.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
                    notif.textContent = '📩 Nouveau message reçu de ' + data.sender + ' à ' + data.created_at;

                    document.body.appendChild(notif);

                    setTimeout(() => {
                        notif.remove();
                        location.reload(); // Recharge la page après notification
                    }, 4000);
                }
            })
            .catch(err => console.error('Erreur AJAX :', err));
    }, 5000); // vérifie toutes les 5 secondes
</script>
