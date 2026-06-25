<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Kernel;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpFoundation\Response;

final class ErrorControllerTest  extends WebTestCase
{
    protected static function getKernelClass(): string
    {
        $kernel = new class('test', true) extends Kernel {
            protected function build(ContainerBuilder $container): void
            {
                parent::build($container);

                // Force using html-error-renderer, avoid configuring it via runtime-detection
                $container->setAlias('error_handler.error_renderer.default', 'error_renderer.html');
            }
        };

        return $kernel::class;
    }


    public function test_404(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', 'http://localhost/this-page-does-not-exist');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);

        // Verify the output is html
        $this->assertStringContainsString("<!DOCTYPE html>\n<html",$client->getResponse()->getContent());
        $this->assertCount(1, $crawler->filter('body'));
    }
}
