<?php

namespace Tests\Unit\Ticketing;

use Modules\Ticketing\Services\QrisService;
use Tests\TestCase;

class QrisServiceTest extends TestCase
{
    public function test_it_builds_a_dynamic_payload_with_amount_and_checksum(): void
    {
        $staticPayload = '0002010102125204581253033605802ID5908GOA LAWA6011PURBALINGGA6105520566304ABCD';

        $payload = (new QrisService)->buildPayload($staticPayload, 25000);

        $this->assertNotNull($payload);
        $this->assertStringContainsString('540525000', $payload);
        $this->assertMatchesRegularExpression('/6304[0-9A-F]{4}$/', $payload);
        $this->assertSame(1, substr_count($payload, '5405'));
    }

    public function test_it_returns_null_when_static_payload_is_empty(): void
    {
        $this->assertNull((new QrisService)->buildPayload('', 25000));
        $this->assertNull((new QrisService)->buildPayload(null, 25000));
    }

    public function test_it_can_render_a_png_data_uri(): void
    {
        $service = new QrisService;

        $png = $service->png('test-payload', 4);

        $this->assertStringStartsWith("\x89PNG", $png);
        $this->assertStringStartsWith('data:image/png;base64,', $service->dataUri('test-payload', 4));
    }
}
