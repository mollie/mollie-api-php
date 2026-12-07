<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\EmbeddedResourcesContract;
use Mollie\Api\Contracts\ResourceOrigin;
use Mollie\Api\Exceptions\ApiException;
use Mollie\Api\Http\Data\Address;
use Mollie\Api\Http\Data\Money;
use Mollie\Api\Http\Data\PaymentStatusReason;
use Mollie\Api\Http\Requests\DynamicGetRequest;
use Mollie\Api\Http\Requests\UpdatePaymentRequest;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\PaymentMethod;
use Mollie\Api\Types\PaymentStatus;
use Mollie\Api\Types\SequenceType;
use Mollie\Api\Utils\Utility;

/**
 * @property \Mollie\Api\MollieApiClient $connector
 */
class Payment extends BaseResource implements EmbeddedResourcesContract
{
    use HasMode;

    public string $id;

    /**
     * Mode of the payment, either "live" or "test" depending on the API Key that was used.
     */
    public string $mode;

    /**
     * Amount object containing the value and currency.
     */
    public Money $amount;

    /**
     * @deprecated Mollie removes `settlementAmount` from this resource on 2027-01-01. Use the Settlements API or balance transactions instead.
     */
    public ?Money $settlementAmount = null;

    public ?Money $amountRefunded = null;

    public ?Money $amountRemaining = null;

    public ?Money $amountChargedBack = null;

    /**
     * Description of the payment that is shown to the customer during the payment,
     * and possibly on the bank or credit card statement.
     */
    public string $description;

    public PaymentMethod|string|null $method = null;

    /**
     * The status of the payment. Enum case if recognised, raw string for forward-compat.
     */
    public PaymentStatus|string $status = PaymentStatus::Open;

    /**
     * The reason for the status of the payment, when Mollie provides one.
     */
    public ?PaymentStatusReason $statusReason = null;

    public ?string $createdAt = null;

    public ?string $paidAt = null;

    public ?string $canceledAt = null;

    public ?string $expiresAt = null;

    public ?string $failedAt = null;

    /**
     * Only used for banktransfer method. ISO-8601 due date.
     */
    public ?string $dueDate = null;

    /**
     * @deprecated 2024-06-01 The billingEmail field is deprecated. Use the "billingAddress" field instead.
     */
    public ?string $billingEmail = null;

    /**
     * The profile ID this payment belongs to.
     */
    public string $profileId;

    public SequenceType|string|null $sequenceType = null;

    public ?string $redirectUrl = null;

    public ?string $cancelUrl = null;

    public ?string $webhookUrl = null;

    public ?string $mandateId = null;

    public ?string $subscriptionId = null;

    public ?string $orderId = null;

    /**
     * The lines contain the actual items the customer bought.
     *
     * @var array|null
     */
    public ?array $lines = null;

    public ?Address $billingAddress = null;

    public ?Address $shippingAddress = null;

    public ?string $settlementId = null;

    public ?string $locale = null;

    /**
     * @var \stdClass|array|null
     */
    public $metadata;

    /**
     * Details of a successfully paid payment.
     *
     * @var \stdClass|null
     */
    public $details;

    public ?string $restrictPaymentMethodsToCountry = null;

    /**
     * JSON-encoded updatable fields as hydrated from the API, or null when this
     * payment was not hydrated, in which case update() sends every field.
     *
     * @var array<string, string|false>|null
     */
    private ?array $hydratedUpdatableFields = null;

    /**
     * @var \stdClass|null
     */
    public $_links;

    /**
     * @var \stdClass|null
     */
    public $_embedded;

    public ?bool $isCancelable = null;

    public ?Money $amountCaptured = null;

    public ?string $captureMode = null;

    public ?string $captureDelay = null;

    public ?string $captureBefore = null;

    /**
     * The application fee (nested object: { amount: {value,currency}, description }).
     *
     * @var \stdClass|null
     */
    public $applicationFee;

    /**
     * Routing configuration for split payments.
     *
     * @var array|null
     */
    public ?array $routing = null;

    public ?string $authorizedAt = null;

    public ?string $expiredAt = null;

    public ?string $customerId = null;

    public ?string $countryCode = null;

    public function getEmbeddedResourcesMap(): array
    {
        return [
            'captures' => CaptureCollection::class,
            'refunds' => RefundCollection::class,
            'chargebacks' => ChargebackCollection::class,
        ];
    }

    public function isCanceled(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Canceled);
    }

    public function isExpired(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Expired);
    }

    public function isOpen(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Open);
    }

    public function isPending(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Pending);
    }

    public function isAuthorized(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Authorized);
    }

    public function isPaid(): bool
    {
        return ! empty($this->paidAt);
    }

    public function hasRefunds(): bool
    {
        return ! empty($this->_links->refunds);
    }

    public function hasChargebacks(): bool
    {
        return ! empty($this->_links->chargebacks);
    }

    public function isFailed(): bool
    {
        return Utility::equals($this->status, PaymentStatus::Failed);
    }

    public function hasSequenceTypeFirst(): bool
    {
        return Utility::equals($this->sequenceType, SequenceType::First);
    }

    public function hasSequenceTypeRecurring(): bool
    {
        return Utility::equals($this->sequenceType, SequenceType::Recurring);
    }

    public function getCheckoutUrl(): ?string
    {
        if (empty($this->_links->checkout)) {
            return null;
        }

        return $this->_links->checkout->href;
    }

    public function getMobileAppCheckoutUrl(): ?string
    {
        if (empty($this->_links->mobileAppCheckout)) {
            return null;
        }

        return $this->_links->mobileAppCheckout->href;
    }

    public function canBeRefunded(): bool
    {
        return $this->amountRemaining !== null;
    }

    public function canBePartiallyRefunded(): bool
    {
        return $this->canBeRefunded();
    }

    public function getAmountRefunded(): float
    {
        if ($this->amountRefunded) {
            return (float) $this->amountRefunded->value;
        }

        return 0.0;
    }

    public function getAmountRemaining(): float
    {
        if ($this->amountRemaining) {
            return (float) $this->amountRemaining->value;
        }

        return 0.0;
    }

    public function getAmountChargedBack(): float
    {
        if ($this->amountChargedBack) {
            return (float) $this->amountChargedBack->value;
        }

        return 0.0;
    }

    public function hasSplitPayments(): bool
    {
        return ! empty($this->routing);
    }

    /**
     * Retrieve refunds for this payment.
     *
     * This method performs an API request. Prefer embedded refunds when they
     * are already present to avoid one request per payment in loops.
     *
     * @throws ApiException
     * @throws \Mollie\Api\Exceptions\UntrustedUrlException
     */
    public function refunds(): RefundCollection
    {
        if (! isset($this->_links->refunds->href)) {
            return $this->listRefunds();
        }

        return $this
            ->connector
            ->send((new DynamicGetRequest($this->_links->refunds->href))->setHydratableResource(RefundCollection::class));
    }

    /**
     * Retrieve captures for this payment.
     *
     * This method performs an API request. Prefer embedded captures when they
     * are already present to avoid one request per payment in loops.
     *
     * @throws ApiException
     */
    public function getRefund(string $refundId, array $parameters = []): Refund
    {
        return $this->connector->paymentRefunds->getFor($this, $refundId, $parameters, $this->isInTestmode());
    }

    /**
     * Retrieve chargebacks for this payment.
     *
     * This method performs an API request. Prefer embedded chargebacks when
     * they are already present to avoid one request per payment in loops.
     *
     * @throws ApiException
     */
    public function listRefunds(array $parameters = []): RefundCollection
    {
        return $this
            ->connector
            ->paymentRefunds
            ->pageFor(
                $this,
                null,
                null,
                $this->withMode($parameters),
            );
    }

    /**
     * @throws ApiException
     * @throws \Mollie\Api\Exceptions\UntrustedUrlException
     */
    public function captures(): CaptureCollection
    {
        if (! isset($this->_links->captures->href)) {
            return $this->connector->paymentCaptures->pageFor($this, [], $this->isInTestmode());
        }

        return $this
            ->connector
            ->send((new DynamicGetRequest($this->_links->captures->href))->setHydratableResource(CaptureCollection::class));
    }

    /**
     * @throws ApiException
     */
    public function getCapture(string $captureId, array $parameters = []): Capture
    {
        return $this->connector->paymentCaptures->getFor(
            $this,
            $captureId,
            $parameters,
            $this->isInTestmode()
        );
    }

    /**
     * @throws ApiException
     * @throws \Mollie\Api\Exceptions\UntrustedUrlException
     */
    public function chargebacks(): ChargebackCollection
    {
        if (! isset($this->_links->chargebacks->href)) {
            return $this->connector->paymentChargebacks->pageFor($this, $this->withMode());
        }

        return $this
            ->connector
            ->send((new DynamicGetRequest($this->_links->chargebacks->href))->setHydratableResource(ChargebackCollection::class));
    }

    /**
     * @throws ApiException
     */
    public function getChargeback(string $chargebackId, array $parameters = []): Chargeback
    {
        return $this->connector->paymentChargebacks->getFor(
            $this,
            $chargebackId,
            $parameters,
            $this->isInTestmode()
        );
    }

    /**
     * @throws ApiException
     */
    public function refund(array $data): Refund
    {
        return $this->connector->paymentRefunds->createFor($this, $data);
    }

    /**
     * @throws ApiException
     */
    public function update(): Payment
    {
        $fields = $this->updatableFields();

        if ($this->hydratedUpdatableFields !== null) {
            $fields = array_filter(
                $fields,
                fn ($value, $key) => json_encode($value) !== ($this->hydratedUpdatableFields[$key] ?? null),
                ARRAY_FILTER_USE_BOTH
            );
        }

        $updateRequest = (new UpdatePaymentRequest(
            $this->id,
            $fields['description'] ?? null,
            $fields['redirectUrl'] ?? null,
            $fields['cancelUrl'] ?? null,
            $fields['webhookUrl'] ?? null,
            $fields['metadata'] ?? null,
            $fields['method'] ?? null,
            $fields['locale'] ?? null,
            $fields['restrictPaymentMethodsToCountry'] ?? null,
            array_intersect_key($fields, ['dueDate' => true])
        ))->test($this->isInTestmode());

        /** @var Payment */
        return $this
            ->connector
            ->send($updateRequest);
    }

    /**
     * The hydrator sets the origin right after filling the properties, so this
     * records the values update() compares against to send only changed fields.
     *
     * @return $this
     */
    public function setOrigin(?ResourceOrigin $origin)
    {
        $this->hydratedUpdatableFields = array_map('json_encode', $this->updatableFields());

        return parent::setOrigin($origin);
    }

    private function updatableFields(): array
    {
        $fields = [
            'description' => $this->description ?? null,
            'redirectUrl' => $this->redirectUrl,
            'cancelUrl' => $this->cancelUrl,
            'webhookUrl' => $this->webhookUrl,
            'metadata' => (array) $this->metadata,
            'method' => $this->method instanceof PaymentMethod ? $this->method->value : $this->method,
            'locale' => $this->locale,
            'restrictPaymentMethodsToCountry' => $this->restrictPaymentMethodsToCountry,
        ];

        if ($fields['method'] === PaymentMethod::Banktransfer->value) {
            $fields['dueDate'] = $this->dueDate;
        }

        return $fields;
    }

    public function getAmountCaptured(): float
    {
        if ($this->amountCaptured) {
            return (float) $this->amountCaptured->value;
        }

        return 0.0;
    }

    /**
     * @deprecated Mollie removes `settlementAmount` from this resource on 2027-01-01. Use the Settlements API or balance transactions instead.
     */
    public function getSettlementAmount(): float
    {
        if ($this->settlementAmount) {
            return (float) $this->settlementAmount->value;
        }

        return 0.0;
    }

    public function getApplicationFeeAmount(): float
    {
        if ($this->applicationFee) {
            return (float) $this->applicationFee->amount->value;
        }

        return 0.0;
    }
}
