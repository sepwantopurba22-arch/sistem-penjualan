<?php

namespace App\Services;

class QrisService
{
    protected string $merchantName;
    protected string $merchantCity;
    protected string $merchantId;
    protected string $currency;

    public function __construct()
    {
        $this->merchantName = config('qris.merchant_name', 'Toko Koperasi');
        $this->merchantCity = config('qris.merchant_city', 'Jakarta');
        $this->merchantId   = config('qris.merchant_id', '0000000000000001');
        $this->currency     = config('qris.currency', 'IDR');
    }

    public function generatePayload(string $transactionCode, float $amount): string
    {
        $payload = '';

        // Payload Format Indicator (00)
        $payload .= $this->tlv('00', '01');

        // Point of Initiation Method (01) - 11 = Static QR, 12 = Dynamic QR
        $payload .= $this->tlv('01', '12');

        // Merchant Account Information - GLOBALLY Unique (26)
        $merchantInfo = '';
        $merchantInfo .= $this->tlv('00', 'ID.CO.QRIS.WQP');  // Application ID
        $merchantInfo .= $this->tlv('01', $this->merchantId);   // Merchant ID
        $merchantInfo .= $this->tlv('02', '5010');              // Store ID
        $payload .= $this->tlv('26', $merchantInfo);

        // Merchant Category Code (52)
        $payload .= $this->tlv('52', '0000');

        // Transaction Currency (53)
        $payload .= $this->tlv('53', $this->currency);

        // Transaction Amount (54)
        $payload .= $this->tlv('54', number_format($amount, 0, '', ''));

        // Tip or Convenience Indicator (55) - 01 = Fixed amount
        // Not used, skip

        // Country Code (58)
        $payload .= $this->tlv('58', 'ID');

        // Merchant Name (59)
        $payload .= $this->tlv('59', $this->merchantName);

        // Merchant City (60)
        $payload .= $this->tlv('60', $this->merchantCity);

        // Additional Data Field Template (62)
        $additionalData = '';
        $additionalData .= $this->tlv('01', $transactionCode); // Reference ID
        $payload .= $this->tlv('62', $additionalData);

        // CRC Placeholder (63) - Will be calculated
        $payload .= '6304';

        // Calculate CRC16 (CCITT-FALSE)
        $crc = $this->crc16($payload);
        $payload .= strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));

        return $payload;
    }

    protected function tlv(string $tag, string $value): string
    {
        $length = strlen($value);
        return $tag . str_pad($length, 2, '0', STR_PAD_LEFT) . $value;
    }

    protected function crc16(string $data): int
    {
        $crc = 0xFFFF;

        for ($i = 0; $i < strlen($data); $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = ($crc << 1) ^ 0x1021;
                } else {
                    $crc <<= 1;
                }
                $crc &= 0xFFFF;
            }
        }

        return $crc;
    }

    public function getMerchantName(): string
    {
        return $this->merchantName;
    }

    public function getExpirySeconds(): int
    {
        return config('qris.expiry_seconds', 300);
    }
}
