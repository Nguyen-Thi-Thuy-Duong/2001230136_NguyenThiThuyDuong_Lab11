@props(['type' => 'info', 'message' => null])

@if(session('success') || session('error') || $message)
    <div class="alert alert-{{ session('success') ? 'success' : (session('error') ? 'danger' : $type) }} alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') ?? session('error') ?? $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
