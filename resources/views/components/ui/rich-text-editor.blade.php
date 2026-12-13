@props(['name', 'label', 'value' => '', 'help' => null])
<div class="mb-3" data-rich-text-editor>
    <label class="form-label" for="{{ $name }}-visual">{{ $label }}</label>
    <div class="rich-editor-toolbar" role="toolbar" aria-label="Pemformatan konten">
        <button type="button" data-rich-command="bold" aria-label="Tebal" title="Tebal"><strong>B</strong></button>
        <button type="button" data-rich-command="italic" aria-label="Miring" title="Miring"><em>I</em></button>
        <button type="button" data-rich-command="underline" aria-label="Garis bawah" title="Garis bawah"><u>U</u></button>
        <button type="button" data-rich-command="insertUnorderedList" aria-label="Daftar berpoin" title="Daftar berpoin">• List</button>
        <button type="button" data-rich-command="insertOrderedList" aria-label="Daftar bernomor" title="Daftar bernomor">1. List</button>
        <select class="form-select form-select-sm" data-rich-block aria-label="Gaya paragraf"><option value="p">Paragraf</option><option value="h2">Judul besar</option><option value="h3">Subjudul</option><option value="blockquote">Kutipan</option></select>
        <button type="button" data-rich-link aria-label="Sisipkan tautan" title="Sisipkan tautan">Tautan</button>
        <button type="button" data-rich-image aria-label="Sisipkan gambar" title="Sisipkan gambar">Gambar</button>
        <button type="button" data-rich-embed aria-label="Sematkan media" title="Sematkan video/media">Sematkan media</button>
        <button type="button" data-rich-command="removeFormat" aria-label="Hapus pemformatan" title="Hapus pemformatan">Bersihkan</button>
    </div>
    <div id="{{ $name }}-visual" class="rich-editor-canvas" contenteditable="true" spellcheck="true" role="textbox" aria-multiline="true" aria-label="{{ $label }}" data-rich-canvas>{!! $value !!}</div>
    <textarea class="d-none" id="{{ $name }}" name="{{ $name }}" data-rich-value>{{ $value }}</textarea>
    <input class="d-none" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-rich-images>
    @if($help)<div class="form-text">{{ $help }}</div>@endif
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>

