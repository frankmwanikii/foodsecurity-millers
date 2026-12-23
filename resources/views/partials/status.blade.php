@if (session('status'))
    <p class="alert" role="status">{{ session('status') }}</p>
@endif

@if ($errors->any())
    <div class="alert" role="alert">
        <p>Please check the form and try again.</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
