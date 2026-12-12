<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ReportPayment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'test_session_id',
        'invoice_number',
        'amount',
        'currency',
        'status',
        'payment_channel',
        'doku_payment_url',
        'doku_token_id',
        'doku_request_id',
        'paid_at',
        'expires_at',
        'last_payload_json',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'last_payload_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function testSession(): BelongsTo
    {
        return $this->belongsTo(TestSession::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isReusablePending(): bool
    {
        if (! $this->isPending() || empty($this->doku_payment_url)) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->lte(now()->addMinutes(5))) {
            return false;
        }

        return true;
    }

    public function formattedAmount(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    public function formattedPaymentChannel(): string
    {
        $raw = strtoupper(trim((string) $this->payment_channel));
        if ($raw === '') {
            return '-';
        }

        $labels = [
            'VIRTUAL_ACCOUNT_BCA' => 'Virtual Account BCA',
            'VIRTUAL_ACCOUNT_BANK_MANDIRI' => 'Virtual Account Bank Mandiri',
            'VIRTUAL_ACCOUNT_BRI' => 'Virtual Account BRI',
            'VIRTUAL_ACCOUNT_BNI' => 'Virtual Account BNI',
            'VIRTUAL_ACCOUNT_BANK_PERMATA' => 'Virtual Account Bank Permata',
            'VIRTUAL_ACCOUNT_BANK_CIMB' => 'Virtual Account Bank CIMB Niaga',
            'VIRTUAL_ACCOUNT_BANK_DANAMON' => 'Virtual Account Bank Danamon',
            'VIRTUAL_ACCOUNT_BANK_SYARIAH_MANDIRI' => 'Virtual Account Bank Syariah Indonesia (BSI)',
            'VIRTUAL_ACCOUNT_DOKU' => 'Virtual Account DOKU',
            'QRIS' => 'QRIS',
            'EMONEY_OVO' => 'OVO',
            'EMONEY_DANA' => 'DANA',
            'EMONEY_SHOPEE_PAY' => 'ShopeePay',
            'EMONEY_LINKAJA' => 'LinkAja',
            'EMONEY_ISAKU' => 'i.saku',
            'CREDIT_CARD' => 'Kartu Kredit / Debit',
            'JENIUS_PAY' => 'Jenius Pay',
            'OCTO_CLICKS' => 'OCTO Clicks',
            'EPAY_BRI' => 'BRImo / e-Pay BRI',
            'DANAMON_ONLINE_BANKING' => 'Danamon Online Banking',
            'DIRECT_DEBIT_MANDIRI' => 'Direct Debit Mandiri',
            'PERMATA_NET' => 'PermataNet',
            'ONLINE_TO_OFFLINE_ALFA' => 'Alfamart',
            'ONLINE_TO_OFFLINE_INDOMARET' => 'Indomaret',
            'PEER_TO_PEER_KREDIVO' => 'Kredivo',
            'PEER_TO_PEER_AKULAKU' => 'Akulaku',
            'PEER_TO_PEER_INDODANA' => 'Indodana',
            'PEER_TO_PEER_BRI_CERIA' => 'BRI Ceria',
        ];

        return $labels[$raw] ?? Str::headline(strtolower($raw));
    }
}
