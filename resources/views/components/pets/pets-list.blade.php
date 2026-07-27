<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>PETs List</h1>
        </div>
    </div>
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Color</th>
                    <th>Birth Date</th>
                    <th width="220">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($pets as $pet)
                    <tr>

                        <td>{{ $pet->name }}</td>
                        <td>{{ $pet->color }}</td>
                        <td>{{ $pet->birth_date }}</td>
                        <td>
                            <a href="{{ route('pets.show', $pet->id) }}" class="btn btn-sm btn-info text-white">
                                Show
                            </a>

                            <a href="{{ route('pets.edit', $pet) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete the pet: {{ $pet->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
