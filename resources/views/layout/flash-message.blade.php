<div class="container">
    @if ($message = Session::get('success'))
        <div class="alert alert-success alerty-dismissible fade show" role="alert">
            {{ $message }}
        </div>
    @endif
    @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
                <span>Periksa ulang kesalahan pengisian form</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

        
    @endif
</div>