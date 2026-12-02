<?php

namespace App\Tests\Controller;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    /** @var string[] */
    private array $emailsToRemove = [];

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    protected function tearDown(): void
    {
        self::ensureKernelShutdown();

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $userRepository = static::getContainer()->get(UserRepository::class);

        foreach ($this->emailsToRemove as $email) {
            $user = $userRepository->findOneBy(['email' => $email]);
            if (null !== $user) {
                $entityManager->remove($user);
                $entityManager->flush();
            }
        }

        self::ensureKernelShutdown();
        parent::tearDown();
    }

    public function testRegisterPageIsPubliclyAccessible(): void
    {
        $this->client->request('GET', '/register');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form');
    }

    public function testRegisterCreatesUserAndLogsIn(): void
    {
        $email = sprintf('register-test-%s@example.com', uniqid());
        $this->emailsToRemove[] = $email;

        $this->client->request('GET', '/register');
        $this->client->submitForm('Créer mon compte', [
            'registration_form[email]' => $email,
            'registration_form[name]' => 'Test',
            'registration_form[plainPassword]' => 'TestPassword123!',
            'registration_form[agreeTerms]' => true,
        ]);

        // L'utilisateur est connecté : la redirection mène vers une page protégée accessible.
        $this->assertResponseRedirects();
        $this->client->followRedirect();
        $this->assertResponseIsSuccessful();

        $user = static::getContainer()->get(UserRepository::class)->findOneBy(['email' => $email]);
        $this->assertNotNull($user, 'Le compte doit être créé en base de données.');
        $this->assertNotSame('TestPassword123!', $user->getPassword(), 'Le mot de passe doit être hashé.');
    }

    public function testRegisterWithExistingEmailShowsError(): void
    {
        $email = sprintf('register-dup-%s@example.com', uniqid());
        $this->emailsToRemove[] = $email;

        $this->client->request('GET', '/register');
        $this->client->submitForm('Créer mon compte', [
            'registration_form[email]' => $email,
            'registration_form[name]' => 'Test',
            'registration_form[plainPassword]' => 'TestPassword123!',
            'registration_form[agreeTerms]' => true,
        ]);

        // Repost avec le même email : UniqueEntity doit rejeter.
        $this->client->request('GET', '/register');
        $this->client->submitForm('Créer mon compte', [
            'registration_form[email]' => $email,
            'registration_form[name]' => 'Test',
            'registration_form[plainPassword]' => 'TestPassword123!',
            'registration_form[agreeTerms]' => true,
        ]);

        $this->assertResponseIsUnprocessable();
        $crawler = $this->client->getCrawler();
        $this->assertStringContainsString(
            'already an account',
            $crawler->filter('form')->text(null, false)
        );
    }

    public function testRegisterWithTooShortPasswordShowsError(): void
    {
        $email = sprintf('register-short-%s@example.com', uniqid());

        $this->client->request('GET', '/register');
        $this->client->submitForm('Créer mon compte', [
            'registration_form[email]' => $email,
            'registration_form[plainPassword]' => 'abc',
            'registration_form[agreeTerms]' => true,
        ]);

        $this->assertResponseIsUnprocessable();
        $this->assertSelectorTextContains('form', 'at least 6 characters');
        self::assertNull(
            static::getContainer()->get(UserRepository::class)->findOneBy(['email' => $email]),
            'Aucun compte ne doit être créé avec un mot de passe trop court.'
        );
    }
}
