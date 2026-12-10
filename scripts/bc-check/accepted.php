<?php

declare(strict_types=1);

/**
 * Behaviour changes that have been reviewed and deliberately accepted.
 *
 * bc-check reports any hydration difference as a regression, because it cannot tell
 * an intended change from an accident. Record accepted ones here with the reason and
 * the release they shipped in, so the check goes green again and the next unexpected
 * difference still stands out.
 *
 * Remove an entry once the compared-against tag is newer than the change — at that
 * point both sides agree again and the entry only hides future differences.
 *
 * Keys are corpus labels (see corpus.php).
 *
 * @return array<string, string>
 */

return [
    'MALFORMED durablePowerOfAttorney/null-signer' =>
        'Unreleased: v2.7.6 read a null signer as null because the spec briefly marked it nullable. '
        . 'The spec was corrected on AWS dev, signer is required and not nullable again, so a null '
        . 'signer is a malformed record and throws like a missing one did up to v2.7.5.',
];
