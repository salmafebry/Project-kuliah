<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h4 class="mb-3">🚐 No. 15: Margahayu Raya – Ledeng</h4>
        <p><strong>Jam Operasional:</strong> 05:30 – 20:00</p>

        <button id="toggleBtn" class="btn btn-primary mb-3" type="button"
                data-bs-toggle="collapse" data-bs-target="#ruteDetail"
                aria-expanded="false" aria-controls="ruteDetail">
            Rute Menuju Terminal Ledeng ⬇️
        </button>

        <div class="collapse" id="ruteDetail">
            <div class="card card-body bg-light">
                <h5 class="fw-semibold mb-2">Rute:</h5>
                <p class="small mb-0 d-flex flex-wrap" style="line-height:1.8;">
                    {{ $routes[0] }}
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('toggleBtn');
    const collapseEl = document.getElementById('ruteDetail');

    collapseEl.addEventListener('show.bs.collapse', () => {
        btn.innerHTML = 'Tutup Rute ⬆️';
    });
    collapseEl.addEventListener('hide.bs.collapse', () => {
        btn.innerHTML = 'Rute Menuju Terminal Ledeng ⬇️';
    });
});
</script>
