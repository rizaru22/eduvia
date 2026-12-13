<x-teacher.layout title="Materi course">
    <x-admin.page-header title="Materi course" description="Kelola video, penjelasan, atau materi gabungan untuk course Anda."><a class="btn admin-button-primary" href="{{ route('teacher.materials.create') }}">Tambah materi</a></x-admin.page-header>
    <section class="admin-panel"><div class="admin-table-wrap"><table class="table admin-table js-data-table"><thead><tr><th>Judul</th><th>Course</th><th>Bentuk</th><th>Konten</th><th>Aksi</th></tr></thead><tbody>
    @foreach($materials as $material)<tr><td><strong>{{ $material->title }}</strong></td><td>{{ $material->course->title }}</td>
        <td><span class="badge rounded-pill text-bg-light">{{ ['video' => 'Video', 'text' => 'Penjelasan', 'mixed' => 'Video + penjelasan'][$material->content_type] ?? 'Video' }}</span>@if($material->provider)<small class="d-block text-secondary">{{ $material->provider === 'youtube' ? 'YouTube' : 'H5P' }}</small>@endif</td>
        <td>@if($material->embed_url)<a class="d-block small" href="{{ $material->embed_url }}" target="_blank" rel="noopener noreferrer">Lihat video</a>@endif @if($material->content)<span class="small text-secondary">{{ \Illuminate\Support\Str::limit(strip_tags($material->content), 100) }}</span>@endif</td>
        <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('teacher.materials.edit', $material) }}">Edit</a><form class="d-inline js-confirm-delete" method="POST" action="{{ route('teacher.materials.destroy', $material) }}" data-confirm-message="Hapus materi {{ $material->title }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td>
    </tr>@endforeach
    </tbody></table></div></section>
</x-teacher.layout>




