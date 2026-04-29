{{-- Success --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>

        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

{{-- Error --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>

        <i class="fas fa-times-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Warning --}}
@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">
        <button type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>

        <i class="fas fa-exclamation-triangle"></i>
        {{ session('warning') }}
    </div>
@endif

{{-- Info --}}
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">
        <button type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>

        <i class="fas fa-info-circle"></i>
        {{ session('info') }}
    </div>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">

        <button type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>

        <i class="fas fa-times-circle"></i>

        <strong>
            Terdapat kesalahan input:
        </strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>
                    {{ $error }}
                </li>
            @endforeach
        </ul>

    </div>
@endif