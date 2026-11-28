<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminPageResponse
{
    private const PAGES = [
        'dashboard' => 'admin.dashboard',
        'wallet.index' => 'admin.wallet.index',
        'users.index' => 'admin.admin.Users',
        'bookings.index' => 'admin.bookings.index',
        'bookings.show' => 'admin.bookings.show',
        'cancellations.index' => 'admin.cancellations.index',
        'messages.index' => 'admin.messages.index',
        'messages.show' => 'admin.messages.show',
        'reviews.index' => 'admin.reviews.index',
        'payments.index' => 'admin.payments.index',
        'payments.show' => 'admin.payments.show',
        'applications.index' => 'admin.admin-applications',
        'refunds.index' => 'admin.refunds.index',
        'service-requests.index' => 'admin.service-requests.index',
    ];

    private const ACTIONS = [
        'users.toggle-status' => 'admin.users.toggle-status',
        'users.destroy' => 'admin.users.destroy',
        'bookings.destroy' => 'admin.bookings.destroy',
        'booking-settings.deposit' => 'admin.booking-settings.deposit',
        'cancellations.destroy' => 'admin.cancellations.destroy',
        'messages.update' => 'admin.messages.update',
        'reviews.update' => 'admin.reviews.update',
        'reviews.destroy' => 'admin.reviews.destroy',
        'applications.approved' => 'admin.admin-applications.approved',
        'applications.rejected' => 'admin.admin-applications.rejected',
        'refunds.decide' => 'admin.refunds.decide',
        'service-requests.decide' => 'admin.service-requests.decide',
    ];

    public static function rendersFragment(Request $request): bool
    {
        return $request->routeIs(...array_map(
            static fn (string $name) => 'api.admin.'.$name,
            array_keys(self::PAGES),
        ));
    }

    public static function hasPage(Request $request): bool
    {
        return $request->routeIs(...array_values(self::PAGES))
            && Route::has('api.admin.dashboard');
    }

    public static function browserRoutes(): array
    {
        $routes = Route::getRoutes();
        $result = [];

        foreach (self::PAGES + self::ACTIONS as $name => $webName) {
            $apiName = 'api.admin.'.$name;
            $web = $routes->getByName($webName);
            $api = $routes->getByName($apiName);
            $parameters = [];
            foreach ($web->parameterNames() as $index => $parameter) {
                $parameters[$parameter] = '~param'.$index.'~';
            }

            $result[] = [
                'web' => route($webName, $parameters),
                'api' => route($apiName, array_combine($api->parameterNames(), array_values($parameters))),
                'webMethod' => $web->methods()[0],
                'apiMethod' => $api->methods()[0],
            ];
        }

        return $result;
    }

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->hasSession() && $request->session()->get('locale') === 'en' ? 'en' : 'ar');
        if (self::rendersFragment($request)) {
            app('view')->share('errors', $request->hasSession()
                ? $request->session()->get('errors', new ViewErrorBag)
                : new ViewErrorBag);
            $name = substr($request->route()->getName(), strlen('api.admin.'));
            $webName = self::PAGES[$name];
            $webParameters = Route::getRoutes()->getByName($webName)->parameterNames();
            $request->attributes->set('admin.page_url', route(
                $webName,
                array_combine($webParameters, array_values($request->route()->originalParameters())),
            ));
        }

        $response = $next($request);

        if ($response instanceof RedirectResponse) {
            $session = $request->hasSession() ? $request->session() : app('session.store');
            $error = $session->pull('error');
            if ($error) {
                return response()->json(['message' => __($error)], 422);
            }

            $message = $session->pull('success');
            $location = $response->getTargetUrl();
            $referer = $request->headers->get('referer');
            if ($message && $referer && parse_url($referer, PHP_URL_PATH) !== parse_url($location, PHP_URL_PATH)) {
                $session->flash('success', $message);
            }

            return response()->json([
                'message' => __($message ?? 'تم حفظ التغييرات.'),
                'location' => $location,
            ])->header('Cache-Control', 'no-store');
        }

        $view = method_exists($response, 'getOriginalContent') ? $response->getOriginalContent() : null;
        if ($view instanceof View) {
            return response()->json([
                'html' => $response->getContent(),
            ] + $this->viewData($view))->header('Cache-Control', 'no-store');
        }

        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    private function viewData(View $view): array
    {
        $data = $view->getData();
        $payload = Arr::only($data, ['stats', 'bookingChart', 'statusChart', 'activeCount', 'archivedCount',
            'depositPercentage', 'paidTotal', 'paidCount', 'pendingCount', 'refundedTotal']);

        foreach ($data as $value) {
            if ($value instanceof LengthAwarePaginator) {
                $payload['data'] = $value->getCollection()->map(fn (Model $model) => $this->record($model));
                $payload['pagination'] = [
                    'current_page' => $value->currentPage(),
                    'last_page' => $value->lastPage(),
                    'per_page' => $value->perPage(),
                    'total' => $value->total(),
                ];
                break;
            }
        }

        if (str_ends_with($view->name(), '.show')) {
            foreach (['payment', 'booking', 'message'] as $key) {
                if (($data[$key] ?? null) instanceof Model) {
                    $payload['data'] = $this->record($data[$key]);
                    break;
                }
            }
        }

        return $payload;
    }

    private function record(Model $model): array
    {
        return Arr::only($model->getAttributes(), ['id', 'status', 'role', 'application_status',
            'approval_status', 'booking_id', 'booking_date', 'payment_method', 'amount',
            'rating', 'created_at', 'updated_at']);
    }
}
