<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Services\MaterialEmbedUrl;
use App\Services\RichTextContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(): View
    {
        return view('admin.materials.index', ['materials' => CourseMaterial::with('course')->latest()->get()]);
    }

    public function create(Request $request, RichTextContent $richText): View
    {
        $material = new CourseMaterial(['content_type' => 'video']);
        $material->content = $richText->sanitize((string) old('content', ''));
        return view('admin.materials.create', ['material' => $material, 'courses' => Course::orderBy('title')->get()]);
    }

    public function store(Request $request, MaterialEmbedUrl $embedUrl, RichTextContent $richText): RedirectResponse
    {
        $data = $this->validated($request, $embedUrl);
        $plan = $richText->prepare($data['content'] ?? '', $request);
        $data['content'] = $data['content_type'] === 'video' ? null : $plan['html'];
        CourseMaterial::create($data);
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Request $request, CourseMaterial $material, RichTextContent $richText): View
    {
        $material->content = $richText->sanitize((string) old('content', $material->content ?? ''));
        return view('admin.materials.edit', ['material' => $material, 'courses' => Course::orderBy('title')->get()]);
    }

    public function update(Request $request, CourseMaterial $material, MaterialEmbedUrl $embedUrl, RichTextContent $richText): RedirectResponse
    {
        $data = $this->validated($request, $embedUrl);
        $plan = $richText->prepare($data['content'] ?? '', $request, $material);
        $data['content'] = $data['content_type'] === 'video' ? null : $plan['html'];
        $material->update($data);
        $richText->deleteFiles($plan['removed']);
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(CourseMaterial $material): RedirectResponse
    {
        $material->delete();
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dihapus.');
    }

    private function validated(Request $request, MaterialEmbedUrl $embedUrl): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:180'],
            'content_type' => ['required', Rule::in(['video', 'text', 'mixed'])],
            'content' => ['nullable', 'string', 'max:500000', 'required_if:content_type,text,mixed'],
            'provider' => ['nullable', 'required_if:content_type,video,mixed', Rule::in(['youtube', 'h5p'])],
            'embed_url' => ['nullable', 'required_if:content_type,video,mixed', 'url', 'max:2048'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if ($data['content_type'] === 'video') $data['content'] = null;
        $data['content'] ??= null;
        $data['provider'] ??= null;
        $data['embed_url'] ??= null;
        return $embedUrl->normalize($data);
    }
}

