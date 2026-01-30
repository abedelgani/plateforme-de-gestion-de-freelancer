
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if($message=Session::get('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Succès !',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@if($message=Session::get('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Erreur !',
        text: '{{ session('error') }}',
        showConfirmButton: false,
        timer: 2500
    });
</script>
@endif
