<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\Address;
use App\Entity\Entite;
use App\Entity\Organization;
use App\Entity\Packaging;
use App\Entity\Subscription;
use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use App\Enum\StateSubscriptionEnum;
use App\Exception\Subscription\EmailAlreadyExistsException;
use App\Message\NewAccountSubscriptionMessage;
use App\Message\NewSubscriptionAlertAdminMessage;
use App\Repository\SubscriptionRepository;
use App\Service\StripeService;
use App\Service\Subscription\EmailValidationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class SubscriptionManager
{
    public function __construct(
        private readonly StripeService $stripeService,
        private readonly EntityManagerInterface $em,
        private readonly SubscriptionRepository $subscriptionRepository,
        private readonly MessageBusInterface $messageBus,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
        private readonly EmailValidationService $emailValidationService,
    ) {
    }

    /**
     * Creates a new organization by account.
     *
     * @param array{organisation: string, firstname: string, lastname: string, email: string} $data
     *
     * @return array{user: User|null}
     *
     * @throws EmailAlreadyExistsException
     * @throws \Symfony\Component\Messenger\Exception\ExceptionInterface
     */
    public function createNewOrganizationByAccount(array $data): array
    {
        $email = (string) $data['email'];

        // Valider que l'email n'existe pas déjà (principe KISS)
        $validationResult = $this->emailValidationService->validateEmailForSubscription($email);

        if (!$validationResult['valid']) {
            throw new EmailAlreadyExistsException($validationResult['user'], 'Un compte existe déjà avec cet email. Veuillez vous connecter pour souscrire à un abonnement.');
        }

        $organizationName = (string) $data['organisation'];
        $organization = new Organization();
        $organization->setName($organizationName);
        $organization->setDescription('Mettez ici la description de votre organisation.');

        $address = new Address();
        $address->setStreet('...');

        $entite = new Entite();
        $entite->setName($organizationName);
        $entite->setOrganization($organization);
        $entite->setAddress($address);

        $user = new User();
        $user->setEnabled(true);
        $user->setGender(GenderEnum::MAN);
        $user->setEntite($entite);
        $user->setOrganization($organization);
        $user->setUsername($email);
        $user->setEmail($email);
        $user->setFirstName((string) $data['firstname']);
        $user->setLastName((string) $data['lastname']);
        $plainPassword = $this->generatePassword();
        $encodedPassword = $this->userPasswordHasher->hashPassword($user, $plainPassword);
        $user->setPassword($encodedPassword);
        $user->setRole(RoleEnum::ROLE_ADMIN);

        $this->em->persist($organization);
        $this->em->persist($address);
        $this->em->persist($entite);
        $this->em->persist($user);
        $this->em->flush();

        // Send email to the user with the password
        $this->messageBus->dispatch(new NewAccountSubscriptionMessage(
            $user,
            $plainPassword,
            $organization->getName()
        ));

        return [
            'user' => $user,
        ];
    }

    /*     public function generatePassword(int $length = 6): string
    {
        return bin2hex(random_bytes($length / 2));
    } */

    public function generatePassword(int $length = 12): string
    {
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $special = '!@#$%^&*';

        // Garantir au moins un caractère de chaque type
        $password = [
            $lowercase[random_int(0, strlen($lowercase) - 1)],
            $uppercase[random_int(0, strlen($uppercase) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $allCharacters = $lowercase.$uppercase.$numbers.$special;

        while (count($password) < $length) {
            $password[] = $allCharacters[random_int(0, strlen($allCharacters) - 1)];
        }

        shuffle($password);

        return implode('', $password);
    }

    /**
     * @return Subscription[]
     */
    public function getSubscriptionByUser(User $user): array
    {
        return $this->subscriptionRepository->getSubscriptionByUser($user);
    }

    /**
     * @return array{subscriptionId: string, invoiceUrl: string}
     */
    public function createSubscription(
        User $user,
        Packaging $packaging,
        ?string $setupIntentId,
        ?string $paymentMethod = null,
    ): array {
        $response = $this->stripeService->createSubscription($user, $packaging, $setupIntentId, $paymentMethod);

        // Update the user with the subscription
        $this->createSubscriptionEntity($user, $packaging, $response['subscriptionId'], $response['invoiceUrl']);

        // Send admin alert email for new subscription
        $this->messageBus->dispatch(new NewSubscriptionAlertAdminMessage(
            $user,
            $user->getOrganization()->getName(),
            new \DateTime()
        ));

        return [
            'subscriptionId' => $response['subscriptionId'],
            'invoiceUrl' => $response['invoiceUrl'],
        ];
    }

    /**
     * @return array{productId?: string|null, priceId?: string|null}
     *
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function createProductAndPrice(Packaging $packaging): array
    {
        $response = $this->stripeService->createProductAndPrice($packaging);
        $packaging->setStripePrice($response['priceId']);
        $this->em->persist($packaging);
        $this->em->flush();

        return [
            'productId' => $response['productId'],
            'priceId' => $response['priceId'],
        ];
    }

    public function createSubscriptionEntity(
        User $user,
        Packaging $packaging,
        string $subscriptionId,
        string $invoiceUrl,
    ): void {
        $subscription = new Subscription();
        $subscription->setStatus(StateSubscriptionEnum::ACTIVE);
        $subscription->setStartedAt(new \DateTimeImmutable());

        // Calculer la date de fin selon le type d'abonnement
        $isAnnual = false !== stripos($packaging->getName(), 'annuel');
        $interval = $isAnnual ? '+1 year' : '+1 month';
        $subscription->setEndedAt(new \DateTimeImmutable($interval));

        $subscription->setPackaging($packaging);
        $subscription->setUser($user);
        $subscription->setOrganization($user->getOrganization());
        $subscription->setStripeSubscription($subscriptionId);
        $subscription->setInvoiceUrl($invoiceUrl);
        $this->em->persist($subscription);
        $this->em->flush();
    }

    public function getPublicKey(): string
    {
        return $this->stripeService->getPublicKey();
    }

    public function createSetupIntent(?User $user): string
    {
        $stripeCustomerId = $user ? $this->checkCustomer($user) : null;

        return $this->stripeService->createSetupIntent($stripeCustomerId);
    }

    public function createPaymentMethod(User $user): string
    {
        return $this->stripeService->createPaymentMethod($user);
    }

    public function checkCustomer(User $user): string
    {
        $stripeCustomerId = $user->getStripeCustomer();

        if (null === $stripeCustomerId) {
            $stripeCustomerId = $this->stripeService->createCustomer($user);

            if ($stripeCustomerId) {
                $user->setStripeCustomer($stripeCustomerId);
                $this->em->persist($user);
                $this->em->flush();
            } else {
                throw new \RuntimeException('Failed to create Stripe customer.');
            }
        }

        return $stripeCustomerId;
    }
}
