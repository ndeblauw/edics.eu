<?php

use App\Models\Edic;

it('links to the website of EDICs in preparation that have a URL', function () {
    Edic::factory()->create([
        'acronym' => 'READY-EDIC',
        'url' => 'https://ready-edic.eu',
        'status' => 'preparing',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('READY-EDIC')
        ->assertSee('https://ready-edic.eu');
});

it('omits the website link for EDICs in preparation without a URL', function () {
    Edic::factory()->create([
        'acronym' => 'NOURL-EDIC',
        'url' => null,
        'status' => 'preparing',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('NOURL-EDIC')
        ->assertDontSee('Visit Website');
});
