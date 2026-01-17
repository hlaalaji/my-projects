<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Resources\Bookings\BookingResource;
use App\Models\Apartment;
use App\Models\Property;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApartmentBookingController extends Controller
{
    public function __invoke(Property $property, Apartment $apartment)
    {
        $bookings = $apartment->bookings()->withTrashed()->get();

        return BookingResource::collection($bookings);
    }

    public function allBookings(Request $request)
    {
        $user = Auth::user();

        $properties = $user->properties;

        $bookings = $properties->flatMap(function ($property) {
            return $property->apartments()->with('bookings')->get()->flatMap(function ($apartment) {
                return $apartment->bookings()->withTrashed()->get();
            });
        });

        return BookingResource::collection($bookings);
    }

    public function test(Request $request){
        return 'yes';
    }
    

}
