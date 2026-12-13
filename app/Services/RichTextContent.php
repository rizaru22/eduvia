<?php

namespace App\Services;

use App\Models\CourseMaterial;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RichTextContent
{
    private const ALLOWED_TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'blockquote', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'a', 'img', 'iframe', 'figure', 'div'];

    public function prepare(string $html, Request $request, ?CourseMaterial $material = null): array
    {
        $files = $request->file('images', []);
        preg_match_all('/data-pending-upload=["\'](\d+)["\']/i', $html, $matches);
        $indexes = array_values(array_unique(array_map('intval', $matches[1] ?? [])));
        $added = [];

        foreach ($indexes as $index) {
            if (! isset($files[$index])) {
                throw ValidationException::withMessages(['content' => 'Gambar yang disisipkan belum terunggah. Sisipkan kembali gambar tersebut lalu simpan.']);
            }
            $added[$index] = $files[$index]->store('course-materials', 'public');
        }

        if ($indexes !== []) {
            $html = preg_replace_callback('/<img\b([^>]*?)data-pending-upload=["\'](\d+)["\']([^>]*)>/i', function (array $match) use ($added): string {
                $index = (int) $match[2];
                $alt = '';
                if (preg_match('/\balt=["\']([^"\']*)["\']/i', $match[1].$match[3], $altMatch)) $alt = htmlspecialchars_decode($altMatch[1], ENT_QUOTES);
                $path = $added[$index] ?? null;
                return $path ? '<img src="/storage/'.$path.'" alt="'.htmlspecialchars($alt, ENT_QUOTES, 'UTF-8').'">' : '';
            }, $html) ?? $html;
        }

        preg_match_all('/<img\b/i', $html, $imageMatches);
        if (count($imageMatches[0]) > 10) {
            Storage::disk('public')->delete(array_values($added));
            throw ValidationException::withMessages(['content' => 'Maksimal 10 gambar dapat disisipkan pada satu materi.']);
        }

        preg_match_all('/<iframe\\b/i', $html, $rawFrames);
        $safeHtml = $this->sanitize($html);
        preg_match_all('/<iframe\\b/i', $safeHtml, $safeFrames);
        if (count($rawFrames[0]) !== count($safeFrames[0])) {
            $this->deleteFiles(array_values($added));
            throw ValidationException::withMessages(['content' => 'Embed media harus memakai URL HTTPS YouTube atau host H5P yang diizinkan.']);
        }
        $before = $material ? $this->localImagePaths($material->content ?? '') : [];
        $after = $this->localImagePaths($safeHtml);

        return [
            'html' => $safeHtml,
            'added' => array_values($added),
            'removed' => array_values(array_diff($before, $after)),
        ];
    }

    public function deleteFiles(array $paths): void
    {
        if ($paths !== []) Storage::disk('public')->delete($paths);
    }
    public function sanitize(string $html): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<!doctype html><html><body><div id="rich-root">'.$html.'</div></body></html>', LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = null;
        foreach ($dom->getElementsByTagName('div') as $element) {
            if ($element->getAttribute('id') === 'rich-root') { $root = $element; break; }
        }
        if (! $root) return '';
        $this->cleanChildren($root);
        $safe = '';
        foreach ($root->childNodes as $child) $safe .= $dom->saveHTML($child);
        return $safe;
    }

    private function cleanChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if (! $node instanceof DOMElement) continue;
            $tag = strtolower($node->tagName);
            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'svg', 'math'], true)) {
                    $parent->removeChild($node);
                } else {
                    while ($node->firstChild) $parent->insertBefore($node->firstChild, $node);
                    $parent->removeChild($node);
                }
                continue;
            }

            if ($tag === 'img') {
                $src = $this->safeImageSource($node->getAttribute('src'));
                if (! $src) { $parent->removeChild($node); continue; }
                $alt = mb_substr($node->getAttribute('alt'), 0, 250);
                while ($node->attributes->length) $node->removeAttributeNode($node->attributes->item(0));
                $node->setAttribute('src', $src);
                $node->setAttribute('alt', $alt);
                $node->setAttribute('loading', 'lazy');
                continue;
            }

            if ($tag === 'iframe') {
                $src = $this->safeEmbedSource($node->getAttribute('src'));
                if (! $src) { $parent->removeChild($node); continue; }
                while ($node->attributes->length) $node->removeAttributeNode($node->attributes->item(0));
                $node->setAttribute('src', $src);
                $node->setAttribute('title', 'Konten media tersemat');
                $node->setAttribute('loading', 'lazy');
                $node->setAttribute('allowfullscreen', '');
                $node->setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
                $node->setAttribute('class', 'rich-media-embed');
                continue;
            }

            if ($tag === 'a') {
                $href = $this->safeLink($node->getAttribute('href'));
                while ($node->attributes->length) $node->removeAttributeNode($node->attributes->item(0));
                if ($href) {
                    $node->setAttribute('href', $href);
                    $node->setAttribute('target', '_blank');
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
            } else {
                while ($node->attributes->length) $node->removeAttributeNode($node->attributes->item(0));
            }
            $this->cleanChildren($node);
        }
    }

    private function safeImageSource(string $src): ?string
    {
        if (preg_match('~^/?storage/course-materials/[A-Za-z0-9._/-]+$~', $src) && ! str_contains($src, '..')) {
            return '/'.ltrim($src, '/');
        }
        return $this->isHttpsUrl($src) ? $src : null;
    }

    private function safeLink(string $href): ?string
    {
        $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https', 'mailto'], true) ? $href : null;
    }

    private function safeEmbedSource(string $src): ?string
    {
        $parts = parse_url($src);
        if (($parts['scheme'] ?? '') !== 'https' || blank($parts['host'] ?? null)) return null;
        $host = strtolower($parts['host']);
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com'], true)) {
            if (preg_match('~^/embed/([A-Za-z0-9_-]{11})/?$~', $parts['path'] ?? '', $match)) return 'https://www.youtube-nocookie.com/embed/'.$match[1];
            return null;
        }
        $allowed = collect(config('eduvia.h5p_embed_hosts', []))->contains(fn (string $domain) => $host === $domain || str_ends_with($host, '.'.$domain));
        return $allowed ? $src : null;
    }

    private function isHttpsUrl(string $url): bool
    {
        return strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https' && filled(parse_url($url, PHP_URL_HOST));
    }

    private function localImagePaths(string $html): array
    {
        preg_match_all('~(?:/storage|storage)/course-materials/([A-Za-z0-9._/-]+)~', $html, $matches);
        return array_values(array_unique(array_map(fn (string $path) => 'course-materials/'.$path, $matches[1] ?? [])));
    }
}





