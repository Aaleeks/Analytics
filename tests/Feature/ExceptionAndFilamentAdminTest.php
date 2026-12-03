<?php

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Exception as ExceptionRecord;
use App\Models\User;

test('recording a throwable stores it and records an analytic', function (): void {
    $record = ExceptionRecord::record(new RuntimeException('Algo ha fallado'), ['stage' => 'test']);

    expect($record)->not->toBeNull()
        ->and($record->exception_class)->toBe(RuntimeException::class)
        ->and($record->message)->toBe('Algo ha fallado')
        ->and($record->context['stage'])->toBe('test')
        ->and($record->is_resolved)->toBeFalse();

    expect(Analytic::query()->where('key', AnalyticKey::ExceptionRecorded->value)->count())->toBe(1);
});

test('an exception can be marked as resolved', function (): void {
    $record = ExceptionRecord::record(new RuntimeException('Error'));

    $record->markAsResolved();

    expect($record->fresh())
        ->is_resolved->toBeTrue()
        ->resolved_at->not->toBeNull();
});

test('guests are redirected from the admin panel', function (): void {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('non admin users cannot access the admin panel', function (): void {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

test('admin users can see the dashboard and analytics pages', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($admin)->get('/admin/analytics')->assertOk();
    $this->actingAs($admin)->get('/admin/exceptions')->assertOk();
});
