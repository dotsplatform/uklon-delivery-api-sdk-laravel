<?php
/**
 * Description of Address.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dots\Uklon\Client\Resources;

use Dots\Data\DTO;

/**
 * Every field may be empty: the details of a postpayment can be set after the order is created.
 */
class Postpayment extends DTO
{
    protected ?float $amount;

    protected ?string $merchant_id;

    protected ?string $payment_url;

    protected ?string $state;

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function getMerchantId(): ?string
    {
        return $this->merchant_id;
    }

    public function getPaymentUrl(): ?string
    {
        return $this->payment_url;
    }

    public function getState(): ?string
    {
        return $this->state;
    }
}
