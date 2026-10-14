<?php

namespace Tests\Feature\Messages;

use App\Http\Controllers\employee\MessagesController;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use ReflectionMethod;

/**
 * The messaging controller turns every exception into JSON. Only an exception a handler threw on purpose
 * (`new \Exception($message, <http status>)`) may show its message; anything else is a bug or an outage
 * whose text carries SQL, hosts or file paths, so it is logged and answered with a fixed message.
 */
class ErrorResponseMappingTest extends MessagesFeatureTestCase
{
    private const FIXED = 'Something went wrong. Please try again.';

    private function respond(\Throwable $e, int $default = 500): array
    {
        $method = new ReflectionMethod(MessagesController::class, 'errorResponse');
        $response = $method->invoke(new MessagesController(), $e, $default);

        return [$response->getStatusCode(), $response->getData(true)];
    }

    #[Test]
    public function a_deliberate_refusal_keeps_its_message_and_its_status(): void
    {
        $this->assertSame([403, ['success' => false, 'message' => 'Permission denied.']], $this->respond(new \Exception('Permission denied.', 403)));
        $this->assertSame([422, ['success' => false, 'message' => 'A message needs text or an attachment.']], $this->respond(new \Exception('A message needs text or an attachment.', 422)));
        $this->assertSame([404, ['success' => false, 'message' => 'Conversation not found']], $this->respond(new \Exception('Conversation not found', 404)));
    }

    #[Test]
    public function a_refusal_without_a_usable_status_answers_with_the_status_of_the_endpoint(): void
    {
        $this->assertSame([500, ['success' => false, 'message' => 'Recipient is required']], $this->respond(new \Exception('Recipient is required')));
        $this->assertSame([400, ['success' => false, 'message' => 'Recipient is required']], $this->respond(new \Exception('Recipient is required'), 400));
        $this->assertSame([400, ['success' => false, 'message' => 'odd code']], $this->respond(new \Exception('odd code', 7), 400));
        $this->assertSame([400, ['success' => false, 'message' => 'odd code']], $this->respond(new \Exception('odd code', 600), 400));
    }

    #[Test]
    public function a_missing_model_is_a_404_without_the_model_name(): void
    {
        $e = (new ModelNotFoundException())->setModel(\App\Models\Message::class, [5]);

        [$status, $body] = $this->respond($e);

        $this->assertSame(404, $status);
        $this->assertSame(['success' => false, 'message' => 'Not found'], $body);
    }

    #[Test]
    public function a_lock_timeout_asks_the_user_to_try_again_with_a_503(): void
    {
        [$status, $body] = $this->respond(new LockTimeoutException());

        $this->assertSame(503, $status);
        $this->assertSame(['success' => false, 'message' => 'Please try again.'], $body);
    }

    public static function unexpectedFailures(): array
    {
        return [
            'a cache or redis outage'        => [fn () => new \RuntimeException('Connection refused [tcp://10.0.0.5:6379]', 111), '10.0.0.5'],
            'a php warning turned exception' => [fn () => new \ErrorException('Undefined array key "x" in /var/www/app/Foo.php on line 12'), '/var/www'],
            'a type error'                   => [fn () => new \TypeError('strtolower(): Argument #1 ($string) must be of type string, array given'), 'strtolower'],
            'an exception subclass'          => [fn () => new \LogicException('internal invariant broken at Foo::bar'), 'invariant'],
            'an invalid argument'            => [fn () => new \InvalidArgumentException('Unsupported cast type [secret]', 400), 'secret'],
        ];
    }

    #[Test]
    #[DataProvider('unexpectedFailures')]
    public function an_unexpected_failure_is_logged_and_answered_with_a_fixed_message(callable $make, string $leak): void
    {
        Log::spy();

        [$status, $body] = $this->respond($make());

        $this->assertSame(500, $status);
        $this->assertSame(['success' => false, 'message' => self::FIXED], $body);
        $this->assertStringNotContainsString($leak, json_encode($body));
        Log::shouldHaveReceived('error')->once();
    }

    #[Test]
    public function a_database_error_with_a_string_sqlstate_code_is_a_fixed_500_not_a_type_error(): void
    {
        Log::spy();

        $pdo = new class('SQLSTATE[42S22]: Column not found: 1054 Unknown column \'secret_col\' in \'field list\'') extends \PDOException {
            protected $code = '42S22';
        };
        $query = new QueryException('mysql', 'select secret_col from messages where id = ?', [7], $pdo);

        foreach ([$query, $pdo] as $e) {
            [$status, $body] = $this->respond($e);

            $this->assertSame(500, $status);
            $this->assertSame(['success' => false, 'message' => self::FIXED], $body);
            $this->assertStringNotContainsStringIgnoringCase('sql', json_encode($body));
            $this->assertStringNotContainsString('secret_col', json_encode($body));
        }
    }

    #[Test]
    public function validation_and_prepared_http_responses_keep_their_own_status_and_message(): void
    {
        $validation = ValidationException::withMessages(['name' => ['The name field is required.']]);
        [$status, $body] = $this->respond($validation);
        $this->assertSame(422, $status);
        $this->assertSame(['name' => ['The name field is required.']], $body['errors']);
        $this->assertFalse($body['success']);

        $http = new HttpResponseException(response()->json(['message' => 'Only the approver can do this.'], 403));
        $this->assertSame([403, ['success' => false, 'message' => 'Only the approver can do this.']], $this->respond($http));
    }

    #[Test]
    public function a_type_error_inside_a_controller_method_is_answered_in_json_not_by_the_framework_page(): void
    {
        Log::spy();
        $user = $this->makeAccount();

        // `role[]=x` reaches strtolower() as an array: a TypeError, which `catch (\Exception)` never saw.
        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/employee/messages/conversations/1/members/2/role', ['role' => ['x']]);

        $response->assertStatus(500)->assertExactJson(['success' => false, 'message' => self::FIXED]);
        $this->assertStringNotContainsString('strtolower', $response->getContent());
    }

    #[Test]
    public function no_controller_method_still_catches_only_exception(): void
    {
        $source = file_get_contents((new \ReflectionClass(MessagesController::class))->getFileName());

        $this->assertSame(0, preg_match_all('/catch \(\\\\Exception \$e\)/', $source), 'every method catches \\Throwable so a TypeError reaches errorResponse');
    }
}
