<?php

namespace Modules\Ticketing\Services;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use InvalidArgumentException;

class QrisService
{
    /**
     * Build a dynamic QRIS payload from a static merchant payload.
     *
     * The amount is written to tag 54 and the CRC16 checksum (tag 63) is
     * recalculated. Returns null when no static payload is configured so the
     * booking page can fall back to manual bank transfer instructions.
     */
    public function buildPayload(?string $staticPayload, int $amount): ?string
    {
        $staticPayload = trim((string) $staticPayload);

        if ($staticPayload === '') {
            return null;
        }

        if ($amount < 1) {
            throw new InvalidArgumentException('Nominal QRIS harus lebih dari nol.');
        }

        $entries = $this->parse($staticPayload);
        $entries = array_values(array_filter(
            $entries,
            fn (array $entry): bool => ! in_array($entry[0], ['54', '63'], true),
        ));

        $payload = '';
        $amountInserted = false;

        foreach ($entries as [$tag, $value]) {
            $payload .= $this->tlv($tag, $value);

            if (! $amountInserted && in_array($tag, ['52', '53'], true)) {
                $payload .= $this->tlv('54', (string) $amount);
                $amountInserted = true;
            }
        }

        if (! $amountInserted) {
            $payload .= $this->tlv('54', (string) $amount);
        }

        $payload .= '6304';

        return $payload.$this->crc16($payload);
    }

    public function png(string $data, int $scale = 10): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'scale' => $scale,
            'eccLevel' => QRCode::ECC_M,
        ]);

        return (new QRCode($options))->render($data);
    }

    public function dataUri(string $data, int $scale = 8): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($data, $scale));
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    private function parse(string $payload): array
    {
        $entries = [];
        $offset = 0;
        $length = strlen($payload);

        while ($offset < $length) {
            if ($offset + 4 > $length) {
                throw new InvalidArgumentException('Payload QRIS tidak valid: header TLV terpotong.');
            }

            $tag = substr($payload, $offset, 2);
            $valueLength = substr($payload, $offset + 2, 2);

            if (! ctype_digit($tag) || ! ctype_digit($valueLength)) {
                throw new InvalidArgumentException('Payload QRIS tidak valid: tag atau panjang bukan angka.');
            }

            $valueLength = (int) $valueLength;
            $value = substr($payload, $offset + 4, $valueLength);

            if (strlen($value) !== $valueLength) {
                throw new InvalidArgumentException('Payload QRIS tidak valid: nilai TLV terpotong.');
            }

            $entries[] = [$tag, $value];
            $offset += 4 + $valueLength;
        }

        return $entries;
    }

    private function tlv(string $tag, string $value): string
    {
        return $tag.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
    }

    private function crc16(string $data): string
    {
        $crc = 0xFFFF;

        for ($i = 0; $i < strlen($data); $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) !== 0
                    ? (($crc << 1) ^ 0x1021)
                    : ($crc << 1);

                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
