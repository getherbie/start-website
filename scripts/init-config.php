<?php

declare(strict_types=1);

$target = __DIR__ . '/../site/config/main.php';
if (is_file($target)) {
    return;
}

$replacements = [
    '<plugin_contact_recipient>' => 'test@example.com',
    '<plugin_contact_csrf_secret>' => bin2hex(random_bytes(16)),
    '<plugin_contact_captcha_secret>' => bin2hex(random_bytes(16)),
    // Local mail is caught by the Mailpit service in compose.yml.
    '<plugin_contact_smtp_host>' => 'mailpit',
    '<plugin_contact_smtp_username>' => '',
    '<plugin_contact_smtp_password>' => '',
];

$content = strtr(
    (string) file_get_contents(__DIR__ . '/../site/config/main.dist.php'),
    $replacements,
);

// Mailpit speaks plain SMTP without auth, unlike the production template.
$content = strtr($content, [
    "'port' => 587," => "'port' => 1025,",
    "'auth' => true," => "'auth' => false,",
    "'encryption' => 'tls'," => "'encryption' => '',",
]);

file_put_contents($target, $content);
