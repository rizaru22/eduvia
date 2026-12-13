<x-admin.layout title="Course">
    <x-admin.page-header title="Course" description="Kelola program pembelajaran dan tetapkan satu Pengajar untuk setiap course.">
        <a class="btn admin-button-primary" href="{{ route('admin.courses.create') }}"><x-ui.icon name="plus" class="admin-inline-icon" /> Tambah course</a>
    </x-admin.page-header>
    <section class="admin-panel"><div class="admin-table-wrap">
        <table class="table admin-table js-data-table"><thead><tr><th>Course</th><th>Pengajar</th><th>Session</th><th>Materi</th><th>Dibuat</th><th>Aksi</th></tr></thead><tbody>
        @foreach($courses as $course)
            <tr><td><strong>{{ $course->title }}</strong>@if($course->summary)<small class="d-block text-secondary">{{ $course->summary }}</small>@endif</td><td>{{ $course->teacher->name }}</td><td>{{ $course->sessions_count }}</td><td>{{ $course->materials_count }}</td><td>{{ $course->created_at->format('d M Y') }}</td>
                <td class="text-nowrap"><a class="btn btn-icon" title="Edit" aria-label="Edit {{ $course->title }}" href="{{ route('admin.courses.edit', $course) }}"><x-ui.icon name="edit" /></a><form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-message="Hapus course {{ $course->title }} beserta session dan materinya jika tidak memiliki pendaftaran?">@csrf @method('DELETE')<button class="btn btn-icon" type="submit" title="Hapus" aria-label="Hapus {{ $course->title }}"><x-ui.icon name="trash" /></button></form></td>
            </tr>
        @endforeach
        </tbody></table>
    </div></section>
</x-admin.layout>