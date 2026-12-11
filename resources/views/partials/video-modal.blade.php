{{-- Shared video lightbox. Any element with data-video-src="<embed url>" opens it (resources/js/app.js). --}}
<div class="modal fade video-modal" id="videoModal" tabindex="-1" aria-labelledby="videoModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="d-flex align-items-center gap-3 mb-2">
                <h2 class="video-modal-title" id="videoModalTitle">Video</h2>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close video"></button>
            </div>
            <div class="ratio ratio-16x9 video-modal-frame">
                <iframe src="about:blank" title="Video player" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
