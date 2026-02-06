<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\PathItem(
 *   path="/api/ping-doc",
 *   @OA\Get(
 *     summary="Ping doc",
 *     @OA\Response(response=200, description="OK")
 *   )
 * )
 */
final class PingSwaggerDoc {}
