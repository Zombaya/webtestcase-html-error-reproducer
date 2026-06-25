<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class ErrorControllerTest  extends WebTestCase
{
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
