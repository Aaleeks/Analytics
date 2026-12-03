<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AnalyticKey: string implements HasColor, HasLabel
{
    case ProductSearched = 'product.searched';
    case ProductViewed = 'product.viewed';
    case ProductAddedToCart = 'product.added_to_cart';
    case ProductCartUpdated = 'product.cart_updated';
    case ProductRemovedFromCart = 'product.removed_from_cart';
    case CheckoutStarted = 'checkout.started';
    case ProductPurchased = 'product.purchased';
    case OrderCreated = 'order.created';
    case OrderStatusUpdated = 'order.status_updated';
    case UserRegistered = 'user.registered';
    case UserLoggedIn = 'user.logged_in';
    case UserLoggedOut = 'user.logged_out';
    case UserUpdated = 'user.updated';
    case UserDeleted = 'user.deleted';
    case ExceptionRecorded = 'exception.recorded';

    public function getLabel(): string
    {
        return match ($this) {
            self::ProductSearched => 'Búsqueda / Filtro de catálogo',
            self::ProductViewed => 'Producto visto',
            self::ProductAddedToCart => 'Añadido al carrito',
            self::ProductCartUpdated => 'Cantidad actualizada en carrito',
            self::ProductRemovedFromCart => 'Eliminado del carrito',
            self::CheckoutStarted => 'Checkout iniciado',
            self::ProductPurchased => 'Producto comprado',
            self::OrderCreated => 'Pedido creado',
            self::OrderStatusUpdated => 'Estado de envío actualizado',
            self::UserRegistered => 'Usuario registrado',
            self::UserLoggedIn => 'Inicio de sesión',
            self::UserLoggedOut => 'Cierre de sesión',
            self::UserUpdated => 'Perfil actualizado',
            self::UserDeleted => 'Cuenta eliminada',
            self::ExceptionRecorded => 'Excepción registrada',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ProductSearched => 'gray',
            self::ProductViewed => 'info',
            self::ProductAddedToCart, self::ProductCartUpdated => 'primary',
            self::ProductRemovedFromCart => 'warning',
            self::CheckoutStarted => 'warning',
            self::ProductPurchased, self::OrderCreated => 'success',
            self::OrderStatusUpdated => 'info',
            self::UserRegistered, self::UserLoggedIn => 'success',
            self::UserLoggedOut, self::UserUpdated => 'gray',
            self::UserDeleted, self::ExceptionRecorded => 'danger',
        };
    }

    /**
     * Ordered keys representing the product purchase funnel.
     *
     * @return list<self>
     */
    public static function funnelSteps(): array
    {
        return [
            self::ProductSearched,
            self::ProductViewed,
            self::ProductAddedToCart,
            self::CheckoutStarted,
            self::ProductPurchased,
        ];
    }
}
