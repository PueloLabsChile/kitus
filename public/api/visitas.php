<?php
declare(strict_types=1);
// Lecturas de Kitus por día, nota y procedencia. No guarda IP ni identifica a nadie.
// Una lectura = página visible al menos 5 segundos en un navegador (el aviso lo manda Base.astro por POST).
// El contador antiguo (.kitus-visitas.json) queda intacto: contaba también robots.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$archivo = getenv('KITUS_LECTURAS') ?: '/home/geogescl/.kitus-lecturas.json';
$ahora = new DateTimeImmutable('now', new DateTimeZone('America/Santiago'));

function salir(int $codigo, array $datos): void {
  http_response_code($codigo);
  echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}
function rol(): string {
  if (!isset($_COOKIE['kitus_editor'])) return '';   // no se abre sesión a los lectores
  session_name('kitus_editor');
  session_start(['read_and_close' => true]);
  return (string)($_SESSION['kitus_editor']['role'] ?? '');
}
function procedencia(string $host, string $agente): string {
  if (stripos($agente, 'Instagram') !== false) return 'Instagram';
  if (preg_match('/FBAN|FBAV/', $agente)) return 'Facebook';
  $host = strtolower($host);
  if ($host === '') return 'Directo o sin dato';
  if (preg_match('/(^|\.)kitus\.cl$/', $host)) return 'Dentro de Kitus';
  $reglas = [
    'Instagram' => '/(^|\.)instagram\.com$/', 'Facebook' => '/(^|\.)(facebook\.com|fb\.me)$/',
    'WhatsApp' => '/(^|\.)(whatsapp\.com|wa\.me)$/', 'X' => '/^(t\.co|(www\.)?(x|twitter)\.com)$/',
    'Buscadores' => '/(^|\.)(google\.[a-z.]{2,6}|bing\.com|duckduckgo\.com|yahoo\.com|ecosia\.org)$/',
    'Correo' => '/^(mail|outlook|webmail)\./',
  ];
  if ($host === 'mail.google.com') return 'Correo';
  foreach ($reglas as $nombre => $regla) if (preg_match($regla, $host)) return $nombre;
  return 'Otros sitios';
}
/** Devuelve los datos, o null si el archivo existe pero está dañado (no se pisa). */
function leer($h): ?array {
  rewind($h);
  $txt = (string)stream_get_contents($h);
  if (trim($txt) === '') return ['desde' => null, 'dias' => [], 'notas' => [], 'actualizado' => null];
  $d = json_decode($txt, true);
  return is_array($d) && isset($d['dias'], $d['notas']) ? $d : null;
}

if (($_GET['action'] ?? '') === 'summary') {
  if (rol() !== 'jefatura') salir(403, ['ok' => false, 'error' => 'Solo la jefatura puede ver las métricas.']);
  $h = is_file($archivo) ? fopen($archivo, 'r') : null;
  if ($h) { flock($h, LOCK_SH); $d = leer($h); flock($h, LOCK_UN); fclose($h); }
  else $d = ['desde' => null, 'dias' => [], 'notas' => [], 'actualizado' => null];
  if ($d === null) salir(503, ['ok' => false, 'error' => 'El archivo de lecturas está dañado.']);
  $n = in_array($_GET['period'] ?? '', ['7', '30', '90'], true) ? (int)$_GET['period'] : 30;
  $dias = []; $paginas = []; $origen = [];
  for ($i = $n - 1; $i >= 0; $i--) {
    $k = $ahora->modify("-$i days")->format('Y-m-d');
    $x = $d['dias'][$k] ?? [];
    $dias[] = ['fecha' => $k, 'lecturas' => (int)($x['lecturas'] ?? 0), 'visitas' => (int)($x['visitas'] ?? 0)];
    foreach ($x['paginas'] ?? [] as $p => $v) $paginas[$p] = ($paginas[$p] ?? 0) + $v;
    foreach ($x['origen'] ?? [] as $p => $v) $origen[$p] = ($origen[$p] ?? 0) + $v;
  }
  arsort($paginas); arsort($origen);
  $lista = static function (array $a, int $max): array {
    $r = [];
    foreach (array_slice($a, 0, $max, true) as $k => $v) $r[] = ['nombre' => (string)$k, 'n' => $v];
    return $r;
  };
  foreach ($r = $lista($paginas, 20) as $i => $p) $r[$i]['titulo'] = $d['notas'][$p['nombre']] ?? $p['nombre'];
  salir(200, ['ok' => true, 'desde' => $d['desde'], 'actualizado' => $d['actualizado'], 'dias' => $dias, 'paginas' => $r, 'origen' => $lista($origen, 10)]);
}

// --- Registrar una lectura ---
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') salir(200, ['ok' => true]);   // robots y páginas viejas en caché
$agente = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
if (strlen($agente) < 30 || preg_match('/bot|crawl|spider|slurp|headless|preview|scan|python|curl|wget|java\/|go-http|axios|node|lighthouse|facebookexternal/i', $agente)) salir(200, ['ok' => true]);
$sitio = strtolower((string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin'));
$origenHost = parse_url((string)($_SERVER['HTTP_ORIGIN'] ?? ''), PHP_URL_HOST);
$propio = strtolower(explode(':', (string)($_SERVER['HTTP_HOST'] ?? ''))[0]);
if ($sitio !== 'same-origin' || $origenHost !== $propio) salir(200, ['ok' => true]);

$ruta = (string)($_POST['ruta'] ?? '');
if (strlen($ruta) > 220 || !preg_match('#^/([A-Za-z0-9_\-]+/)*$#', $ruta)) salir(200, ['ok' => true]);
if (preg_match('#^/(redaccion|metricas|admin|api)/#', $ruta)) salir(200, ['ok' => true]);
$html = rtrim((string)$_SERVER['DOCUMENT_ROOT'], '/') . $ruta . 'index.html';
if (!is_file($html)) salir(200, ['ok' => true]);   // solo páginas que existen
if (rol() !== '') salir(200, ['ok' => true]);      // el equipo no se cuenta a sí mismo

$h = fopen($archivo, 'c+');
if ($h === false || !flock($h, LOCK_EX)) salir(503, ['ok' => false]);
$d = leer($h);
if ($d === null) { flock($h, LOCK_UN); fclose($h); salir(503, ['ok' => false]); }
$hoy = $ahora->format('Y-m-d');
$nueva = !isset($_COOKIE['kitus_lector']);
$x = $d['dias'][$hoy] ?? ['lecturas' => 0, 'visitas' => 0, 'paginas' => [], 'origen' => []];
$x['lecturas']++;
$x['paginas'][$ruta] = ($x['paginas'][$ruta] ?? 0) + 1;
if ($nueva) {
  $x['visitas']++;
  $o = procedencia((string)($_POST['desde'] ?? ''), $agente);
  $x['origen'][$o] = ($x['origen'][$o] ?? 0) + 1;
}
$d['dias'][$hoy] = $x;
if (!isset($d['notas'][$ruta]) && preg_match('#<title>(.*?)</title>#s', (string)file_get_contents($html, false, null, 0, 4000), $m))
  $d['notas'][$ruta] = preg_replace('/ — Kitus$/iu', '', html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$d['desde'] = $d['desde'] ?? $hoy;
$d['actualizado'] = $ahora->format(DATE_ATOM);
$txt = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
if ($txt !== false) { rewind($h); ftruncate($h, 0); fwrite($h, $txt); fflush($h); }
flock($h, LOCK_UN); fclose($h);
if ($nueva) setcookie('kitus_lector', '1', ['expires' => time() + 86400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
salir(200, ['ok' => true]);
