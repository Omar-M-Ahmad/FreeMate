<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        Section::make('Client & Details')
                            ->schema([
                                Select::make('client_id')
                                    ->label('Client')
                                    ->relationship('client', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('invoice_number')
                                    ->default('INV-' . date('Y') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT))
                                    ->required()
                                    ->readOnly()
                                    ->columnSpan(1),

                                Select::make('status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'sent' => 'Sent',
                                        'paid' => 'Paid',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->columnSpan(2),

                        Section::make('Dates')
                            ->schema([
                                DatePicker::make('issue_date')
                                    ->default(now())
                                    ->required(),

                                DatePicker::make('due_date')
                                    ->default(now()->addDays(30))
                                    ->required(),
                            ])
                            ->columnSpan(1),
                    ]),

                Section::make('Invoice Items')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Textarea::make('description')
                                    ->rows(1)
                                    ->required()
                                    ->columnSpan(6),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->live(debounce: 300)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $set('total', (float)$get('quantity') * (float)$get('unit_price'));
                                    })
                                    ->columnSpan(2),

                                TextInput::make('unit_price')
                                    ->numeric()
                                    ->required()
                                    ->live(debounce: 300)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $set('total', (float)$get('quantity') * (float)$get('unit_price'));
                                    })
                                    ->columnSpan(2),

                                TextInput::make('total')
                                    ->numeric()
                                    ->readOnly()
                                    ->columnSpan(2),
                            ])
                            ->columns(12)
                            // This listener updates the main totals when items change
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                self::calculateTotals($state, $set);
                            })
                            ->addActionLabel('Add Item'),
                    ]),

                Section::make('Totals & Notes')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('sub_total')
                                    ->label('Sub Total')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(false) // Don't save, we calculate in DB
                                    ->default(0),

                                TextInput::make('tax_amount')
                                    ->label('VAT (15%)')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(false)
                                    ->default(0),

                                TextInput::make('total_amount')
                                    ->label('Grand Total')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated(false)
                                    ->default(0),
                            ]),

                        Textarea::make('notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * Helper function to calculate totals
     */
    protected static function calculateTotals($items, callable $set): void
    {
        $subTotal = 0;

        if (is_array($items)) {
            foreach ($items as $item) {
                $subTotal += (float)($item['total'] ?? 0);
            }
        }

        $taxRate = 15;
        $taxAmount = $subTotal * ($taxRate / 100);
        $totalAmount = $subTotal + $taxAmount;

        $set('sub_total', number_format($subTotal, 2, '.', ''));
        $set('tax_amount', number_format($taxAmount, 2, '.', ''));
        $set('total_amount', number_format($totalAmount, 2, '.', ''));
    }
}
