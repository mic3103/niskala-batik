<?php

namespace App\Services;

use InvalidArgumentException;

class QrisPayload
{
    private const BASE_PAYLOAD = '00020101021126610014COM.GO-JEK.WWW01189360091433783996380210G3783996380303UMI51440014ID.CO.QRIS.WWW0215ID10264973406810303UMI5204899953033605802ID5924Anugrah Tritunggal Multi6005DEPOK61051645262140703A011103621630419DC';

    public function forAmount(int $amount): string
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Nominal QRIS harus lebih dari nol.');
        }

        $formattedAmount = number_format($amount, 2, '.', '');
        if (strlen($formattedAmount) > 13) {
            throw new InvalidArgumentException('Nominal melebihi batas QRIS.');
        }

        $fields = $this->parse(substr(self::BASE_PAYLOAD, 0, -8));
        $dynamicFields = [];

        foreach ($fields as [$tag, $value]) {
            if ($tag === '01') {
                $value = '12';
            }

            if ($tag === '58') {
                $dynamicFields[] = ['54', $formattedAmount];
            }

            $dynamicFields[] = [$tag, $value];
        }

        $body = $this->serialize($dynamicFields);
        $checksumInput = $body.'6304';

        return $checksumInput.sprintf('%04X', $this->crc16($checksumInput));
    }

    /**
     * @return list<array{string, string}>
     */
    private function parse(string $payload): array
    {
        $fields = [];
        $offset = 0;

        while ($offset < strlen($payload)) {
            $tag = substr($payload, $offset, 2);
            $lengthValue = substr($payload, $offset + 2, 2);
            if (strlen($tag) !== 2 || ! ctype_digit($tag) || ! ctype_digit($lengthValue)) {
                throw new InvalidArgumentException('Format QRIS dasar tidak valid.');
            }

            $length = (int) $lengthValue;
            $value = substr($payload, $offset + 4, $length);
            if (strlen($value) !== $length) {
                throw new InvalidArgumentException('Panjang data QRIS dasar tidak valid.');
            }

            $fields[] = [$tag, $value];
            $offset += 4 + $length;
        }

        return $fields;
    }

    /**
     * @param  list<array{string, string}>  $fields
     */
    private function serialize(array $fields): string
    {
        $payload = '';

        foreach ($fields as [$tag, $value]) {
            $length = strlen($value);
            if ($length > 99) {
                throw new InvalidArgumentException('Field QRIS melebihi panjang yang diizinkan.');
            }

            $payload .= $tag.str_pad((string) $length, 2, '0', STR_PAD_LEFT).$value;
        }

        return $payload;
    }

    private function crc16(string $payload): int
    {
        $crc = 0xFFFF;

        for ($index = 0; $index < strlen($payload); $index++) {
            $crc ^= ord($payload[$index]) << 8;
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) !== 0 ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return $crc;
    }
}
