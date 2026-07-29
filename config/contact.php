<?php

$parseRecipients = static fn (?string $value): array => array_values(array_filter(
    array_map('trim', explode(',', (string) $value)),
    static fn (string $email): bool => filter_var($email, FILTER_VALIDATE_EMAIL) !== false,
));

return [
    'recipients' => [
        'immigration' => $parseRecipients(env('CONTACT_IMMIGRATION_EMAILS')),
        'privacy' => $parseRecipients(env('CONTACT_PRIVACY_EMAILS')),
    ],
];
