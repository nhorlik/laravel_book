<div id="form-category" class="form-box d-none mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-bold py-3">Új kategória</div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <input type="text" name="name" class="form-control mb-3" placeholder="Kategória neve" required>
                <button class="btn btn-info text-white">Mentés</button>
            </form>
        </div>
    </div>
</div>