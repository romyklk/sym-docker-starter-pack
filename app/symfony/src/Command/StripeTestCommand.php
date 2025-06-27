<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Packaging;
use App\Entity\User;
use App\Manager\SubscriptionManager;
use App\Repository\PackagingRepository;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * php bin/console app:stripe:test --customer --user-email=john@gmail.com
 * php bin/console app:stripe:test --product-price --packaging-id=1
 * php bin/console app:stripe:test --subscription --user-email=john@gmail.com --packaging-id=2.
 */
#[AsCommand(
    name: 'app:stripe:test',
    description: 'Test Stripe operations: create customer, product/price, or subscription.',
)]
class StripeTestCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly PackagingRepository $packagingRepository,
        private readonly SubscriptionManager $subscriptionManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('customer', null, InputOption::VALUE_NONE, 'Create a Stripe customer')
            ->addOption('product-price', null, InputOption::VALUE_NONE, 'Create a Stripe product and price')
            ->addOption('subscription', null, InputOption::VALUE_NONE, 'Create a Stripe subscription')
            ->addOption('user-email', null, InputOption::VALUE_REQUIRED, 'Email of the user')
            ->addOption('packaging-id', null, InputOption::VALUE_REQUIRED, 'ID of the packaging')
            ->addOption('setup-intent-id', null, InputOption::VALUE_OPTIONAL, 'Setup intent ID (for subscription)');
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        return match (true) {
            $input->getOption('customer') => $this->handleCustomerCreation($input, $output),
            $input->getOption('product-price') => $this->handleProductAndPriceCreation($input, $output),
            $input->getOption('subscription') => $this->handleSubscriptionCreation($input, $output),
            default => $this->handleNoOptionProvided($output),
        };
    }

    private function handleCustomerCreation(InputInterface $input, OutputInterface $output): int
    {
        $user = $this->getUser($input, $output);
        if (!$user instanceof User) {
            return Command::FAILURE;
        }

        $customerId = $this->subscriptionManager->checkCustomer($user);
        $output->writeln("✅ Stripe Customer ID: <info>$customerId</info>");

        return Command::SUCCESS;
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    private function handleProductAndPriceCreation(InputInterface $input, OutputInterface $output): int
    {
        $packaging = $this->getPackaging($input, $output);
        if (!$packaging instanceof Packaging) {
            return Command::FAILURE;
        }

        $result = $this->subscriptionManager->createProductAndPrice($packaging);
        $output->writeln("✅ Stripe Product ID: <info>{$result['productId']}</info>");
        $output->writeln("✅ Stripe Price ID: <info>{$result['priceId']}</info>");

        return Command::SUCCESS;
    }

    private function handleSubscriptionCreation(InputInterface $input, OutputInterface $output): int
    {
        $user = $this->getUser($input, $output);
        $packaging = $this->getPackaging($input, $output);

        if (!$user instanceof User || !$packaging instanceof Packaging) {
            $output->writeln('<error>--user-id, --packaging-id are required for subscription</error>');

            return Command::FAILURE;
        }

        $paymentMethod = $this->subscriptionManager->createPaymentMethod($user);

        $result = $this->subscriptionManager->createSubscription(
            $user,
            $packaging,
            null,
            $paymentMethod
        );

        $output->writeln("✅ Subscription ID: <info>{$result['subscriptionId']}</info>");
        $output->writeln("📄 Invoice URL: <info>{$result['invoiceUrl']}</info>");

        return Command::SUCCESS;
    }

    private function getUser(InputInterface $input, OutputInterface $output): ?User
    {
        $userEmail = $input->getOption('user-email');
        if (!$userEmail) {
            $output->writeln('<error>--user-email is required</error>');

            return null;
        }

        $user = $this->userRepository->findOneBy(['email' => $userEmail]);
        if (!$user instanceof User) {
            $output->writeln("<error>User with Email $userEmail not found.</error>");
        }

        return $user;
    }

    private function getPackaging(InputInterface $input, OutputInterface $output): ?Packaging
    {
        $packagingId = $input->getOption('packaging-id');
        if (!$packagingId) {
            $output->writeln('<error>--packaging-id is required</error>');

            return null;
        }

        $packaging = $this->packagingRepository->find($packagingId);
        if (!$packaging instanceof Packaging) {
            $output->writeln("<error>Packaging with ID $packagingId not found.</error>");
        }

        return $packaging;
    }

    private function handleNoOptionProvided(OutputInterface $output): int
    {
        $output->writeln('<error>Please provide at least one operation: --customer, --product-price, or --subscription</error>');

        return Command::FAILURE;
    }
}
