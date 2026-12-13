<x-admin.layout title="Materi course">
    <x-admin.page-header title="Materi course" description="Kelola materi video, teks, atau gabungan untuk session course."><a class="btn admin-button-primary" href="{{ route('admin.materials.create') }}"><x-ui.icon name="plus" class="admin-inline-icon" /> Tambah materi</a></x-admin.page-header>
    <section class="admin-panel"><div class="admin-table-wrap"><table class="table admin-table js-data-table"><thead><tr><th>Materi</th><th>Course</th><th>Bentuk</th><th>Konten</th><th>Aksi</th></tr></thead><tbody>
    @foreach($materials as $material)
        <tr><td><strong>{{ $material->title }}</strong></td><td>{{ $material->course->title }}</td>
            <td><span class="badge rounded-pill text-bg-light">{{ ['video' => 'Video', 'text' => 'Penjelasan', 'mixed' => 'Video + penjelasan'][$material->content_type] ?? 'Video' }}</span>@if($material->provider)<small class="d-block text-secondary">{{ $material->provider === 'youtube' ? 'YouTube' : 'H5P' }}</small>@endif</td>
            <td>@if($material->embed_url)<a href="{{ $material->embed_url }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none">Lihat video</a>@endif @if($material->content)<span class="d-block small text-secondary">{{ \Illuminate\Support\Str::limit(strip_tags($material->content), 100) }}</span>@endif</td>
            <td class="text-nowrap"><a class="btn btn-icon" title="Edit" aria-label="Edit {{ $material->title }}" href="{{ route('admin.materials.edit', $material) }}"><x-ui.icon name="edit" /></a><form action="{{ route('admin.materials.destroy', $material) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-message="Hapus materi {{ $material->title }}?">@csrf @method('DELETE')<button class="btn btn-icon" type="submit" title="Hapus" aria-label="Hapus {{ $material->title }}"><x-ui.icon name="trash" /></button></form></td>
        </tr>
    @endforeach
    </tbody></table></div></section>
</x-admin.layout>




