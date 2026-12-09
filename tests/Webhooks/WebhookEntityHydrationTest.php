<?php

declare(strict_types=1);

namespace Tests\Webhooks;

use DateTimeImmutable;
use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Resources\AnyResource;
use Mollie\Api\Resources\BusinessAccount;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Resources\BusinessAccountTransfer;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Resources\File;
use Mollie\Api\Resources\Report;
use Mollie\Api\Resources\ResourceFactory;
use Mollie\Api\Resources\UnmatchedCreditTransfer;
use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Webhooks\Events\BusinessAccountCreated;
use Mollie\Api\Webhooks\Events\BusinessAccountDraftTransferApproved;
use Mollie\Api\Webhooks\Events\BusinessAccountDraftTransferCreated;
use Mollie\Api\Webhooks\Events\BusinessAccountDraftTransferDeclined;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferBlocked;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferFailed;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferInitiated;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferPendingReview;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferProcessed;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferRequested;
use Mollie\Api\Webhooks\Events\BusinessAccountTransferReturned;
use Mollie\Api\Webhooks\Events\DisputeCreated;
use Mollie\Api\Webhooks\Events\DisputeResolved;
use Mollie\Api\Webhooks\Events\DisputeUpdated;
use Mollie\Api\Webhooks\Events\FileAccepted;
use Mollie\Api\Webhooks\Events\FileFailed;
use Mollie\Api\Webhooks\Events\FileRejected;
use Mollie\Api\Webhooks\Events\ReportCompleted;
use Mollie\Api\Webhooks\Events\ReportFailed;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferExpired;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferMatchCompleted;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferMatched;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferMatchFailed;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferReceived;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferReturnCompleted;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferReturned;
use Mollie\Api\Webhooks\Events\UnmatchedCreditTransferReturnFailed;
use Mollie\Api\Webhooks\SnapshotHydrator;
use Mollie\Api\Webhooks\WebhookEventMapper;
use Mollie\Api\Webhooks\WebhookSnapshotOrigin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Webhook events of the API families added with their endpoints hydrate their
 * embedded entity to the matching resource instead of AnyResource, and keep
 * AnyResource's toArray() so existing webhook code does not break.
 */
class WebhookEntityHydrationTest extends TestCase
{
    public static function events(): array
    {
        return [
            'DisputeCreated' => [DisputeCreated::class, 'dispute', Dispute::class],
            'DisputeResolved' => [DisputeResolved::class, 'dispute', Dispute::class],
            'DisputeUpdated' => [DisputeUpdated::class, 'dispute', Dispute::class],
            'FileAccepted' => [FileAccepted::class, 'file', File::class],
            'FileRejected' => [FileRejected::class, 'file', File::class],
            'FileFailed' => [FileFailed::class, 'file', File::class],
            'BusinessAccountCreated' => [BusinessAccountCreated::class, 'business-account', BusinessAccount::class],
            'BusinessAccountTransferRequested' => [BusinessAccountTransferRequested::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferInitiated' => [BusinessAccountTransferInitiated::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferPendingReview' => [BusinessAccountTransferPendingReview::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferProcessed' => [BusinessAccountTransferProcessed::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferFailed' => [BusinessAccountTransferFailed::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferBlocked' => [BusinessAccountTransferBlocked::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountTransferReturned' => [BusinessAccountTransferReturned::class, 'business-account-transfer', BusinessAccountTransfer::class],
            'BusinessAccountDraftTransferCreated' => [BusinessAccountDraftTransferCreated::class, 'business-account-draft-transfer', BusinessAccountDraftTransfer::class],
            'BusinessAccountDraftTransferApproved' => [BusinessAccountDraftTransferApproved::class, 'business-account-draft-transfer', BusinessAccountDraftTransfer::class],
            'BusinessAccountDraftTransferDeclined' => [BusinessAccountDraftTransferDeclined::class, 'business-account-draft-transfer', BusinessAccountDraftTransfer::class],
            'UnmatchedCreditTransferReceived' => [UnmatchedCreditTransferReceived::class, 'unmatched-credit-transfer', UnmatchedCreditTransfer::class],
            'UnmatchedCreditTransferMatched' => [UnmatchedCreditTransferMatched::class, 'unmatched-credit-transfer', UnmatchedCreditTransfer::class],
            'UnmatchedCreditTransferReturned' => [UnmatchedCreditTransferReturned::class, 'unmatched-credit-transfer', UnmatchedCreditTransfer::class],
            'UnmatchedCreditTransferExpired' => [UnmatchedCreditTransferExpired::class, 'unmatched-credit-transfer', UnmatchedCreditTransfer::class],
            'UnmatchedCreditTransferMatchCompleted' => [UnmatchedCreditTransferMatchCompleted::class, 'unmatched-credit-transfer-action', UnmatchedCreditTransferAction::class],
            'UnmatchedCreditTransferMatchFailed' => [UnmatchedCreditTransferMatchFailed::class, 'unmatched-credit-transfer-action', UnmatchedCreditTransferAction::class],
            'UnmatchedCreditTransferReturnCompleted' => [UnmatchedCreditTransferReturnCompleted::class, 'unmatched-credit-transfer-action', UnmatchedCreditTransferAction::class],
            'UnmatchedCreditTransferReturnFailed' => [UnmatchedCreditTransferReturnFailed::class, 'unmatched-credit-transfer-action', UnmatchedCreditTransferAction::class],
            'ReportCompleted' => [ReportCompleted::class, 'report', Report::class],
            'ReportFailed' => [ReportFailed::class, 'report', Report::class],
        ];
    }

    #[Test]
    #[DataProvider('events')]
    public function embedded_entity_hydrates_to_its_resource(string $eventClass, string $fake, string $resourceClass): void
    {
        $payload = [
            'id' => 'event_GvJ8WHrp5isUdRub9CJyH',
            'type' => $eventClass::type(),
            'entityId' => 'entity_123',
            'createdAt' => '2026-01-01T12:00:00+00:00',
            '_embedded' => ['entity' => MockResponse::ok($fake, 'entity_123')->json()],
        ];

        $event = (new WebhookEventMapper)->processPayload($payload);

        $this->assertInstanceOf($eventClass, $event);
        $resource = $event->asResource(new MockMollieClient);
        $this->assertInstanceOf($resourceClass, $resource);
        $this->assertSame('entity_123', get_object_vars($resource)['id'] ?? null);
        $this->assertInstanceOf(Arrayable::class, $resource);
        $this->assertEquals(
            $this->hydrateAsAnyResource($payload['_embedded']['entity'])->toArray(),
            $resource->toArray(),
            'toArray() must keep returning what AnyResource returned for this webhook entity.'
        );
    }

    private function hydrateAsAnyResource(array $entity): AnyResource
    {
        $client = new MockMollieClient;

        /** @var AnyResource $resource */
        $resource = (new SnapshotHydrator)->hydrate(
            ResourceFactory::create($client, AnyResource::class),
            $entity,
            new WebhookSnapshotOrigin($client, 'event_123', null, new DateTimeImmutable)
        );

        return $resource;
    }
}
