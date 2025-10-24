<?php

namespace App\Filament\Admin\Resources\Reservations\Schemas;

use App\Services\BookingFlowService;
use App\Services\ReservationPricingService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Actions\Action;
use Filament\Forms\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Log;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Wizard::make([
                    Step::make('Basic Information')
                        ->description('Enter guest and trip details')
                        ->schema([
                            Section::make('Guest & Location')
                                ->schema([
                                    Select::make('guest_id')
                                        ->relationship('guest', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->required(),
                                            TextInput::make('email')
                                                ->email()
                                                ->required(),
                                            TextInput::make('phone')
                                                ->required(),
                                        ]),

                                    Select::make('location_id')
                                        ->relationship('location', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            // Reset services when location changes
                                            $set('guide_id', null);
                                            $set('hotel_bookings', []);
                                            $set('porter_ids', []);
                                            $set('boat_id', null);
                                        }),

                                    TextInput::make('guest_count')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(20)
                                        ->default(1)
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            // Recalculate when guest count changes
                                            self::calculateTotal($set, $get);
                                        }),
                                ])->columns(2),

                            Section::make('Trip Dates')
                                ->schema([
                                    DatePicker::make('start_date')
                                        ->required()
                                        ->minDate(now())
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),

                                    DatePicker::make('end_date')
                                        ->required()
                                        ->minDate(now()->addDay())
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),
                                ])->columns(2),
                        ]),

                    Step::make('Services')
                        ->description('Select guides, hotels, and transportation')
                        ->schema([
                            Section::make('Guide Service')
                                ->schema([
                                    Select::make('guide_id')
                                        ->label('Guide')
                                        ->options(function (Get $get) {
                                            $locationId = $get('location_id');
                                            $guestCount = $get('guest_count');

                                            if (!$locationId || !$guestCount) return [];

                                            return \App\Models\Guide::where('is_verified', true)
                                                ->where('max_guests', '>=', $guestCount)
                                                ->pluck('name', 'id');
                                        })
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),

                                    Select::make('guide_services')
                                        ->label('Additional Services')
                                        ->multiple()
                                        ->options(function (Get $get) {
                                            $guideId = $get('guide_id');
                                            if (!$guideId) return [];

                                            return \App\Models\GuideService::where('guide_id', $guideId)
                                                ->pluck('name', 'id');
                                        })
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),
                                ]),

                            Section::make('Hotel Bookings')
                                ->schema([
                                    Repeater::make('hotel_bookings')
                                        ->label('Hotel Reservations')
                                        ->schema([
                                            Select::make('room_type_id')
                                                ->label('Room Type')
                                                ->options(function (Get $get) {
                                                    $locationId = $get('../../location_id');
                                                    $guestCount = $get('../../guest_count');

                                                    if (!$locationId || !$guestCount) return [];

                                                    return \App\Models\HotelRoomType::whereHas('hotel', function ($query) use ($locationId) {
                                                            $query->where('location_id', $locationId)
                                                                  ->where('is_verified', true);
                                                        })
                                                        ->where('capacity', '>=', $guestCount)
                                                        ->with('hotel')
                                                        ->get()
                                                        ->mapWithKeys(function ($roomType) {
                                                            return [$roomType->id => $roomType->hotel->name . ' - ' . $roomType->name . ' ('.$roomType->capacity.' guests)'];
                                                        });
                                                })
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function (Set $set, Get $get) {
                                                    self::calculateTotal($set->getParent(), $get->getParent());
                                                }),

                                            DatePicker::make('check_in')
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function (Set $set, Get $get) {
                                                    self::calculateTotal($set->getParent(), $get->getParent());
                                                }),

                                            DatePicker::make('check_out')
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function (Set $set, Get $get) {
                                                    self::calculateTotal($set->getParent(), $get->getParent());
                                                }),
                                        ])
                                        ->columns(3)
                                        ->addActionLabel('Add Hotel Booking')
                                        ->defaultItems(0),
                                ]),

                            Section::make('Transportation')
                                ->schema([
                                    Select::make('porter_ids')
                                        ->label('Porters')
                                        ->multiple()
                                        ->options(\App\Models\Porter::pluck('name', 'id'))
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),

                                    Select::make('boat_id')
                                        ->label('Boat')
                                        ->options(function (Get $get) {
                                            $locationId = $get('location_id');
                                            $guestCount = $get('guest_count');

                                            if (!$locationId || !$guestCount) return [];

                                            return \App\Models\Boat::where('is_verified', true)
                                                ->where('capacity', '>=', $guestCount)
                                                ->pluck('name', 'id');
                                        })
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, Get $get) {
                                            self::calculateTotal($set, $get);
                                        }),
                                ])->columns(2),
                        ]),

                    Step::make('Review & Confirm')
                        ->description('Review booking details and confirm')
                        ->schema([
                            Section::make('Booking Summary')
                                ->schema([
                                    Placeholder::make('booking_reference')
                                        ->label('Booking Reference')
                                        ->content(function (Get $get) {
                                            return 'Will be generated upon creation';
                                        }),

                                    Placeholder::make('total_amount')
                                        ->label('Total Amount')
                                        ->content(function (Get $get) {
                                            $total = $get('calculated_total') ?? 0;
                                            return 'Rp ' . number_format($total, 0, ',', '.');
                                        }),

                                    Placeholder::make('guest_info')
                                        ->label('Guest Information')
                                        ->content(function (Get $get) {
                                            $guestId = $get('guest_id');
                                            if ($guestId) {
                                                $guest = \App\Models\GuestProfile::find($guestId);
                                                return $guest ? $guest->name . ' (' . $guest->email . ')' : 'Not selected';
                                            }
                                            return 'Not selected';
                                        }),

                                    Placeholder::make('trip_details')
                                        ->label('Trip Details')
                                        ->content(function (Get $get) {
                                            $locationId = $get('location_id');
                                            $startDate = $get('start_date');
                                            $endDate = $get('end_date');
                                            $guestCount = $get('guest_count');

                                            $location = $locationId ? \App\Models\Location::find($locationId)->name : 'Not selected';

                                            return "Location: {$location}\nGuests: {$guestCount}\nDates: " .
                                                   ($startDate ? \Carbon\Carbon::parse($startDate)->format('M d, Y') : 'Not set') .
                                                   ' - ' .
                                                   ($endDate ? \Carbon\Carbon::parse($endDate)->format('M d, Y') : 'Not set');
                                        }),
                                ]),

                            Section::make('Selected Services')
                                ->schema([
                                    Placeholder::make('guide_summary')
                                        ->label('Guide')
                                        ->content(function (Get $get) {
                                            $guideId = $get('guide_id');
                                            if ($guideId) {
                                                $guide = \App\Models\Guide::find($guideId);
                                                return $guide ? $guide->name : 'Not selected';
                                            }
                                            return 'None selected';
                                        }),

                                    Placeholder::make('hotel_summary')
                                        ->label('Hotels')
                                        ->content(function (Get $get) {
                                            $bookings = $get('hotel_bookings') ?? [];
                                            if (empty($bookings)) return 'None selected';

                                            $summary = '';
                                            foreach ($bookings as $booking) {
                                                if (isset($booking['room_type_id'])) {
                                                    $roomType = \App\Models\HotelRoomType::find($booking['room_type_id']);
                                                    if ($roomType) {
                                                        $summary .= $roomType->hotel->name . ' - ' . $roomType->name . "\n";
                                                    }
                                                }
                                            }
                                            return $summary ?: 'None selected';
                                        }),

                                    Placeholder::make('transport_summary')
                                        ->label('Transportation')
                                        ->content(function (Get $get) {
                                            $porters = $get('porter_ids') ?? [];
                                            $boatId = $get('boat_id');

                                            $summary = '';

                                            if (!empty($porters)) {
                                                $porterNames = \App\Models\Porter::whereIn('id', $porters)->pluck('name')->join(', ');
                                                $summary .= "Porters: {$porterNames}\n";
                                            }

                                            if ($boatId) {
                                                $boat = \App\Models\Boat::find($boatId);
                                                $summary .= "Boat: " . ($boat ? $boat->name : 'Unknown');
                                            }

                                            return $summary ?: 'None selected';
                                        }),
                                ]),
                        ]),
                ])
                ->skippable()
                ->columnSpanFull(),

                // Hidden fields for form processing
                TextInput::make('total_amount')
                    ->hidden()
                    ->default(0),

                TextInput::make('status')
                    ->hidden()
                    ->default('draft'),

                TextInput::make('calculated_total')
                    ->hidden()
                    ->default(0),
            ]);
    }

    private static function calculateTotal(Set $set, Get $get): void
    {
        $total = self::computeTotal($get);
        $set('calculated_total', $total);
        $set('total_amount', $total);
    }

    private static function computeTotal(Get $get): float
    {
        try {
            $pricingService = app(ReservationPricingService::class);

            // Create a temporary reservation-like object for calculation
            $tempData = [
                'guest_count' => $get('guest_count') ?? 1,
                'start_date' => $get('start_date'),
                'end_date' => $get('end_date'),
                'location_id' => $get('location_id'),
            ];

            if (!$tempData['start_date'] || !$tempData['end_date'] || !$tempData['location_id']) {
                return 0;
            }

            $total = 0;

            // Calculate guide cost
            $guideId = $get('guide_id');
            if ($guideId) {
                $guide = \App\Models\Guide::find($guideId);
                if ($guide) {
                    $days = \Carbon\Carbon::parse($tempData['start_date'])->diffInDays(\Carbon\Carbon::parse($tempData['end_date']));
                    $total += $guide->base_price * $days;

                    // Add guide services
                    $guideServices = $get('guide_services') ?? [];
                    foreach ($guideServices as $serviceId) {
                        $service = \App\Models\GuideService::find($serviceId);
                        if ($service) {
                            $total += $service->price;
                        }
                    }
                }
            }

            // Calculate hotel costs
            $hotelBookings = $get('hotel_bookings') ?? [];
            foreach ($hotelBookings as $booking) {
                if (isset($booking['room_type_id'], $booking['check_in'], $booking['check_out'])) {
                    $roomType = \App\Models\HotelRoomType::find($booking['room_type_id']);
                    if ($roomType) {
                        $checkIn = \Carbon\Carbon::parse($booking['check_in']);
                        $checkOut = \Carbon\Carbon::parse($booking['check_out']);
                        $total += $pricingService->calculateHotelPrice($roomType, $checkIn, $checkOut);
                    }
                }
            }

            // Calculate porter costs
            $porterIds = $get('porter_ids') ?? [];
            foreach ($porterIds as $porterId) {
                $porter = \App\Models\Porter::find($porterId);
                if ($porter) {
                    $total += $porter->price;
                }
            }

            // Calculate boat cost
            $boatId = $get('boat_id');
            if ($boatId) {
                $boat = \App\Models\Boat::find($boatId);
                if ($boat) {
                    $total += $boat->price;
                }
            }

            return $total;

        } catch (\Exception $e) {
            Log::error('Error calculating total', ['error' => $e->getMessage()]);
            return 0;
        }
    }
}
