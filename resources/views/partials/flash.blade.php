@if (session('success') || session('error') || $errors->any())
    <div class="toast-container">
        @if (session('success'))
            <div class="toast toast-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="toast toast-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="toast toast-danger">{{ $errors->first() }}</div>
        @endif
    </div>
@endif
