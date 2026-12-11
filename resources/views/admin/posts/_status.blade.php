@include('admin.partials.status', [
    'tone' => ['Published' => 'success', 'Scheduled' => 'info', 'Draft' => 'muted'][$post->statusLabel()],
    'label' => $post->statusLabel(),
])
