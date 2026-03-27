@if (session('success'))
    <div class="card" style="border-color:#86efac; margin-bottom:1rem;">
        <strong>Ok:</strong> {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="card" style="border-color:#fca5a5; margin-bottom:1rem;">
        <strong>Revisa estos errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
