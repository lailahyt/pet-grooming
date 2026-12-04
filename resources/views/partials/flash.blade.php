@if (session('sukses') || session('galat'))
    <div class="toast-container position-fixed top-0 end-0 p-3 toast-atas">
        @if (session('sukses'))
            <div class="toast toast-app toast-ok" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="3000">
                <div class="d-flex align-items-center">
                    <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('sukses') }}</div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast"
                        aria-label="Tutup"></button>
                </div>
            </div>
        @endif
        @if (session('galat'))
            <div class="toast toast-app toast-error" role="alert" aria-live="assertive" aria-atomic="true"
                data-bs-autohide="false">
                <div class="d-flex align-items-center">
                    <div class="toast-body"><i class="bi bi-exclamation-circle me-2"></i>{{ session('galat') }}</div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast"
                        aria-label="Tutup"></button>
                </div>
            </div>
        @endif
    </div>
@endif
