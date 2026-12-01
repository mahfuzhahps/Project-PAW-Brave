@if (session('success'))
    <div class="admin-alert admin-alert-success" role="status">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="admin-alert admin-alert-error" role="alert">
        <p>Periksa kembali informasi berikut:</p>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
