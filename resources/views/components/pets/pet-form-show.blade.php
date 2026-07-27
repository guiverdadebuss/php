<div class="container mt-5" style="max-width: 600px;">
    <div class="row">
        <div class="col-md-12">
            <h1> {{ $pet->name }}</h1>
        </div>
    </div>
    <form method="GET" action="{{ url('pets') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>

            <input disabled
                type="text"
                id="name"
                name="name"
                value="{{  $pet->name  }}"
                placeholder="Type the Pet's name"
                class="form-control @error('name') is-invalid @enderror"
                autocomplete="name"
                aria-describedby="nameHelp"
                required
            >

            <div id="nameHelp" class="form-text text-muted">
                We'll never share your data with anyone else.
            </div>

            @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Color</label>

            <input disabled
                type="text"
                id="color"
                name="color"
                value="{{  $pet->color  }}"
                placeholder="Type the Pet's Color"
                class="form-control @error('color') is-invalid @enderror"
                autocomplete="color"
                required
            >

            @error('color')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label fw-bold">Pet's Birth Date</label>

            <input disabled
                type="date"
                id="birth_date"
                name="birth_date"
                value="{{  $pet->birth_date  }}"
                class="form-control @error('birth_date') is-invalid @enderror"
            >

            @error('birth_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-2 mb-5">Back to List</button>
    </form>
</div>
