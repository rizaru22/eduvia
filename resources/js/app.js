import './bootstrap';
import * as bootstrap from 'bootstrap';
import jQuery from 'jquery';
import DataTable from 'datatables.net-bs5';
import './course-outline.js';
DataTable.use(jQuery);
window.bootstrap = bootstrap;
window.$ = window.jQuery = jQuery;
window.DataTable = DataTable;

document.addEventListener('DOMContentLoaded', () => {
    if (window.jQuery?.fn?.DataTable) document.querySelectorAll('.js-data-table').forEach((table) => {
        if (!window.jQuery.fn.DataTable.isDataTable(table)) window.jQuery(table).DataTable({
            pageLength: 10, order: [], language: { search: 'Cari:', searchPlaceholder: 'Ketik untuk mencari', lengthMenu: 'Tampilkan _MENU_ baris', info: 'Menampilkan _START_–_END_ dari _TOTAL_ data', infoEmpty: 'Belum ada data', zeroRecords: 'Data yang dicari tidak ditemukan', emptyTable: 'Belum ada data untuk ditampilkan', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } },
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        const typeSelect = form.querySelector('[data-material-type-select]');
        const videoFields = form.querySelector('[data-material-video-fields]');
        const richFields = form.querySelector('[data-material-rich-fields]');
        if (typeSelect && videoFields && richFields) {
            const provider = videoFields.querySelector('[data-material-provider]');
            const embed = videoFields.querySelector('[data-material-embed]');
            const syncMaterialFields = () => {
                const hasVideo = ['video', 'mixed'].includes(typeSelect.value);
                const hasText = ['text', 'mixed'].includes(typeSelect.value);
                videoFields.hidden = !hasVideo;
                richFields.hidden = !hasText;
                if (provider) provider.required = hasVideo;
                if (embed) embed.required = hasVideo;
            };
            typeSelect.addEventListener('change', syncMaterialFields);
            syncMaterialFields();
        }
    });

    document.querySelectorAll('[data-rich-text-editor]').forEach((wrapper) => {
        const editor = wrapper.querySelector('[data-rich-canvas]');
        const textarea = wrapper.querySelector('[data-rich-value]');
        const imageInput = wrapper.querySelector('[data-rich-images]');
        const form = wrapper.closest('form');
        const uploads = new DataTransfer();
        const uploadedFileKeys = new Set();
        const toolbar = wrapper.querySelector('.rich-editor-toolbar');
        if (!editor || !textarea || !form) return;

        toolbar?.querySelectorAll('button').forEach((button) => button.addEventListener('mousedown', (event) => event.preventDefault()));
        toolbar?.querySelectorAll('[data-rich-command]').forEach((button) => button.addEventListener('click', () => {
            editor.focus();
            document.execCommand(button.dataset.richCommand, false);
        }));
        wrapper.querySelector('[data-rich-block]')?.addEventListener('change', (event) => {
            editor.focus();
            document.execCommand('formatBlock', false, `<${event.target.value}>`);
            event.target.value = 'p';
        });
        wrapper.querySelector('[data-rich-link]')?.addEventListener('click', () => {
            const input = window.prompt('Masukkan URL tautan (https:// atau mailto:):');
            if (!input) return;
            const url = input.trim();
            if (!/^(https?:\/\/|mailto:)/i.test(url)) { window.alert('Gunakan tautan HTTPS atau mailto.'); return; }
            editor.focus();
            document.execCommand('createLink', false, url);
        });
        wrapper.querySelector('[data-rich-image]')?.addEventListener('click', () => imageInput?.click());
        imageInput?.addEventListener('change', () => {
            const selected = Array.from(imageInput.files || []);
            selected.forEach((file) => {
                const fileKey = `${file.name}:${file.size}:${file.lastModified}`;
                if (uploadedFileKeys.has(fileKey)) return;
                uploadedFileKeys.add(fileKey);
                const index = uploads.items.length;
                uploads.items.add(file);
                const src = URL.createObjectURL(file).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                const alt = window.prompt('Teks alternatif gambar (opsional):', '') || '';
                const safeAlt = alt.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
                editor.focus();
                document.execCommand('insertHTML', false, `<img src="${src}" data-pending-upload="${index}" alt="${safeAlt}"><p><br></p>`);
            });
            imageInput.files = uploads.files;
        });
        wrapper.querySelector('[data-rich-embed]')?.addEventListener('click', () => {
            let input = window.prompt('Masukkan URL embed YouTube atau H5P (HTTPS):');
            if (!input) return;
            try {
                const url = new URL(input.trim());
                if (url.protocol !== 'https:') throw new Error('https');
                const host = url.hostname.toLowerCase();
                let embedUrl = url.href;
                if (['youtube.com', 'www.youtube.com', 'm.youtube.com'].includes(host)) {
                    const id = url.pathname.startsWith('/embed/') ? url.pathname.split('/')[2] : url.searchParams.get('v');
                    if (!id || !/^[A-Za-z0-9_-]{11}$/.test(id)) throw new Error('youtube');
                    embedUrl = `https://www.youtube-nocookie.com/embed/${id}`;
                } else if (host === 'youtu.be') {
                    const id = url.pathname.split('/').filter(Boolean)[0];
                    if (!id || !/^[A-Za-z0-9_-]{11}$/.test(id)) throw new Error('youtube');
                    embedUrl = `https://www.youtube-nocookie.com/embed/${id}`;
                }
                const safeUrl = embedUrl.replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                editor.focus();
                document.execCommand('insertHTML', false, `<iframe src="${safeUrl}" title="Konten media tersemat" loading="lazy"></iframe><p><br></p>`);
            } catch {
                window.alert('Masukkan URL embed HTTPS yang valid. H5P harus berasal dari host yang diizinkan EDUVIA.');
            }
        });
        form.addEventListener('submit', () => { textarea.value = editor.innerHTML; });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.getAttribute('aria-controls'));
            if (!input) return;
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            const label = visible ? 'Sembunyikan kata sandi' : 'Lihat kata sandi';
            button.setAttribute('aria-label', label);
            button.title = label;
            button.querySelector('[data-eye-show]').hidden = visible;
            button.querySelector('[data-eye-hide]').hidden = !visible;
        });
    });

    document.querySelectorAll('form.js-confirm-delete').forEach((form) => form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirmMessage || 'Hapus data ini?')) event.preventDefault();
    }));

    document.querySelectorAll('form[data-user-exists]').forEach((form) => {
        const role = form.querySelector('[data-role-select]');
        const fields = form.querySelector('[data-password-fields]');
        const note = form.querySelector('[data-teacher-invite-note]');
        const password = fields?.querySelector('[name="password"]');
        const confirmation = fields?.querySelector('[name="password_confirmation"]');
        if (!role || !fields || !note) return;
        const sync = () => {
            const isTeacher = role.value === 'teacher';
            fields.hidden = isTeacher; note.hidden = !isTeacher;
            if (isTeacher) { if (password) { password.required = false; password.value = ''; } if (confirmation) { confirmation.required = false; confirmation.value = ''; } }
            else if (form.dataset.userExists === 'false' && password) { password.required = true; if (confirmation) confirmation.required = true; }
        };
        role.addEventListener('change', sync); sync();
    });
});


