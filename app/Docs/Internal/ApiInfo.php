<?php

namespace App\Docs\Internal;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Laravel Starter Kit - Internal API",
 *     description="API Documentation untuk modul internal. Endpoint ini hanya untuk konsumsi aplikasi internal dan tidak boleh diakses secara publik.",
 *     @OA\Contact(
 *         email="burhan.mafazi@universitaspertamina.ac.id"
 *     ),
 * )
 *
 * @OA\Server(
 *     url="http://localhost/laravel-starter-kit/public/api/v1",
 *     description="Local Server"
 * )
 *
 * @OA\Server(
 *     url="https://your-dev-server.com/api/v1",
 *     description="Development Server"
 * )
 *
 * @OA\Server(
 *     url="https://your-staging-server.com/api/v1",
 *     description="Staging Server"
 * )
 *
 * @OA\Server(
 *     url="https://your-production-server.com/api/v1",
 *     description="Production Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="ApiKeyAuth",
 *     type="apiKey",
 *     in="header",
 *     name="X-API-KEY",
 *     description="API Key untuk autentikasi. Format: laravel_[48_characters]. Hubungi administrator untuk mendapatkan API key."
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="BearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="JWT Bearer Token. Gunakan endpoint /api/v1/auth/login untuk mendapatkan token."
 * )
 *
 * @OA\Tag(name="Auth", description="Autentikasi Pengguna & Token JWT")
 */
class ApiInfo
{
}
