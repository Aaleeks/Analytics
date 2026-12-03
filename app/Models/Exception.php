<?php

namespace App\Models;

use App\Enums\AnalyticKey;
use App\Services\AnalyticRecorder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Throwable;

#[Fillable([
    'user_id',
    'exception_class',
    'message',
    'code',
    'file',
    'line',
    'trace',
    'url',
    'method',
    'ip_address',
    'context',
    'is_resolved',
    'resolved_at',
])]
class Exception extends Model
{
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_resolved' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'line' => 'integer',
            'context' => 'array',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Safely persist a throwable exception into the database without throwing secondary errors.
     *
     * @param  array<string, mixed>  $extraContext
     */
    public static function record(Throwable $throwable, array $extraContext = []): ?self
    {
        try {
            $request = app()->bound('request') ? request() : null;

            $requestContext = [];
            if ($request instanceof Request) {
                $requestContext = [
                    'input' => Arr::except($request->all(), [
                        'password',
                        'password_confirmation',
                        'current_password',
                        '_token',
                    ]),
                    'user_agent' => $request->userAgent(),
                ];
            }

            $exceptionRecord = static::query()->create([
                'user_id' => auth()->id(),
                'exception_class' => $throwable::class,
                'message' => $throwable->getMessage() !== '' ? $throwable->getMessage() : class_basename($throwable),
                'code' => (string) $throwable->getCode(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'trace' => mb_substr($throwable->getTraceAsString(), 0, 20000),
                'url' => $request instanceof Request ? $request->fullUrl() : null,
                'method' => $request instanceof Request ? $request->method() : null,
                'ip_address' => $request instanceof Request ? $request->ip() : null,
                'context' => array_filter(array_merge($requestContext, $extraContext), fn (mixed $value): bool => $value !== [] && $value !== null),
            ]);

            app(AnalyticRecorder::class)->record(
                key: AnalyticKey::ExceptionRecorded,
                metadata: [
                    'exception_id' => $exceptionRecord->id,
                    'exception_class' => $exceptionRecord->exception_class,
                ],
            );

            return $exceptionRecord;
        } catch (Throwable) {
            return null;
        }
    }

    public function markAsResolved(): void
    {
        $this->update([
            'is_resolved' => true,
            'resolved_at' => now(),
        ]);
    }
}
