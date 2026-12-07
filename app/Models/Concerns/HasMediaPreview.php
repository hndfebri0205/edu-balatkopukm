<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasMediaPreview
{
    protected function mediaFileColumn(): string
    {
        return 'file';
    }

    protected function mediaTextColumn(): string
    {
        return 'isi';
    }

    /**
     * Collect unique external/video/document URLs from the dedicated url field and body text.
     *
     * @return array<int, array{url: string, kind: string, embed_url: ?string, host: string}>
     */
    public function mediaLinks(): array
    {
        $rawUrls = [];
        $textField = $this->mediaTextColumn();
        $bodyText = $this->{$textField} ?? null;

        if (is_string($this->url) && trim($this->url) !== '') {
            $rawUrls[] = trim($this->url);
        }

        if (is_string($bodyText) && preg_match_all('/https?:\/\/[^\s<>"\')]+/i', $bodyText, $matches)) {
            foreach ($matches[0] as $found) {
                $cleaned = rtrim($found, '.,;:!?');
                if ($cleaned !== '') {
                    $rawUrls[] = $cleaned;
                }
            }
        }

        $links = [];
        foreach (array_values(array_unique($rawUrls)) as $url) {
            $youtubeId = static::extractYoutubeId($url);
            if ($youtubeId) {
                $links[] = [
                    'url' => $url,
                    'kind' => 'youtube',
                    'embed_url' => 'https://www.youtube.com/embed/' . $youtubeId,
                    'host' => 'YouTube',
                ];

                continue;
            }

            $driveEmbed = static::extractGoogleEmbedUrl($url);
            if ($driveEmbed) {
                $links[] = [
                    'url' => $url,
                    'kind' => 'gdrive',
                    'embed_url' => $driveEmbed,
                    'host' => 'Google Drive / Docs',
                ];

                continue;
            }

            $links[] = [
                'url' => $url,
                'kind' => 'external',
                'embed_url' => null,
                'host' => parse_url($url, PHP_URL_HOST) ?: 'Tautan Eksternal',
            ];
        }

        return $links;
    }

    public function formattedMediaTextHtml(): string
    {
        $textField = $this->mediaTextColumn();

        return static::linkifyText((string) ($this->{$textField} ?? ''));
    }

    public static function linkifyText(string $text): string
    {
        if (trim($text) === '') {
            return '';
        }

        $pattern = '/(https?:\/\/[^\s<>"\']+)/i';
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            return nl2br(e($text), false);
        }

        $html = '';
        foreach ($parts as $index => $part) {
            if ($index % 2 === 1) {
                $cleanUrl = rtrim($part, '.,;:!?)');
                $trailing = substr($part, strlen($cleanUrl));
                $safeUrl = e($cleanUrl);
                $html .= '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer" class="font-bold text-blue-700 underline break-all hover:text-blue-900">' . $safeUrl . '</a>' . e($trailing);
            } else {
                $html .= nl2br(e($part), false);
            }
        }

        return $html;
    }

    /**
     * Build inline preview metadata and text excerpt for the attached file.
     *
     * @return array{url: string, name: string, ext: string, size: ?string, kind: string, text: ?string, exists: bool}|null
     */
    public function mediaFilePreview(): ?array
    {
        $fileColumn = $this->mediaFileColumn();
        $path = $this->{$fileColumn} ?? null;

        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $disk = Storage::disk('public');
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $exists = $disk->exists($path);

        $size = null;
        if ($exists) {
            $bytes = $disk->size($path);
            $size = $bytes >= 1048576
                ? number_format($bytes / 1048576, 1) . ' MB'
                : max(1, (int) ceil($bytes / 1024)) . ' KB';
        }

        $kind = match (true) {
            ! $exists => 'missing',
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) => 'image',
            $ext === 'pdf' => 'pdf',
            in_array($ext, ['mp4', 'webm', 'ogg', 'mov'], true) => 'video',
            in_array($ext, ['txt', 'csv', 'md', 'json'], true) => 'text',
            in_array($ext, ['docx', 'pptx', 'xlsx', 'zip'], true) => 'office_text',
            default => 'download',
        };

        $text = null;
        if ($exists && $kind === 'text') {
            $raw = (string) $disk->get($path);
            $text = mb_strimwidth($raw, 0, 12000, "\n\n... (isi file terpotong, unduh berkas untuk melihat seluruhnya)");
        } elseif ($exists && $kind === 'office_text' && class_exists(\ZipArchive::class)) {
            $text = static::extractArchiveText($disk->path($path), $ext);
            if ($text === null) {
                $kind = 'download';
            }
        } elseif ($kind === 'office_text') {
            $kind = 'download';
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));

        return [
            'url' => asset('storage/' . $encodedPath),
            'name' => basename($path),
            'ext' => $ext,
            'size' => $size,
            'kind' => $kind,
            'text' => $text,
            'exists' => $exists,
        ];
    }

    public static function extractYoutubeId(string $url): ?string
    {
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function extractGoogleEmbedUrl(string $url): ?string
    {
        if (preg_match('~^https?://drive\.google\.com/file/d/([A-Za-z0-9_-]+)~i', $url, $matches)) {
            return 'https://drive.google.com/file/d/' . $matches[1] . '/preview';
        }

        if (preg_match('~^https?://drive\.google\.com/(?:open|uc)\?(?:.*&)?id=([A-Za-z0-9_-]+)~i', $url, $matches)) {
            return 'https://drive.google.com/file/d/' . $matches[1] . '/preview';
        }

        if (preg_match('~^https?://docs\.google\.com/(document|spreadsheets|presentation)/d/([A-Za-z0-9_-]+)~i', $url, $matches)) {
            return 'https://docs.google.com/' . strtolower($matches[1]) . '/d/' . $matches[2] . '/preview';
        }

        return null;
    }

    private static function extractArchiveText(string $fullPath, string $ext): ?string
    {
        $zip = new \ZipArchive();
        if ($zip->open($fullPath) !== true) {
            return null;
        }

        try {
            $extracted = '';

            if ($ext === 'docx') {
                $xml = $zip->getFromName('word/document.xml');
                if ($xml !== false) {
                    $xml = str_replace(['</w:p>', '</w:tr>', '<w:br/>'], ["\n", "\n", "\n"], $xml);
                    $extracted = html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
                }
            } elseif ($ext === 'pptx') {
                $slides = [];
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    if (is_string($name) && preg_match('#^ppt/slides/slide(\d+)\.xml$#', $name, $m)) {
                        $slides[(int) $m[1]] = $name;
                    }
                }
                ksort($slides);
                foreach ($slides as $num => $name) {
                    $xml = $zip->getFromName($name);
                    if ($xml !== false) {
                        $xml = str_replace(['</a:p>', '</a:tr>'], ["\n", "\n"], $xml);
                        $slideText = trim(html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8'));
                        if ($slideText !== '') {
                            $extracted .= "--- Slide {$num} ---\n{$slideText}\n\n";
                        }
                    }
                }
            } elseif ($ext === 'xlsx') {
                $xml = $zip->getFromName('xl/sharedStrings.xml');
                if ($xml !== false && preg_match_all('/<t[^>]*>(.*?)<\/t>/si', $xml, $m)) {
                    $lines = array_map(
                        fn (string $s): string => html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_XML1, 'UTF-8'),
                        array_slice($m[1], 0, 200)
                    );
                    $extracted = implode("\n", array_filter($lines, fn (string $s): bool => trim($s) !== ''));
                }
            } elseif ($ext === 'zip') {
                $entries = [];
                $limit = min($zip->numFiles, 50);
                for ($i = 0; $i < $limit; $i++) {
                    $entries[] = '• ' . $zip->getNameIndex($i);
                }
                if ($zip->numFiles > 50) {
                    $entries[] = '... dan ' . ($zip->numFiles - 50) . ' berkas lainnya';
                }
                $extracted = implode("\n", $entries);
            }

            $extracted = trim((string) preg_replace("/\n{3,}/", "\n\n", $extracted));

            return $extracted !== ''
                ? mb_strimwidth($extracted, 0, 12000, "\n\n... (isi berkas terpotong, unduh untuk melihat seluruhnya)")
                : null;
        } finally {
            $zip->close();
        }
    }
}
