<?php

declare(strict_types=1);

namespace App\Tests\Unit\Controller\Middle;

use App\Controller\Middle\AvailabilityController;
use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Manager\AvailabilityManager;
use App\Security\Voter\AccessVoter;
use Knp\Component\Pager\PaginatorInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Tests unitaires pour le contrôleur AvailabilityController.
 * 
 * Ces tests vérifient le comportement de base et la structure
 * du contrôleur en isolation.
 * 
 * @coversDefaultClass \App\Controller\Middle\AvailabilityController
 */
class AvailabilityControllerTest extends WebTestCase
{
    private AvailabilityController $controller;
    private AvailabilityManager|MockObject $availabilityManager;
    private PaginatorInterface|MockObject $paginator;
    private User $currentUser;
    private Entite $entite;

    protected function setUp(): void
    {
        /** @var AvailabilityManager|MockObject $availabilityManager */
        $this->availabilityManager = $this->createMock(AvailabilityManager::class);
        /** @var PaginatorInterface|MockObject $paginator */
        $this->paginator = $this->createMock(PaginatorInterface::class);

        // Création des entités de test
        $this->entite = new Entite();
        $this->entite->setName('Test Church');

        $this->currentUser = new User();
        $this->currentUser->setEmail('test@example.com');
        $this->currentUser->setEntite($this->entite);

        // Création du contrôleur avec injection des dépendances
        $this->controller = new AvailabilityController(
            $this->availabilityManager,
            $this->paginator
        );
    }

    /**
     * @covers ::__construct
     */
    public function testConstruct(): void
    {
        /** @var AvailabilityManager|MockObject $availabilityManager */
        $availabilityManager = $this->createMock(AvailabilityManager::class);
        /** @var PaginatorInterface|MockObject $paginator */
        $paginator = $this->createMock(PaginatorInterface::class);

        $controller = new AvailabilityController(
            $availabilityManager,
            $paginator
        );

        $this->assertInstanceOf(AvailabilityController::class, $controller);
    }

    /**
     * Test de la structure du contrôleur
     */
    public function testControllerHasCorrectDependencies(): void
    {
        $reflection = new \ReflectionClass(AvailabilityController::class);

        // Vérifier que le contrôleur a un constructeur
        $this->assertTrue($reflection->hasMethod('__construct'));

        // Vérifier les méthodes publiques attendues
        $expectedMethods = [
            'index',
            'new',
            'show',
            'edit',
            'delete',
            'getByMeeting',
            'getUserAvailabilities'
        ];

        foreach ($expectedMethods as $method) {
            $this->assertTrue($reflection->hasMethod($method), "Méthode {$method} manquante");
        }
    }

    /**
     * Test des constantes de la classe
     */
    public function testControllerConstants(): void
    {
        $reflection = new \ReflectionClass(AvailabilityController::class);

        $this->assertTrue($reflection->hasConstant('ITEMS_PER_PAGE'));
        $this->assertEquals(20, $reflection->getConstant('ITEMS_PER_PAGE'));
    }

    /**
     * Test de création d'entités pour les tests
     */
    public function testEntityCreation(): void
    {
        $availability = new Availability();
        $this->assertInstanceOf(Availability::class, $availability);

        $meeting = new Meeting();
        $this->assertInstanceOf(Meeting::class, $meeting);

        $user = new User();
        $this->assertInstanceOf(User::class, $user);

        $entite = new Entite();
        $this->assertInstanceOf(Entite::class, $entite);
    }

    /**
     * Test de la méthode getAccessLevel avec la réflexion
     */
    public function testGetAccessLevelMethodExists(): void
    {
        $reflection = new \ReflectionClass(AvailabilityController::class);

        $this->assertTrue($reflection->hasMethod('getAccessLevel'));

        $method = $reflection->getMethod('getAccessLevel');
        $this->assertTrue($method->isPrivate());
    }

    /**
     * Test des paramètres du constructeur
     */
    public function testConstructorParameters(): void
    {
        $reflection = new \ReflectionClass(AvailabilityController::class);
        $constructor = $reflection->getConstructor();

        $this->assertNotNull($constructor);

        $parameters = $constructor->getParameters();
        $this->assertCount(2, $parameters);

        $this->assertEquals('availabilityManager', $parameters[0]->getName());
        $this->assertEquals('paginator', $parameters[1]->getName());
    }

    /**
     * Test des routes définies sur la classe
     */
    public function testControllerRoutes(): void
    {
        $reflection = new \ReflectionClass(AvailabilityController::class);
        $attributes = $reflection->getAttributes();

        $this->assertNotEmpty($attributes, 'Le contrôleur devrait avoir des attributs de route');
    }

    /**
     * Test de validation des entités de base
     */
    public function testEntityRelations(): void
    {
        $availability = new Availability();
        $availability->setEntite($this->entite);

        $this->assertEquals($this->entite, $availability->getEntite());

        $user = new User();
        $user->setEntite($this->entite);

        $this->assertEquals($this->entite, $user->getEntite());
    }

    /**
     * Test des dépendances injectées
     */
    public function testInjectedDependencies(): void
    {
        $this->assertInstanceOf(MockObject::class, $this->availabilityManager);
        $this->assertInstanceOf(MockObject::class, $this->paginator);
    }

    /**
     * Test de création d'un utilisateur avec entité
     */
    public function testUserWithEntiteCreation(): void
    {
        $entite = new Entite();
        $entite->setName('Test Church Entity');

        $user = new User();
        $user->setEmail('test.user@church.com');
        $user->setEntite($entite);

        $this->assertEquals('test.user@church.com', $user->getEmail());
        $this->assertEquals($entite, $user->getEntite());
        $this->assertEquals('Test Church Entity', $user->getEntite()->getName());
    }

    /**
     * Test de création d'une disponibilité
     */
    public function testAvailabilityCreation(): void
    {
        $availability = new Availability();
        $availability->setEntite($this->entite);
        $availability->setCreatedBy($this->currentUser);

        $this->assertEquals($this->entite, $availability->getEntite());
        $this->assertEquals($this->currentUser, $availability->getCreatedBy());
    }

    /**
     * Test de création d'une réunion
     */
    public function testMeetingCreation(): void
    {
        $meeting = new Meeting();
        $meeting->setEntite($this->entite);

        $this->assertEquals($this->entite, $meeting->getEntite());
    }
}
