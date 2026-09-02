<?php
/**
 * Lead form processing endpoint.
 *
 * Behaviour:
 *   - Validates + sanitises server-side (never trusts the client).
 *   - Appends the enquiry to data/leads.csv (outside the web root is better —
 *     see .htaccess, which blocks direct access to /data).
 *   - Optionally emails LEAD_NOTIFY_EMAIL if mail() is available on the host.
 *   - Responds with JSON for fetch(), or redirects back to index for no-JS.
 *
 * INTEGRATION POINT:
 *   Replace `deliver_lead()` with your CRM / email service / WhatsApp API call.
 *   Do not hardcode API keys here — read them from environment variables.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

// Where to send notifications. Defaults to the business inbox.
const LEAD_NOTIFY_EMAIL = EMAIL;
const LEAD_LOG_FILE = __DIR__ . '/../data/leads.csv';

/* -------------------------------------------------------------------------- */

$wantsJson = (
    (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'fetch')
    || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
);

function respond(bool $ok, string $error = '', array $extra = []): never
{
    global $wantsJson;

    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'error' => $error] + $extra, JSON_UNESCAPED_SLASHES);
        exit;
    }

    $target = '/index.php?enquiry=' . ($ok ? 'ok' : 'error') . '#lead-form';
    header('Location: ' . $target, true, 303);
    exit;
}

/* -------------------------------------------------------------------------- */
/*  Method + anti-spam gate                                                   */
/* -------------------------------------------------------------------------- */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

// CSRF
if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    respond(false, 'Your session expired. Please refresh the page and try again.');
}

// Honeypot — real users never fill this.
if (!empty($_POST['company'] ?? '')) {
    // Pretend success so bots don't learn anything.
    respond(true);
}

// Simple per-session rate limit.
$now = time();
$last = (int) ($_SESSION['lead_last_ts'] ?? 0);
if ($now - $last < 20) {
    respond(false, 'Please wait a moment before sending another enquiry.');
}

/* -------------------------------------------------------------------------- */
/*  Validate + sanitise                                                       */
/* -------------------------------------------------------------------------- */

function clean(string $key, int $max = 200): string
{
    $value = trim((string) ($_POST[$key] ?? ''));
    $value = str_replace(["\r", "\n", "\0", "\t"], ' ', $value); // header-injection safety
    $value = preg_replace('/\s+/', ' ', $value) ?? '';
    return mb_substr($value, 0, $max);
}

$name     = clean('name', 80);
$phoneRaw = clean('phone', 20);
$pest     = clean('pest', 40);
$property = clean('property', 40);
$message  = mb_substr(trim(str_replace(["\r\n", "\r"], "\n", (string) ($_POST['message'] ?? ''))), 0, 1000);

$phoneDigits = preg_replace('/\D/', '', $phoneRaw) ?? '';

$errors = [];
if ($name === '' || mb_strlen($name) < 2) {
    $errors[] = 'name';
}
if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
    $errors[] = 'phone';
}
if (!in_array($pest, FORM_PESTS, true)) {
    $errors[] = 'pest';
}
if (!in_array($property, FORM_PROPERTIES, true)) {
    $errors[] = 'property';
}

if ($errors) {
    http_response_code(422);
    respond(false, 'Please check: ' . implode(', ', $errors), ['fields' => $errors]);
}

$_SESSION['lead_last_ts'] = $now;

/* -------------------------------------------------------------------------- */
/*  Persist + deliver                                                         */
/* -------------------------------------------------------------------------- */

$lead = [
    'time' => date('c'),
    'name' => $name,
    'phone' => $phoneDigits,
    'pest' => $pest,
    'property' => $property,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'ua' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 200),
];

$stored = store_lead($lead);
$delivered = deliver_lead($lead);

// As long as we captured the lead somewhere, treat it as success for the user.
respond($stored || $delivered);

/* -------------------------------------------------------------------------- */

function store_lead(array $lead): bool
{
    $dir = dirname(LEAD_LOG_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $new = !file_exists(LEAD_LOG_FILE);
    $fh = @fopen(LEAD_LOG_FILE, 'ab');
    if (!$fh) {
        return false;
    }
    if ($new) {
        fputcsv($fh, ['time', 'name', 'phone', 'pest', 'property', 'message', 'ip', 'ua']);
    }
    fputcsv($fh, array_values($lead));
    fclose($fh);
    return true;
}

function deliver_lead(array $lead): bool
{
    if (!function_exists('mail')) {
        return false;
    }

    $subject = 'New pest control enquiry — ' . $lead['pest'] . ' (' . $lead['property'] . ')';
    $body = "New enquiry from the website:\n\n"
        . "Name:      {$lead['name']}\n"
        . "Mobile:    {$lead['phone']}\n"
        . "Pest:      {$lead['pest']}\n"
        . "Property:  {$lead['property']}\n"
        . "Message:   " . ($lead['message'] !== '' ? $lead['message'] : '—') . "\n\n"
        . "Received:  {$lead['time']}\n";

    $headers = [
        'From: ' . BUSINESS_NAME . ' <no-reply@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost') . '>',
        'Reply-To: ' . $lead['name'] . ' <' . 'centralpestcontrolindiajodhpur@gmail.com' . '>',
        'Content-Type: text/plain; charset=utf-8',
        'X-Mailer: PHP',
    ];

    return @mail(LEAD_NOTIFY_EMAIL, $subject, $body, implode("\r\n", $headers));
}
