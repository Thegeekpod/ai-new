<?php

namespace App\Services;

use App\Models\SeoSetting;

class SeoService
{
    public function normalizeUrl(string $url): string
    {
        $clean = '/'.ltrim(trim($url), '/');
        if ($clean !== '/') {
            $clean = rtrim($clean, '/');
        }

        return $clean;
    }

    public function findForUrl(string $url): ?SeoSetting
    {
        $normalized = $this->normalizeUrl($url);

        return SeoSetting::where('page_url', $normalized)->first();
    }

    public function injectIntoRawHtml(string $html, string $url, string $fallbackTitle = ''): string
    {
        $seo = $this->findForUrl($url);

        $title = $seo?->meta_title ?: $fallbackTitle;
        $description = $seo?->meta_description ?: null;
        $scripts = $seo?->other_scripts ?: null;

        if ($title === '' && $description === null && $scripts === null) {
            return $html;
        }

        $hasHead = (bool) preg_match('/<head\b[^>]*>.*?<\/head>/is', $html);

        if (! $hasHead) {
            $headContent = $this->buildHeadAdditions($title, $description, $scripts);
            if (preg_match('/<html\b[^>]*>/i', $html)) {
                return (string) preg_replace('/(<html\b[^>]*>)/i', "$1\n<head>\n{$headContent}\n</head>", $html, 1);
            }

            return "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n{$headContent}\n</head>\n<body>\n{$html}\n</body>\n</html>";
        }

        $headTagsToInsert = [];

        if ($title !== '') {
            $escapedTitle = e($title);
            if (preg_match('/<title\b[^>]*>.*?<\/title>/is', $html)) {
                $html = (string) preg_replace('/<title\b[^>]*>.*?<\/title>/is', "<title>{$escapedTitle}</title>", $html, 1);
            } else {
                $headTagsToInsert[] = "<title>{$escapedTitle}</title>";
            }
        }

        if ($description !== null && $description !== '') {
            $escapedDesc = e($description);
            $metaTag = "<meta name=\"description\" content=\"{$escapedDesc}\" />";
            if (preg_match('/<meta\b[^>]*name=["\']description["\'][^>]*>/is', $html)) {
                $html = (string) preg_replace('/<meta\b[^>]*name=["\']description["\'][^>]*>/is', $metaTag, $html, 1);
            } else {
                $headTagsToInsert[] = $metaTag;
            }
        }

        if ($scripts !== null && trim($scripts) !== '') {
            $headTagsToInsert[] = trim($scripts);
        }

        if ($headTagsToInsert !== []) {
            $injection = implode("\n  ", $headTagsToInsert);
            $html = (string) preg_replace('/<\/head>/i', "  {$injection}\n</head>", $html, 1);
        }

        return $html;
    }

    private function buildHeadAdditions(?string $title, ?string $description, ?string $scripts): string
    {
        $lines = ['  <meta charset="UTF-8" />', '  <meta name="viewport" content="width=device-width, initial-scale=1.0" />'];
        if ($title !== null && $title !== '') {
            $lines[] = '  <title>'.e($title).'</title>';
        }
        if ($description !== null && $description !== '') {
            $lines[] = '  <meta name="description" content="'.e($description).'" />';
        }
        if ($scripts !== null && trim($scripts) !== '') {
            $lines[] = '  '.trim($scripts);
        }

        return implode("\n", $lines);
    }
}
