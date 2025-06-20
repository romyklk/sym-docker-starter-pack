<?php

namespace App\Service\Stripe;

use App\Entity\Packaging;
use App\Entity\User;
use App\Service\Stripe\Interface\SubscriptionCreatorInterface;
use Stripe\Invoice;
use Stripe\Subscription;

class SubscriptionCreator implements SubscriptionCreatorInterface
{
    public function __construct(private readonly string $secretKey)
    {
    }

    /**
     * @return array{subscriptionId: string, invoiceUrl: string}
     *
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function createSubscription(User $user, Packaging $packaging, ?string $paymentMethodId, ?string $paymentMethodManuel): array
    {
        $stripe = StripeClientSingleton::getInstance($this->secretKey);
        $paymentMethodId = !is_null($paymentMethodId) ? $paymentMethodId : 'pm_1RbA58PCGGwqpXc3U5yEeUM6';

        // Assure-toi que l’utilisateur a un customer Stripe ID
        $customer = $user->getStripeCustomer();

        // 1. Créer un customer Stripe si l'utilisateur n'en a pas
        if (!$customer) {
            $email = $user->getEmail();
            $name = $user->getUserIdentifier();

            if (!$email || !$name) {
                throw new \InvalidArgumentException('User must have a valid email and name to create a Stripe customer.');
            }

            $customerObj = $stripe->customers->create([
                'email' => $email,
                'name' => $name,
                'address' => [
                    'country' => 'FR',
                ],
            ]);
            $customer = $customerObj->id;
            $user->setStripeCustomer($customer);
        }

        // 2. Attacher le payment method au customer
        $stripe->paymentMethods->attach(
            $paymentMethodId,
            ['customer' => $customer]
        );

        // 3. Mettre à jour le customer avec le payment method par défaut
        $stripe->customers->update($customer, [
            'invoice_settings' => [
                'default_payment_method' => $paymentMethodId,
            ],
        ]);

        $priceId = $packaging->getStripePrice();
        if (!$priceId) {
            throw new \InvalidArgumentException('Stripe price ID must not be null.');
        }

        // 4. Créer la subscription
        $subscription = $stripe->subscriptions->create([
            'customer' => $customer,
            'items' => [[
                'price' => $priceId,
            ]],
            'default_payment_method' => $paymentMethodId,
            // 'payment_behavior' => 'default_incomplete',
            // 'collection_method' => 'charge_automatically',
            // 'expand' => ['latest_invoice.payment_intent'],
        ]);

        if (!$subscription->latest_invoice) {
            throw new \RuntimeException('Stripe subscription did not return a latest invoice.');
        }

        return [
            'subscriptionId' => $subscription->id,
            'invoiceUrl' => $this->getInvoiceUrl($subscription),
        ];
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function getInvoiceUrl(Subscription $subscription): string
    {
        $stripe = StripeClientSingleton::getInstance($this->secretKey);

        $invoiceId = $subscription->latest_invoice;

        if (!is_string($invoiceId)) {
            throw new \RuntimeException('Expected invoice ID as string.');
        }

        $invoice = $stripe->invoices->retrieve($invoiceId);

        return $invoice->invoice_pdf ?? '';
    }
}
