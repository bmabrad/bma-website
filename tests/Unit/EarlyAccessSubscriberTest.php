<?php

use App\Models\EarlyAccessSubscriber;

it('has expected fillable attributes', function () {
    $model = new EarlyAccessSubscriber;

    expect($model->getFillable())->toBe(['email', 'ip_address']);
});

it('uses the correct table name', function () {
    $model = new EarlyAccessSubscriber;

    expect($model->getTable())->toBe('early_access_subscribers');
});
