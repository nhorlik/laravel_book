<div id="form-book" class="form-box mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-bold py-3">{{ isset($book) ? 'Könyv szerkesztése' : 'Új könyv' }}</div>
        <div class="card-body">
            <form action="{{ isset($book) ? route('books.update', $book->id) : route('books.store') }}" method="POST">
                @csrf
                @if(isset($book))
                    @method('PUT')
                @endif
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="title" class="form-control" placeholder="Cím" required value="{{ old('title', $book->title ?? '') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="isbn" class="form-control" placeholder="ISBN" required value="{{ old('isbn', $book->isbn ?? '') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="price" class="form-control" placeholder="Ár" required value="{{ old('price', $book->price ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="author_id" class="form-select" required>
                            <option disabled {{ isset($book) ? '' : 'selected' }}>Szerző</option>
                            @foreach($authors as $a)
                                <option value="{{ $a->id }}" @selected(old('author_id', $book->author_id ?? '') == $a->id)>{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="category_id" class="form-select" required>
                            <option disabled {{ isset($book) ? '' : 'selected' }}>Kategória</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $book->category_id ?? '') == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="publisher_id" class="form-select" required>
                            <option disabled {{ isset($book) ? '' : 'selected' }}>Kiadó</option>
                            @foreach($publishers as $p)
                                <option value="{{ $p->id }}" @selected(old('publisher_id', $book->publisher_id ?? '') == $p->id)>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <textarea name="description" class="form-control" placeholder="Leírás" required>{{ old('description', $book->description ?? '') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        @if(isset($book))
                            <a href="/konyvek" class="btn btn-outline-secondary">Mégse</a>
                        @endif
                        <button class="btn btn-success">{{ isset($book) ? 'Frissítés' : 'Mentés' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>