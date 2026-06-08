@extends('layouts.app')

@section('title', 'Imreah könyvtára')

@section('content')
<div class="container my-5">

    <h1 class="text-center mb-4 fw-bold">Imreah könyvtára</h1>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- DROPDOWN -->
    <div class="text-center mb-4">
        <div class="dropdown">
            <button class="btn btn-primary btn-lg dropdown-toggle px-4 shadow-sm" data-bs-toggle="dropdown">
                Új 
            </button>
            <ul class="dropdown-menu shadow">
                <li><a class="dropdown-item" onclick="showForm('book')">Könyv</a></li>
                <li><a class="dropdown-item" onclick="showForm('author')">Szerző</a></li>
                <li><a class="dropdown-item" onclick="showForm('publisher')">Kiadó</a></li>
                <li><a class="dropdown-item" onclick="showForm('category')">Kategória</a></li>
            </ul>
        </div>
    </div>

    <!-- FORMS INCLUDED -->
    @include('books.partials.form-book')
    @include('books.partials.form-author')
    @include('books.partials.form-publisher')
    @include('books.partials.form-category')

    <!-- BOOK LIST -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($books as $book)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $book->category_name }}</span>
                        <h5 class="fw-bold">{{ $book->title }}</h5>
                        <p class="text-primary">Írta: {{ $book->author_name }}</p>
                        <p class="small text-muted text-truncate-3">{{ $book->description }}</p>
                    </div>
                    <div class="card-footer d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <small>{{ $book->publisher_name }}</small>
                            <span class="badge bg-success">{{ number_format($book->price, 0, ',', ' ') }} Ft</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Biztosan törlöd a könyvet?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script>
function showForm(type) {
    const forms = ['book', 'author', 'publisher', 'category'];

    forms.forEach(f => {
        const el = document.getElementById('form-' + f);
        if(el) el.classList.add('d-none');
    });

    const targetForm = document.getElementById('form-' + type);
    if(targetForm) targetForm.classList.remove('d-none');
}
</script>
@endpush