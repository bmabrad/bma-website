<?php

use App\Models\ContactSubmission;

it('has expected fillable attributes', function () {
    $model = new ContactSubmission;

    expect($model->getFillable())->toBe(['name', 'email', 'message', 'ip_address']);
});

it('uses the correct table name', function () {
    $model = new ContactSubmission;

    expect($model->getTable())->toBe('contact_submissions');
});
