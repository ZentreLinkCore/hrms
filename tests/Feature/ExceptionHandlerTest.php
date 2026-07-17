<?php

namespace Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class ExceptionHandlerTest extends TestCase
{
    #[Test]
    public function it_renders_custom_database_error_view_for_web_request()
    {
        $request = Request::create('/', 'GET');
        $exception = new QueryException(
            'mysql',
            'select * from users',
            [],
            new \PDOException('SQLSTATE[HY000] [2002] Connection refused')
        );

        $handler = app(ExceptionHandler::class);
        $response = $handler->render($request, $exception);

        $this->assertEquals(500, $response->getStatusCode());
        
        $content = $response->getContent();
        $this->assertStringContainsString('Server Interrupted', $content);
        $this->assertStringContainsString('500', $content);
    }

    #[Test]
    public function it_renders_json_for_api_database_error_request()
    {
        $request = Request::create('/api/some-endpoint', 'GET');
        $request->headers->set('Accept', 'application/json');
        
        $exception = new QueryException(
            'mysql',
            'select * from users',
            [],
            new \PDOException('SQLSTATE[HY000] [2002] Connection refused')
        );

        $handler = app(ExceptionHandler::class);
        $response = $handler->render($request, $exception);

        $this->assertEquals(500, $response->getStatusCode());
        
        $data = json_decode($response->getContent(), true);
        $this->assertEquals('error', $data['status']);
        $this->assertEquals('server_error', $data['error_type']);
        $this->assertEquals('An unexpected server error occurred.', $data['message']);
    }

    #[Test]
    public function it_renders_custom_500_view_for_general_unhandled_web_exception()
    {
        $request = Request::create('/', 'GET');
        $exception = new \RuntimeException('Something went wrong on the server');

        $handler = app(ExceptionHandler::class);
        $response = $handler->render($request, $exception);

        $this->assertEquals(500, $response->getStatusCode());
        
        $content = $response->getContent();
        $this->assertStringContainsString('Server Interrupted', $content);
        $this->assertStringContainsString('500', $content);
    }

    #[Test]
    public function it_renders_json_for_api_general_unhandled_exception()
    {
        $request = Request::create('/api/some-endpoint', 'GET');
        $request->headers->set('Accept', 'application/json');
        
        $exception = new \RuntimeException('Something went wrong on the server');

        $handler = app(ExceptionHandler::class);
        $response = $handler->render($request, $exception);

        $this->assertEquals(500, $response->getStatusCode());
        
        $data = json_decode($response->getContent(), true);
        $this->assertEquals('error', $data['status']);
        $this->assertEquals('server_error', $data['error_type']);
        $this->assertEquals('An unexpected server error occurred.', $data['message']);
    }

    #[Test]
    public function it_renders_custom_404_view_for_not_found_web_request()
    {
        $request = Request::create('/non-existent-fallback-path', 'GET');
        $exception = new NotFoundHttpException('Page not found');

        $handler = app(ExceptionHandler::class);
        $response = $handler->render($request, $exception);

        $this->assertEquals(404, $response->getStatusCode());
        
        $content = $response->getContent();
        $this->assertStringContainsString('Page Lost in Space', $content);
        $this->assertStringContainsString('404', $content);
    }
}
