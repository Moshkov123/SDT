<?php

use App\Exceptions\ApiException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException as BaseValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Всегда JSON для /api/*
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // Не логировать 4xx ApiException
        $exceptions->dontReportWhen(function (Throwable $e) {
            return $e instanceof ApiException && $e->statusCode() < 500;
        });

        // 422 — валидация (рендерим стандартное исключение, без своего класса)
        $exceptions->render(function (BaseValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '422',
                        'message' => 'Переданы некорректные данные.',
                        'details' => $e->errors(),
                    ],
                ], 422);
            }
        });

        // 404
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '404',
                        'message' => 'Ресурс не найден.',
                    ],
                ], 404);
            }
        });

        // 405
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '405',
                        'message' => 'Метод не поддерживается для этого маршрута.',
                    ],
                ], 405);
            }
        });

        // 401
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '401',
                        'message' => 'Требуется аутентификация.',
                    ],
                ], 401);
            }
        });

        // 403
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '403',
                        'message' => 'Доступ запрещён.',
                    ],
                ], 403);
            }
        });

        // 500 — всё остальное
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')
                && ! $e instanceof ApiException
                && ! $e instanceof BaseValidationException
            ) {
                $message = config('app.debug')
                    ? $e->getMessage()
                    : 'Внутренняя ошибка сервера.';

                return response()->json([
                    'success' => false,
                    'error'   => [
                        'code'    => '500',
                        'message' => $message,
                    ],
                ], 500);
            }
        });
    })
    ->create();