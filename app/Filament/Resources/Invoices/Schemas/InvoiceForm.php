<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // 1. Header Section: Invoice Details & Dates
                Section::make('Invoice Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('client_id')
                                    ->label('Client')
                                    ->relationship('client', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->columnSpan(2),

                                TextInput::make('invoice_number')
                                    ->label('Invoice Number')
                                    ->disabled()
                                    ->dehydrated(false)  // Prevent saving the disabled value
                                    ->visibleOn('edit'),

                                Select::make('status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'sent' => 'Sent',
                                        'paid' => 'Paid',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->default('draft')
                                    ->required(),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),

                Section::make('Dates')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DatePicker::make('issue_date')
                                    ->default(now())
                                    ->required(),

                                DatePicker::make('due_date')
                                    ->default(now()->addDays(30))
                                    ->required(),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(), // Makes it collapsible to save space

                // 2. Main Content Grid: Split into Items (Left) and Summary (Right)
                Grid::make(3) // Create a grid with 3 columns
                    ->schema([

                        // Left Side: Invoice Items (Takes 2 out of 3 columns = 66% width)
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
                                                $set('total', (float) $get('quantity') * (float) $get('unit_price'));
                                            })
                                            ->columnSpan(2),

                                        TextInput::make('unit_price')
                                            ->numeric()
                                            ->required()
                                            ->live(debounce: 300)
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                $set('total', (float) $get('quantity') * (float) $get('unit_price'));
                                            })
                                            ->columnSpan(2),

                                        TextInput::make('total')
                                            ->numeric()
                                            ->readOnly()
                                            ->columnSpan(2),
                                    ])
                                    ->columns(12)
                                    ->live()
                                    ->afterStateUpdated(fn ($state, callable $set) => self::calculateTotals($state, $set))
                                    ->addActionLabel('Add Item'),
                            ])
                            ->columnSpan(2), // Takes 2 columns width

                        // Right Side: Summary (Takes 1 out of 3 columns = 33% width)
                        Section::make('Summary')
                            ->schema([
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('sub_total')
                                            ->label('Sub Total')
                                            ->numeric()
                                            ->readOnly()
                                            ->dehydrated(false)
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
                                            ->default(0)
                                            ->extraAttributes(['class' => 'font-bold text-lg border-t-2 border-gray-200 pt-2']),

                                        Textarea::make('notes')
                                            ->rows(3)
                                            ->columnSpanFull()
                                            ->placeholder('Notes (visible on invoice)...'),
                                    ]),
                            ])
                            ->columnSpan(1), // Takes 1 column width

                    ])->columnSpanFull(), // Ensure the grid takes full width of the form
            ]);
    }

    protected static function calculateTotals($items, callable $set): void
    {
        $subTotal = 0;

        if (is_array($items)) {
            foreach ($items as $item) {
                $subTotal += (float) ($item['total'] ?? 0);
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
