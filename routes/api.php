<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Owner\ApartmentBookingController;
use App\Http\Controllers\Owner\ApartmentController;
use App\Http\Controllers\Owner\ApartmentPriceController;
use App\Http\Controllers\Public\ApartmentViewController;
use App\Http\Controllers\Owner\PropertyController;
use App\Http\Controllers\Owner\PropertyPhotoController;
use App\Http\Controllers\Owner\ApartmentPhotoController;
use App\Http\Controllers\Public\PropertySearchController;
use App\Http\Controllers\Public\PropertyViewController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ApartmentTypeController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\BedTypeController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FacilityCategoryController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// public routes
Route::get('apartments/view/{active_apartment}', ApartmentViewController::class)->name('apartments.view');

Route::get('apartment-types', [ApartmentTypeController::class, 'index']);
Route::get('room-types', [RoomTypeController::class, 'index']);
Route::get('bed-types', [BedTypeController::class, 'index']);
Route::get('countries', [CountryController::class, 'index']);
Route::get('cities', [CityController::class, 'index']);
Route::get('facilities', [FacilityController::class, 'index']);
Route::get('facility-categories', [FacilityCategoryController::class, 'index']);

// admin routes
Route::middleware('auth:sanctum')->group(function () {

    Route::as('admin.')
    ->prefix('admin')
    ->middleware('admin')
    ->group(function () {
        
        Route::apiResource('apartment-types', ApartmentTypeController::class);
        Route::apiResource('room-types', RoomTypeController::class);
        Route::apiResource('bed-types', BedTypeController::class);
        Route::apiResource('countries', CountryController::class);
        Route::apiResource('cities', CityController::class);
        Route::apiResource('facilities', FacilityController::class);
        Route::apiResource('facility-categories', FacilityCategoryController::class);

        Route::get('properties-with-owners', [PropertyController::class, 'indexWithOwners']);

        Route::put('properties/{property}/activate', [PropertyController::class, 'activate']);
        Route::put('properties/{property}/deactivate', [PropertyController::class, 'deactivate']);

        Route::get('apartments-with-owners', [ApartmentController::class, 'indexWithOwners']);
        Route::put('apartments/{apartment}/activate', [ApartmentController::class, 'activate']);
        Route::put('apartments/{apartment}/deactivate', [ApartmentController::class, 'deactivate']);

        Route::get('booking-with-guests-and-apartments', [BookingController::class, 'indexWithGuestsAndApartments']);
        Route::put('booking-with-guests-and-apartments/{booking}/cancel', [BookingController::class, 'cancel']);

        Route::get('all-prices', [ApartmentPriceController::class, 'adminAllPrices']);

        Route::get('users', function () {
            return User::all();
        });

    });

});


Route::as('auth.')
    ->prefix('auth')
    ->group(function () {
        Route::post('register', RegisterController::class)
            ->name('register');

        Route::post('login', LoginController::class)
            ->name('login');
    });

    Route::as('properties.')->group(function () {
    Route::get('search', PropertySearchController::class)
        ->name('search');

    Route::get('properties/view/{active_property}', PropertyViewController::class)
        ->name('view');
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', LogoutController::class)
    ->name('logout');

    Route::as('owner.')
        ->prefix('owner')
        ->group(function () {
            Route::middleware(['ensureBelongingness', 'canManageProperties'])
                ->group(
                    function () {
                        Route::apiResource('properties', PropertyController::class)->parameters([
                            'properties' => 'property'
                        ])->except('destroy');

                        Route::get('bookings', [ApartmentBookingController::class, 'allBookings'])
                            ->name('all.bookings');

                        Route::prefix('properties/{property}')
                            ->group(function () {
                                Route::as('properties.')->group(function () {
                                    Route::as('operations.')->group(function () {
                                        Route::put(
                                            'activate',
                                            [PropertyController::class, 'activate']
                                        )->name('activate');

                                        Route::put(
                                            'deactivate',
                                            [PropertyController::class, 'deactivate']
                                        )->name('deactivate');
                                    });
                                });

                                Route::post('photos', [PropertyPhotoController::class, 'store'])
                                    ->name('properties.photo.store');

                                Route::put(
                                    'photos/{photo}/reorder',
                                    [PropertyPhotoController::class, 'reorder']
                                        )->middleware('ensurePhotoBelongingness')
                                            ->name('properties.photo.reorder');

                                Route::apiResource('apartments', ApartmentController::class)
                                    ->except('destroy');

                                Route::as('apartment.')->prefix('apartments')->group(function () {

                                    Route::post('{apartment}/photos', [ApartmentPhotoController::class, 'store'])
                                    ->name('apartment.photo.store');

                                    Route::as('operations.')->group(function () {
                                        Route::put(
                                            '{apartment}/activate',
                                            [ApartmentController::class, 'activate']
                                        )->name('activate');

                                        Route::put(
                                            '{apartment}/deactivate',
                                            [ApartmentController::class, 'deactivate']
                                        )->name('deactivate');
                                    });

                                    Route::get(
                                        '{apartment}/bookings',
                                        ApartmentBookingController::class
                                    )->name('bookings');
                                });


                                Route::apiResource(
                                    'apartments.prices',
                                    ApartmentPriceController::class
                                )->middleware('ensurePriecBelongingness');
                    });
                    }
                );
        });

    Route::as('user.')
        ->prefix('user')
        ->middleware('canManageBookings', 'ensureBookingBelongingness')
        ->group(function () {
            Route::apiResource('bookings', BookingController::class)
                ->except('destroy')
                ->withTrashed(['index', 'show']);

            Route::put('bookings/{booking}/cancel', [BookingController::class, 'cancel'])
                ->name('bookings.cancel');
        });
});

