<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\OpenApi(
 *   @OA\Info(
 *     title="Task API",
 *     version="1.0.0"
 *   ),
 *   @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Local"
 *   )
 * )
 */
final class OpenApiSpec {}
