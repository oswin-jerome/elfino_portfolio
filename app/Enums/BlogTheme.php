<?php

namespace App\Enums;

enum BlogTheme: string
{
    case BidForABun = 'bid-for-a-bun';
    case MiraclesOfJesus = 'miracles-of-jesus';
    case Sermons = 'sermons';

    public function label(): string
    {
        return match ($this) {
            self::BidForABun => 'Bid for a Bun',
            self::MiraclesOfJesus => 'Miracles of Jesus',
            self::Sermons => 'Sermons',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BidForABun => 'Sweet stories, recipes, and joyful moments baked with love.',
            self::MiraclesOfJesus => 'Testimonies and reflections on the wonders of Christ.',
            self::Sermons => 'Messages of faith, hope, and grace from the heart.',
        };
    }

    public function accentClass(): string
    {
        return match ($this) {
            self::BidForABun => 'theme-bun',
            self::MiraclesOfJesus => 'theme-miracles',
            self::Sermons => 'theme-sermons',
        };
    }

    /**
     * @return list<self>
     */
    public static function all(): array
    {
        return self::cases();
    }
}
