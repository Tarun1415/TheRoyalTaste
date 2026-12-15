<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Accepted = 'accepted';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case Served = 'served';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Placed => 'Order Placed',
            self::Accepted => 'Accepted',
            self::Preparing => 'Preparing',
            self::Ready => 'Ready to Serve',
            self::Served => 'Served',
            self::Rejected => 'Rejected',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Placed => in_array($next, [self::Accepted, self::Rejected], true),
            self::Accepted => in_array($next, [self::Preparing, self::Rejected], true),
            self::Preparing => in_array($next, [self::Ready], true),
            self::Ready => in_array($next, [self::Served], true),
            self::Served, self::Rejected => false,
        };
    }
}
