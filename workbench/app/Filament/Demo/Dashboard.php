<?php

declare(strict_types=1);

namespace Workbench\App\Filament\Demo;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

/**
 * A realistic dashboard for documentation screenshots and share cards (see focus.php). Everything on it is
 * fixed, so it renders identically on every build: no models, dates or random values. Its contained sections
 * are the ledges creatures rest on.
 */
class Dashboard extends BaseDashboard implements HasTable
{
    use InteractsWithTable;

    /** @var array<string, array{0: string, 1: string, 2: string}> */
    private const array STATS = [
        'Revenue' => ['$48,210', 'Up 12% this month', 'success'],
        'Orders' => ['1,284', '86 waiting to ship', 'warning'],
        'Customers' => ['312', '24 new this month', 'success'],
    ];

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema(collect(self::STATS)->map(fn (array $stat, string $label): Section => Section::make($label)
                        ->schema([
                            Text::make($stat[0])->size(TextSize::Large)->weight(FontWeight::Bold),
                            Text::make($stat[1])->color($stat[2]),
                        ]))->values()->all()),
                Section::make('Recent orders')
                    ->schema([EmbeddedTable::make()]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => [
                1042 => ['number' => '#1042', 'customer' => 'Ada Lovelace', 'status' => 'Shipped', 'total' => '$129.00'],
                1041 => ['number' => '#1041', 'customer' => 'Grace Hopper', 'status' => 'Processing', 'total' => '$64.50'],
                1040 => ['number' => '#1040', 'customer' => 'Alan Turing', 'status' => 'Shipped', 'total' => '$212.75'],
                1039 => ['number' => '#1039', 'customer' => 'Katherine Johnson', 'status' => 'Delivered', 'total' => '$38.20'],
            ])
            ->columns([
                TextColumn::make('number')->label('Order'),
                TextColumn::make('customer'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Processing' => 'warning',
                        'Shipped' => 'info',
                        default => 'success',
                    }),
                TextColumn::make('total')->alignEnd(),
            ])
            ->paginated(false);
    }
}
