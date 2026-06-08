<div id="form-author" class="form-box d-none mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-bold py-3">Új szerző</div>
        <div class="card-body">
            <form action="{{ route('authors.store') }}" method="POST">
                @csrf
                <input type="text" name="name" class="form-control mb-3" placeholder="Név" required>
                <textarea name="bio" class="form-control mb-3" placeholder="Bio"></textarea>
                <button class="btn btn-dark">Mentés</button>
            </form>
        </div>
    </div>
</div>