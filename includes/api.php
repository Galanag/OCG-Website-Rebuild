<?php
// Public-site integration for the OCG TypeScript REST API.
// No secrets or database credentials belong in this file.
// Performance: request-level memoization, stale-file cache, negative cache,
// and short timeouts to prevent slow backend from blocking PHP pages.

function ocg_api_runtime(): array {
    static $runtime = null;
    if ($runtime !== null) return $runtime;
    $runtime = [
        'memo' => [],
        'page_sections' => [],
        'up' => null, // null=unknown, true=healthy, false=failing
        'fail_until' => 0,
    ];
    $flag = ocg_cache_file('ocg_api_down_until');
    if (is_file($flag)) {
        $until = (int) @file_get_contents($flag);
        if ($until > time()) $runtime['fail_until'] = $until;
        elseif ($until > 0) @unlink($flag);
    }
    return $runtime;
}

function &ocg_api_runtime_ref(): array {
    static $runtime = null;
    if ($runtime !== null) return $runtime;
    $runtime = ocg_api_runtime();
    // Keep a single mutable reference by storing in $GLOBALS-like static.
    return $runtime;
}

function ocg_api_state_get(string $key, mixed $default = null): mixed {
    $r = ocg_api_runtime();
    return $r[$key] ?? $default;
}

function ocg_api_state_set(string $key, mixed $value): void {
    // Use a static holder inside this function for mutability.
    static $state = null;
    if ($state === null) {
        $state = ocg_api_runtime();
        // Seed from runtime file-based circuit breaker.
    }
    $state[$key] = $value;
    $GLOBALS['__ocg_api_state'] = $state;
}

function ocg_api_state(): array {
    if (isset($GLOBALS['__ocg_api_state']) && is_array($GLOBALS['__ocg_api_state'])) {
        return $GLOBALS['__ocg_api_state'];
    }
    $state = ocg_api_runtime();
    $GLOBALS['__ocg_api_state'] = $state;
    return $state;
}

function ocg_api_memo_get(string $key): mixed {
    $s = ocg_api_state();
    return $s['memo'][$key] ?? null;
}

function ocg_api_memo_has(string $key): bool {
    $s = ocg_api_state();
    return array_key_exists($key, $s['memo']);
}

function ocg_api_memo_set(string $key, mixed $value): void {
    $GLOBALS['__ocg_api_state'] = ocg_api_state();
    $GLOBALS['__ocg_api_state']['memo'][$key] = $value;
}

function ocg_api_mark_failure(): void {
    $GLOBALS['__ocg_api_state'] = ocg_api_state();
    $GLOBALS['__ocg_api_state']['up'] = false;
    $until = time() + 15; // short circuit breaker: 15s
    $GLOBALS['__ocg_api_state']['fail_until'] = $until;
    @file_put_contents(ocg_cache_file('ocg_api_down_until'), (string) $until, LOCK_EX);
}

function ocg_api_mark_success(): void {
    $GLOBALS['__ocg_api_state'] = ocg_api_state();
    $GLOBALS['__ocg_api_state']['up'] = true;
    $GLOBALS['__ocg_api_state']['fail_until'] = 0;
    $flag = ocg_cache_file('ocg_api_down_until');
    if (is_file($flag)) @unlink($flag);
}

function ocg_api_is_down(): bool {
    $s = ocg_api_state();
    return !empty($s['fail_until']) && (int)$s['fail_until'] > time();
}

function ocg_api_base(): string {
    static $base = null;
    if ($base !== null) return $base;
    $configured = getenv('OCG_API_URL');
    $base = $configured ? rtrim($configured, '/') : 'https://ocg.wanchi-dandi.com/api/v1';
    return $base;
}

function ocg_api_origin(): string {
    static $origin = null;
    if ($origin !== null) return $origin;
    $configured = getenv('OCG_API_URL');
    $url = $configured ?: base_url();
    $parts = parse_url($url);
    if (!$parts || !isset($parts['scheme'], $parts['host'])) {
        $origin = '';
        return $origin;
    }
    $origin = $parts['scheme'] . '://' . $parts['host'];
    if (!empty($parts['port'])) $origin .= ':' . $parts['port'];
    return $origin;
}

function ocg_mime_type(string $path): string {
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $path);
            finfo_close($finfo);
            if ($mime) {
                return $mime;
            }
        }
    }
    return 'application/octet-stream';
}

/**
 * @param array<string,string> $fields
 * @param array<string,array{path:string,name:string,mime?:string}> $files
 * @return array{0:string,1:string}
 */
function ocg_build_multipart(array $fields, array $files): array {
    $boundary = '----OCGBoundary' . bin2hex(random_bytes(16));
    $body = '';
    foreach ($fields as $name => $value) {
        $body .= '--' . $boundary . "\r\n";
        $body .= 'Content-Disposition: form-data; name="' . str_replace('"', '', $name) . "\"\r\n\r\n";
        $body .= $value . "\r\n";
    }
    foreach ($files as $name => $file) {
        $path = $file['path'];
        $filename = str_replace(['"', "\r", "\n"], '', $file['name']);
        $mime = $file['mime'] ?? ocg_mime_type($path);
        $contents = file_get_contents($path);
        if ($contents === false) {
            continue;
        }
        $body .= '--' . $boundary . "\r\n";
        $body .= 'Content-Disposition: form-data; name="' . $name . '"; filename="' . $filename . "\"\r\n";
        $body .= 'Content-Type: ' . $mime . "\r\n\r\n";
        $body .= $contents . "\r\n";
    }
    $body .= '--' . $boundary . "--\r\n";
    return [$body, $boundary];
}

/**
 * @param array<string,string> $fields
 * @param array<string,array{path:string,name:string,mime?:string}> $files
 * @return array{ok:bool,status:int,data:array|null}
 */
function ocg_api_request(string $method, string $path, array $body = [], array $files = []): array {
    $method = strtoupper($method);
    $path = '/' . ltrim($path, '/');
    $url = ocg_api_base() . $path;
    $isRead = $method === 'GET' && !$files;

    // Short-circuit read requests during known API outage window.
    if ($isRead && ocg_api_is_down()) {
        return ['ok' => false, 'status' => 0, 'data' => null, 'skipped' => true];
    }

    $headers = ['Accept: application/json'];
    $content = '';
    if ($files) {
        [$content, $boundary] = ocg_build_multipart($body, $files);
        $headers[] = 'Content-Type: multipart/form-data; boundary=' . $boundary;
    } elseif ($body && $method !== 'GET') {
        $content = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $headers[] = 'Content-Type: application/json';
    }

    $connectMs = $isRead ? 250 : 800;
    $totalMs = $isRead ? 700 : 1500;
    $socketTimeout = $isRead ? 1 : 2;
    $oldTimeout = ini_get('default_socket_timeout');
    ini_set('default_socket_timeout', (string) $socketTimeout);

    $result = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch !== false) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT_MS, $connectMs);
            curl_setopt($ch, CURLOPT_TIMEOUT_MS, $totalMs);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            curl_setopt($ch, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            if ($content !== '' && $method !== 'GET') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $content);
            }
            $raw = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $err = curl_errno($ch);
            curl_close($ch);
            if ($oldTimeout !== false) ini_set('default_socket_timeout', (string) $oldTimeout);
            if ($err !== 0 || $raw === false) {
                if ($isRead) ocg_api_mark_failure();
                return ['ok' => false, 'status' => $status ?: 0, 'data' => null, 'error' => $err ?: 'request_failed'];
            }
            $result = [$status, $raw];
        }
    }

    if ($result === null) {
        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'content' => $content,
                'timeout' => $socketTimeout,
                'ignore_errors' => true,
                'protocol_version' => '1.1',
            ],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $http_response_header = [];
        $raw = @file_get_contents($url, false, $context);
        $status = 0;
        foreach ($http_response_header as $line) {
            if (preg_match('#HTTP/\S+\s+(\d{3})#', $line, $matches)) {
                $status = (int) $matches[1];
                break;
            }
        }
        if ($oldTimeout !== false) ini_set('default_socket_timeout', (string) $oldTimeout);
        if ($raw === false) {
            if ($isRead) ocg_api_mark_failure();
            return ['ok' => false, 'status' => $status ?: 0, 'data' => null];
        }
        $result = [$status, $raw];
    }

    [$status, $raw] = $result;
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) $data = null;
    $ok = $status >= 200 && $status < 300;
    if ($ok) ocg_api_mark_success();
    elseif ($isRead && ($status === 0 || $status >= 500)) ocg_api_mark_failure();
    return ['ok' => $ok, 'status' => $status, 'data' => is_array($data) ? $data : null];
}

function ocg_cache_file(string $key): string {
    return storage_path('cache/' . $key . '.json');
}

/**
 * @param array<string,mixed> $params
 * @return array|null
 */
function ocg_api_content(string $resource, array $params = [], int $ttl = 30): ?array {
    $query = $params ? '?' . http_build_query($params) : '';
    $memoKey = 'GET:' . $resource . $query;
    if (ocg_api_memo_has($memoKey)) return ocg_api_memo_get($memoKey);

    $cacheKey = 'ocg_' . md5($resource . '|' . json_encode($params));
    $cacheFile = ocg_cache_file($cacheKey);
    $staleTtl = max($ttl * 20, 300);
    $cached = null;
    if (is_file($cacheFile)) {
        $mtime = @filemtime($cacheFile);
        $age = $mtime ? (time() - $mtime) : PHP_INT_MAX;
        $fresh = $age < $ttl;
        $stale = $age < $staleTtl;
        $raw = @file_get_contents($cacheFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $cached = $decoded;
            if ($fresh) {
                ocg_api_memo_set($memoKey, $cached);
                return $cached;
            }
            if (!$stale) {
                $cached = null; // expired beyond stale window
            }
        }
    }

    // If backend is in outage window, avoid network call and use stale cache.
    if (ocg_api_is_down()) {
        ocg_api_memo_set($memoKey, $cached);
        return $cached;
    }

    $response = ocg_api_request('GET', $resource . $query);
    if ($response['ok'] && isset($response['data']['data']) && is_array($response['data']['data'])) {
        $data = $response['data']['data'];
        @file_put_contents($cacheFile, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
        ocg_api_memo_set($memoKey, $data);
        return $data;
    }

    // Do not memoize transient failures when no stale cache exists; allow recovery on next call.
    if ($cached !== null) {
        ocg_api_memo_set($memoKey, $cached);
    }
    return $cached;
}

function ocg_api_item(string $resource, string $id): ?array {
    $memoKey = 'ITEM:' . $resource . ':' . $id;
    if (ocg_api_memo_has($memoKey)) return ocg_api_memo_get($memoKey);
    $cacheFile = ocg_cache_file('ocg_item_' . md5($resource . '|' . $id));
    $ttl = 60;
    $staleTtl = 600;
    $cached = null;
    if (is_file($cacheFile)) {
        $mtime = @filemtime($cacheFile);
        $age = $mtime ? (time() - $mtime) : PHP_INT_MAX;
        $raw = @file_get_contents($cacheFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $cached = $decoded;
            if ($age < $ttl) { ocg_api_memo_set($memoKey, $cached); return $cached; }
            if ($age >= $staleTtl) $cached = null;
        }
    }
    if (ocg_api_is_down()) {
        if ($cached !== null) ocg_api_memo_set($memoKey, $cached);
        return $cached;
    }
    $response = ocg_api_request('GET', $resource . '/' . rawurlencode($id));
    if ($response['ok'] && isset($response['data']['data']) && is_array($response['data']['data'])) {
        @file_put_contents($cacheFile, json_encode($response['data']['data'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
        ocg_api_memo_set($memoKey, $response['data']['data']);
        return $response['data']['data'];
    }
    if ($cached !== null) ocg_api_memo_set($memoKey, $cached);
    return $cached;
}

/**
 * @return array<string,mixed>|null
 */
function ocg_public_stats(): ?array {
    $memoKey = 'GET:/stats';
    if (ocg_api_memo_has($memoKey)) return ocg_api_memo_get($memoKey);
    $cacheFile = ocg_cache_file('ocg_stats');
    $ttl = 60;
    $staleTtl = 600;
    $cached = null;
    if (is_file($cacheFile)) {
        $mtime = @filemtime($cacheFile);
        $age = $mtime ? (time() - $mtime) : PHP_INT_MAX;
        $raw = @file_get_contents($cacheFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $cached = $decoded;
            if ($age < $ttl) { ocg_api_memo_set($memoKey, $decoded); return $decoded; }
            if ($age >= $staleTtl) $cached = null;
        }
    }
    if (ocg_api_is_down()) {
        if ($cached !== null) ocg_api_memo_set($memoKey, $cached);
        return $cached;
    }
    $response = ocg_api_request('GET', '/stats');
    if ($response['ok'] && isset($response['data']['data']) && is_array($response['data']['data'])) {
        @file_put_contents($cacheFile, json_encode($response['data']['data'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
        ocg_api_memo_set($memoKey, $response['data']['data']);
        return $response['data']['data'];
    }
    if ($cached !== null) ocg_api_memo_set($memoKey, $cached);
    return $cached;
}

function ocg_page_sections(string $page): array {
    $GLOBALS['__ocg_api_state'] = ocg_api_state();
    if (isset($GLOBALS['__ocg_api_state']['page_sections'][$page])) {
        return $GLOBALS['__ocg_api_state']['page_sections'][$page];
    }
    $data = ocg_api_content('page-sections', ['page' => $page], 60);
    $sections = is_array($data) ? $data : [];
    $GLOBALS['__ocg_api_state']['page_sections'][$page] = $sections;
    return $sections;
}

/**
 * @param array<string,mixed> $body
 * @return array{ok:bool,status:int,data:array|null}
 */
function ocg_api_post_json(string $path, array $body): array {
    return ocg_api_request('POST', $path, $body);
}

/**
 * @param array<string,string> $fields
 * @param array<string,array{path:string,name:string,mime?:string}> $files
 * @return array{ok:bool,status:int,data:array|null}
 */
function ocg_api_post_multipart(string $path, array $fields, array $files = []): array {
    return ocg_api_request('POST', $path, $fields, $files);
}

function ocg_media_url(mixed $asset): ?string {
    if (!is_array($asset)) return null;
    $url = $asset['url'] ?? null;
    if (!is_string($url) || $url === '') return null;
    if (preg_match('#^https?://#i', $url)) return $url;
    $origin = ocg_api_origin();
    if ($origin && str_starts_with($url, '/')) return $origin . $url;
    return $url;
}
function ocg_page_section(string $page, string $key, array $fallback = []): array {
    foreach (ocg_page_sections($page) as $section) {
        if (($section['sectionKey'] ?? '') === $key) {
            return $section;
        }
    }
    return $fallback;
}

function ocg_status_label(string $status): string {
    $labels = [
        'PROPOSED' => 'Proposed', 'PLANNING' => 'Planning', 'TENDERING' => 'Tendering',
        'AWARDED' => 'Awarded', 'STARTED' => 'Started', 'ONGOING' => 'Ongoing',
        'ON_HOLD' => 'On Hold', 'COMPLETED' => 'Completed', 'CANCELLED' => 'Cancelled',
        'JOB_VACANCY' => 'Job Vacancy', 'BID_TENDER' => 'Bid / Tender',
        'PROCUREMENT_NOTICE' => 'Procurement Notice', 'EXPRESSION_OF_INTEREST' => 'Expression of Interest',
        'CONTRACT_AWARD' => 'Contract Award', 'GENERAL_NOTICE' => 'General Notice',
        'TRAINING' => 'Training Opportunity', 'OTHER' => 'Other',
        'UPCOMING' => 'Upcoming', 'COMPLETED' => 'Completed', 'CANCELLED' => 'Cancelled',
        'OPEN' => 'Open', 'CLOSED' => 'Closed',
    ];
    return $labels[$status] ?? ucwords(strtolower(str_replace('_', ' ', $status)));
}

function ocg_format_date(?string $date, bool $withTime = false): string {
    if (!$date) {
        return '';
    }
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '';
    }
    return date('j M Y' . ($withTime ? ', H:i' : ''), $timestamp);
}

function ocg_excerpt(?string $text, int $length = 150): string {
    $clean = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)) ?? '');
    if (mb_strlen($clean) <= $length) {
        return $clean;
    }
    return rtrim(mb_substr($clean, 0, $length)) . '…';
}

function ocg_kses_post(?string $html): string {
    $allowed = '<p><br><strong><b><em><i><u><s><ul><ol><li><blockquote><h2><h3><h4><h5><h6><a><table><thead><tbody><tr><th><td><span><div><figure><figcaption><img><hr>';
    return strip_tags((string) $html, $allowed);
}

function ocg_project_image(array $project): string {
    $url = ocg_media_url($project['coverImage'] ?? null);
    if ($url) {
        return $url;
    }
    $legacy = [
        'corridor-development' => '12/photo_2025-12-17_14-55-02-1024x768.webp',
        'waliso-integrated-bus-terminal' => '12/waliso-.webp',
        'walmal-river-irrigation' => '12/walmal-1024x576.webp',
        'oromia-supreme-court' => '12/ocg-board-1024x558.webp',
    ];
    return image_url($legacy[$project['slug'] ?? ''] ?? '12/6.1-8.webp');
}