@props([
    'title' => 'Nama Properti',
    'location' => 'Kota, Provinsi',
    'status' => 'Aktif',
    'image' => null,
])

@php
    $status = in_array($status, ['Aktif', 'Pending'], true) ? $status : 'Aktif';
    $badgeClass = $status === 'Pending' ? 'pending' : 'active';
    $imageStyle = $image ? "background-image: url('{$image}');" : '';
@endphp

<article class="owner-property-card">
    <div class="owner-property-media" style="{{ $imageStyle }}">
        <span class="owner-status-badge {{ $badgeClass }}">{{ $status }}</span>
    </div>
    <div class="owner-property-body">
        <h3 class="owner-property-title">{{ $title }}</h3>
        <p class="owner-property-meta">
            <i class="bi bi-geo-alt"></i>
            <span>{{ $location }}</span>
        </p>
    </div>
</article>
