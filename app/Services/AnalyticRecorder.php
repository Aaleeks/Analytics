<?php

namespace App\Services;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class AnalyticRecorder
{
    /**
     * Record an application analytic event.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        AnalyticKey|string $key,
        ?Product $product = null,
        ?Order $order = null,
        ?User $user = null,
        array $metadata = [],
        ?Request $request = null,
    ): ?Analytic {
        try {
            $httpRequest = $request ?? (app()->bound('request') ? request() : null);
            $resolvedKey = $key instanceof AnalyticKey ? $key->value : $key;

            $sessionId = null;
            if ($httpRequest instanceof Request && $httpRequest->hasSession()) {
                $sessionId = $httpRequest->session()->getId();
            }

            return Analytic::query()->create([
                'key' => $resolvedKey,
                'user_id' => $user?->id ?? auth()->id(),
                'product_id' => $product?->id,
                'order_id' => $order?->id,
                'session_id' => $sessionId,
                'ip_address' => $httpRequest?->ip(),
                'user_agent' => $httpRequest?->userAgent(),
                'url' => $httpRequest ? mb_substr($httpRequest->fullUrl(), 0, 500) : null,
                'metadata' => $metadata !== [] ? $metadata : null,
            ]);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Record a catalog search/filter step.
     *
     * @param  array<string, mixed>  $filters
     * @param  Collection<int, Product>  $products
     */
    public function recordCatalogSearch(
        array $filters,
        int $resultsCount,
        Collection $products,
        ?Request $request = null,
    ): ?Analytic {
        $singleProduct = $resultsCount === 1 ? $products->first() : null;

        return $this->record(
            key: AnalyticKey::ProductSearched,
            product: $singleProduct,
            metadata: [
                'filters' => array_filter($filters, fn (mixed $value): bool => $value !== null && $value !== '' && $value !== false),
                'results_count' => $resultsCount,
                'product_ids' => $products->pluck('id')->all(),
            ],
            request: $request,
        );
    }
}
