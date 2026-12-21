<?php

use App\Actions\GenerateTemporaryPassword;

test('temporary passwords have eight characters and no look-alikes', function () {
    $generateTemporaryPassword = new GenerateTemporaryPassword;

    foreach (range(1, 200) as $ignored) {
        expect($generateTemporaryPassword())->toMatch('/\A[a-hjkmnp-z2-9]{8}\z/');
    }
});

test('temporary passwords differ each time', function () {
    $generateTemporaryPassword = new GenerateTemporaryPassword;

    expect($generateTemporaryPassword())->not->toBe($generateTemporaryPassword());
});
