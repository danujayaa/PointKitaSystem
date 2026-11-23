<?php

namespace App\Services\Store;

use InvalidArgumentException;

class QrisConverter
{
    public static function toDynamic(string $staticPayload, int $amount): string
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Nominal harus lebih dari 0.');
        }

        $staticPayload = trim($staticPayload);

        self::assertStatic($staticPayload);

        $result = '';

        foreach (self::parse($staticPayload) as [$tag, $value]) {

            // Tag 63 (CRC lama) dan 54 (nominal lama, kalau ada) dibuang.
            if (in_array($tag, ['63', '54'], true)) {
                continue;
            }

            if ($tag === '01') {
                $value = '12';
            }

            $result .= self::tlv($tag, $value);

            // Nominal harus muncul tepat setelah currency (tag 53).
            if ($tag === '53') {
                $result .= self::tlv('54', (string) $amount);
            }
        }

        $result .= '6304';

        return $result . self::crc16($result);
    }

    /**
     * Pastikan string adalah QRIS statis yang utuh:
     * format EMV benar, CRC cocok, dan belum berupa QRIS dinamis.
     *
     * @throws InvalidArgumentException
     */
    public static function assertStatic(string $payload): void
    {
        $payload = trim($payload);

        if (! str_starts_with($payload, '000201') || strlen($payload) < 20) {
            throw new InvalidArgumentException('Isi QR bukan format QRIS yang valid.');
        }

        if (self::crc16(substr($payload, 0, -4)) !== strtoupper(substr($payload, -4))) {
            throw new InvalidArgumentException('CRC QRIS tidak cocok, QR kemungkinan rusak atau terpotong.');
        }

        $tags = array_column(self::parse($payload), 1, 0);

        if (($tags['01'] ?? null) === '12') {
            throw new InvalidArgumentException('QRIS ini sudah dinamis (nominal tetap). Unggah QRIS statis milik merchant.');
        }
    }

    /** Nama merchant dari tag 59, kalau ada. */
    public static function merchantName(string $payload): ?string
    {
        $tags = array_column(self::parse(trim($payload)), 1, 0);

        return $tags['59'] ?? null;
    }

    /** CRC-16/CCITT-FALSE (poly 0x1021, init 0xFFFF) sesuai standar EMVCo. */
    public static function crc16(string $data): string
    {
        $crc = 0xFFFF;

        for ($i = 0, $n = strlen($data); $i < $n; $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000)
                    ? (($crc << 1) ^ 0x1021)
                    : ($crc << 1);

                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    /** @return array<int, array{0:string,1:string}> */
    private static function parse(string $payload): array
    {
        $items = [];
        $i = 0;
        $length = strlen($payload);

        while ($i < $length) {

            if ($i + 4 > $length) {
                throw new InvalidArgumentException('Struktur QRIS tidak valid.');
            }

            $tag = substr($payload, $i, 2);
            $len = (int) substr($payload, $i + 2, 2);

            $items[] = [$tag, substr($payload, $i + 4, $len)];

            $i += 4 + $len;
        }

        return $items;
    }

    private static function tlv(string $tag, string $value): string
    {
        return $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }
}
