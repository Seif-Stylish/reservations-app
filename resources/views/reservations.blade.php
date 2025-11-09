{{--
@extends("layouts.parent")

@section("content")


<div class="container py-5 my-5">
    <h2 class="text-center text-primary">All Reservations</h2>
    <h2 class="text-center text-primary">Advanced Search</h2>

    <div class="row py-5">

        @foreach ($reservations as $reservation)
            <div class="col-xl-3">
                <div class="m-3 p-3" style="border: 2px solid black; border-radius: 7px; background-color: #a9a9a9;">
                    <a href="{{ route('reservation_details' , $reservation->id) }}" class="reservation_link">
                        <div>
                            <h4 style="font-size: 17px;">Name: {{ $reservation->name }}</h4>
                            <h4 style="font-size: 17px;">Start Date: {{ $reservation->check_in }}</h4>
                            <h4 style="font-size: 17px;">End Date: {{ $reservation->check_out }}</h4>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach

    </div>

</div>


@endsection

--}}















@extends("layouts.parent")

@section("content")

<div class="container py-5 my-5">
    <h2 class="text-center text-primary">All Reservations</h2>
    <h2 class="text-center text-primary">Advanced Search</h2>

    <!-- 🔎 Advanced Search Form -->
    <form method="GET" action="{{ route('reservations') }}" class="mb-5">
        <div class="row">
            <div class="col-md-3">
                <label>Check-in Date</label>
                <input type="date" name="check_in_date" class="form-control" value="{{ request('check_in_date') }}">
            </div>

            <div class="col-md-3">
                <label>Check-out Date</label>
                <input type="date" name="check_out_date" class="form-control" value="{{ request('check_out_date') }}">
            </div>

            <div class="col-md-3">
                <label>Building Number</label>
                <input type="text" name="building_number" class="form-control" placeholder="Enter building number" value="{{ request('building_number') }}">
            </div>

            <div class="col-md-3">
                <label>Apartment Number</label>
                <input type="text" name="apartment_number" class="form-control" placeholder="Enter apartment number" value="{{ request('apartment_number') }}">
            </div>
        </div>

        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('reservations') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="row py-5">
        @forelse ($reservations as $reservation)
            <div class="col-xl-3">
                <div class="m-3 p-3" style="border: 2px solid black; border-radius: 7px; background-color: #a9a9a9;">
                    <a href="{{ route('reservation_details', $reservation->reservation_id) }}" class="reservation_link">
                        <div>
                            <h4 style="font-size: 17px;">Name: {{ $reservation->guest_name }}</h4>
                            <h4 style="font-size: 17px;">Start Date: {{ $reservation->check_in }}</h4>
                            <h4 style="font-size: 17px;">End Date: {{ $reservation->check_out }}</h4>
                            <h4 style="font-size: 17px;">Building: {{ $reservation->building_number }}</h4>
                            <h4 style="font-size: 17px;">Apartment: {{ $reservation->apartment_number }}</h4>
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center">No reservations found.</p>
        @endforelse
    </div>
</div>

@endsection

