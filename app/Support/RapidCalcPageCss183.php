<?php
namespace App\Support;

/** Combine only preprocessed local styles; every unsupported case retains its original tag. */
final class RapidCalcPageCss183
{
    public static function render(string $html): string
    {
        if (!config('rapidcalc_pagecss183.enabled', true)) return $html;
        try { return self::combine($html, public_path(), rtrim(asset(''), '/')); }
        catch (\Throwable $error) { report($error); return $html; }
    }

    public static function combine(string $html, string $public, string $base): string
    {
        $dir = $public.'/build/rapidcalc-page-css';
        $registryFile = $dir.'/registry.json';
        if (!is_file($registryFile) || stripos($html, '<base ') !== false) return $html;
        $registry = json_decode((string) file_get_contents($registryFile), true);
        if (!is_array($registry) || ($registry['version'] ?? null) !== 183) return $html;
        // Script/style raw text is consumed whole, never interpreted as link markup.
        $tag = '(?:[^>\x22\x27]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*';
        $pattern = '~<!--.*?-->|<script\b'.$tag.'>.*?</script\s*>|<style\b'.$tag.'>.*?</style\s*>|<link\b'.$tag.'>~is';
        if (!preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE)) return $html;
        $replacements = []; $group = []; $key = null;
        $flush = static function () use (&$group, &$key, &$replacements, $dir, $base): void {
            if (count($group) > 1) {
                $css = implode("\n", array_column($group, 'css'))."\n";
                $name = 'page-'.hash('sha256', $css).'.css';
                $target = $dir.'/'.$name;
                $ready = is_file($target);
                if (!$ready && is_writable($dir)) {
                    $temp = @tempnam($dir, '.page-');
                    if ($temp !== false) {
                        if (@file_put_contents($temp, $css, LOCK_EX) === strlen($css)) {
                            @chmod($temp, 0644);
                            $ready = @rename($temp, $target);
                        }
                        if (is_file($temp)) @unlink($temp);
                    }
                }
                // A read-only deployment or failed write must never remove original styles.
                if ($ready) {
                    $url = htmlspecialchars($base.'/build/rapidcalc-page-css/'.$name, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
                    $sources = htmlspecialchars(implode(' ', array_column($group, 'path')), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
                    foreach ($group as $i => $item) {
                        $new = $i === 0 ? preg_replace_callback('~\bhref\s*=\s*([\x22\x27]).*?\1~is', static fn() => 'href="'.$url.'"', $item['tag'], 1) : '';
                        if ($i === 0) $new = preg_replace('~/?>$~', ' data-rc-css-sources="'.$sources.'">', $new);
                        $replacements[] = [$item['offset'], strlen($item['tag']), $new];
                    }
                }
            }
            $group = []; $key = null;
        };
        foreach ($matches[0] as [$raw, $offset]) {
            if (str_starts_with($raw, '<!--')) {
                // Conditional comments can contain active legacy styles: do not cross them.
                if (stripos($raw, '[if') !== false) $flush();
                continue;
            }
            if (preg_match('~^<style\b~i', $raw)) { $flush(); continue; }
            if (preg_match('~^<script\b~i', $raw)) {
                $open = substr($raw, 0, strpos($raw, '>')+1);
                $attrs = self::attributes($open, 'script');
                if ($attrs === null || (!array_key_exists('defer', $attrs) && !in_array(strtolower($attrs['type'] ?? ''), ['module','application/ld+json','application/json'], true))) $flush();
                continue;
            }
            $attrs = self::attributes($raw, 'link');
            if ($attrs === null) { $flush(); continue; }
            $rel = strtolower(trim($attrs['rel'] ?? ''));
            if ($rel !== 'stylesheet') {
                if (str_contains($rel, 'stylesheet')) $flush();
                continue;
            }
            if (array_diff(array_keys($attrs), ['rel','href','type','media','crossorigin']) || !isset($attrs['href']) || !preg_match('~\bhref\s*=\s*[\x22\x27]~i', $raw)) { $flush(); continue; }
            if (isset($attrs['type']) && strtolower($attrs['type']) !== 'text/css') { $flush(); continue; }
            $path = self::localPath($attrs['href'], $base);
            $entry = $path !== null ? ($registry['entries'][$path] ?? null) : null;
            if (!is_array($entry) || !preg_match('~^fragment-[a-f0-9]{64}\.css$~', $entry['file'] ?? '')) { $flush(); continue; }
            $source = realpath($public.'/'.$path);
            $root = realpath($public);
            if ($source === false || $root === false || !str_starts_with($source, $root.DIRECTORY_SEPARATOR) || @hash_file('sha256', $source) !== ($entry['sourceSha256'] ?? '')) { $flush(); continue; }
            $fragment = $dir.'/'.$entry['file'];
            $css = @file_get_contents($fragment);
            if ($css === false || hash('sha256', $css) !== ($entry['sha256'] ?? '')) { $flush(); continue; }
            $nextKey = json_encode([$attrs['media'] ?? '', $attrs['type'] ?? '', $attrs['crossorigin'] ?? null]);
            if ($key !== null && $nextKey !== $key) $flush();
            $key = $nextKey;
            $group[] = ['offset'=>$offset, 'tag'=>$raw, 'css'=>$css, 'path'=>$path];
        }
        $flush();
        usort($replacements, static fn($a,$b) => $b[0] <=> $a[0]);
        foreach ($replacements as [$offset,$length,$new]) $html = substr_replace($html, $new, $offset, $length);
        return $html;
    }

    private static function attributes(string $tag, string $name): ?array
    {
        if (!preg_match('~^<'.preg_quote($name,'~').'\b(.*?)/?>$~is', $tag, $match)) return null;
        $rest = $match[1]; $attrs=[];
        while (trim($rest) !== '') {
            if (!preg_match('~^\s+([a-zA-Z_:][a-zA-Z0-9_:.-]*)(?:\s*=\s*(?:"([^"]*)"|\x27([^\x27]*)\x27|([^\s"\x27=<>`]+)))?~s', $rest, $m, PREG_UNMATCHED_AS_NULL)) return null;
            $key = strtolower($m[1]);
            if (array_key_exists($key,$attrs)) return null;
            $attrs[$key] = html_entity_decode($m[2] ?? $m[3] ?? $m[4] ?? '', ENT_QUOTES|ENT_HTML5, 'UTF-8');
            $rest = substr($rest, strlen($m[0]));
        }
        return $attrs;
    }

    private static function localPath(string $href, string $base): ?string
    {
        $url = parse_url($href); $origin = parse_url($base);
        if ($url === false || $origin === false || isset($url['user']) || isset($url['pass'])) return null;
        if (isset($url['host']) && (strtolower($url['host']) !== strtolower($origin['host'] ?? '') || ($url['port'] ?? null) !== ($origin['port'] ?? null))) return null;
        if (isset($url['scheme']) && !in_array(strtolower($url['scheme']), ['http','https'], true)) return null;
        $path = rawurldecode($url['path'] ?? '');
        $prefix = rtrim($origin['path'] ?? '', '/');
        if ($prefix !== '' && str_starts_with($path, $prefix.'/')) $path = substr($path,strlen($prefix));
        $path = ltrim($path,'/');
        if (str_contains($path,'..') || str_contains($path,'\\') || str_contains($path,"\0")) return null;
        if (!preg_match('~^(assets/css/|build/rapidcalc/assets/)[a-zA-Z0-9_.-]+\.css$~', $path)) return null;
        return $path;
    }
}
