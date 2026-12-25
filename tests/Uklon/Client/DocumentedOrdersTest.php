<?php
/**
 * Description of DocumentedOrdersTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests\Uklon\Client;

use Dots\Uklon\Client\Resources\Consts\DisabilityType;
use Dots\Uklon\Client\Resources\PlaceReceiver;
use Dots\Uklon\Client\Resources\Webhook\Order\OrderUpdatesWebhookDTO;
use Dots\Uklon\Client\Resources\Webhook\Order\WebhookOrder;
use Dots\Uklon\Client\Responses\Orders\OrderInfoResponseDTO;
use Dots\Uklon\Client\Responses\Orders\OrdersInfoResponseDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Reads the examples of Uklon's documentation exactly as they are published there.
 * They have a driver and a postpayment, unlike OrderInfoSuccessResponseGenerator.
 */
class DocumentedOrdersTest extends TestCase
{
    public function testReadOrderWebhookExpectsDriverAndPostpayment(): void
    {
        $webhook = OrderUpdatesWebhookDTO::fromArray($this->readExample('order-webhook'));

        /** @var WebhookOrder $item */
        $item = $webhook->getItems()->first();
        $this->assertDocumentedOrder($item->getOrder());
    }

    public function testReadOrderExpectsDriverAndPostpayment(): void
    {
        $this->assertDocumentedOrder(OrderInfoResponseDTO::fromArray($this->readExample('order')));
    }

    #[DataProvider('ordersListsProvider')]
    public function testReadOrdersListExpectsDriverAndPostpayment(string $example): void
    {
        $orders = OrdersInfoResponseDTO::fromArray($this->readExample($example));

        $this->assertDocumentedOrder($orders->getItems()->first());
    }

    public static function ordersListsProvider(): array
    {
        return [
            'active orders' => ['active-orders'],
            'archived orders' => ['archived-orders'],
        ];
    }

    #[DataProvider('disabilityTypesProvider')]
    public function testReadDriverExpectsDisabilityType(string $value, DisabilityType $expected): void
    {
        $data = $this->readExample('order');
        $data['driver']['disability_type'] = $value;

        $driver = OrderInfoResponseDTO::fromArray($data)->getDriver();

        $this->assertEquals($expected, $driver?->getDisabilityType());
        $this->assertEquals($value, $driver?->toArray()['disability_type']);
    }

    public static function disabilityTypesProvider(): array
    {
        return [
            ['none', DisabilityType::NONE],
            ['deaf', DisabilityType::DEAF],
            ['hard_hearing', DisabilityType::HARD_HEARING],
            ['speech_impairments', DisabilityType::SPEECH_IMPAIRMENTS],
            ['movement_disorders', DisabilityType::MOVEMENT_DISORDERS],
        ];
    }

    public function testReadOrderWithoutDriverExpectsNull(): void
    {
        $data = $this->readExample('order');
        unset($data['driver']);

        $this->assertNull(OrderInfoResponseDTO::fromArray($data)->getDriver());
    }

    public function testReadPostpaymentWithoutDetailsExpectsEmptyFields(): void
    {
        $data = $this->readExample('order');
        $data['receivers'][0]['postpayment'] = ['state' => 'initialized'];

        /** @var PlaceReceiver $receiver */
        $receiver = OrderInfoResponseDTO::fromArray($data)->getReceivers()->first();

        $this->assertNull($receiver->getPostpayment()?->getAmount());
        $this->assertNull($receiver->getPostpayment()?->getPaymentUrl());
        $this->assertEquals('initialized', $receiver->getPostpayment()?->getState());
    }

    private function assertDocumentedOrder(OrderInfoResponseDTO $order): void
    {
        $driver = $order->getDriver();
        $this->assertNotNull($driver);
        $this->assertEquals('+380931111111', $driver->getPhone());
        $this->assertEquals(DisabilityType::NONE, $driver->getDisabilityType());

        /** @var PlaceReceiver $receiver */
        $receiver = $order->getReceivers()->first();
        $postpayment = $receiver->getPostpayment();
        $this->assertNotNull($postpayment);
        $this->assertEquals(0, $postpayment->getAmount());
        $this->assertEquals('string', $postpayment->getMerchantId());
        $this->assertEquals('string', $postpayment->getPaymentUrl());
        $this->assertEquals('initialized', $postpayment->getState());
    }

    /**
     * @return array<string, mixed>
     */
    private function readExample(string $name): array
    {
        $json = (string) file_get_contents(__DIR__."/../../Fixtures/documentation/$name.json");

        return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    }
}
