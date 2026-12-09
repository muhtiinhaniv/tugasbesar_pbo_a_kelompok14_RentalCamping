<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\RentalDomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/** Dasar semua controller: membungkus respons JSON dan menerjemahkan exception. */
abstract class ApiController
{
    protected function respond(callable $action, int $status = 200): JsonResponse
    {
        try {
            return response()->json(['data' => $action()], $status);
        } catch (RentalDomainException $e) {
            return response()->json([
                'error' => [
                    'type' => class_basename($e),
                    'message' => $e->getMessage(),
                    'details' => $e->context(),
                ],
            ], $e->httpStatus());
        } catch (ValidationException $e) {
            return response()->json([
                'error' => [
                    'type' => 'ValidationException',
                    'message' => 'Data yang dikirim tidak valid.',
                    'details' => $e->errors(),
                ],
            ], 422);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'error' => ['type' => 'InvalidArgumentException', 'message' => $e->getMessage(), 'details' => []],
            ], 422);
        }
    }
}
