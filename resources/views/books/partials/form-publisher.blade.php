<div id="form-publisher" class="form-box d-none mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-bold py-3">Új kiadó</div>
        <div class="card-body">
            <form action="{{ route('publishers.store') }}" method="POST">
                @csrf
                <input type="text" name="name" class="form-control mb-3" placeholder="Kiadó neve" required>
                <button class="btn btn-info text-white">Mentés</button>
            </form>
        </div>
    </div>
</div>