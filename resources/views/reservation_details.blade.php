@extends("layouts.parent")

@section("content")

@include("includes.message")


<div class="container py-4">
    <h2 class="text-primary text-center my-3">Reservation Details</h2>
</div>

<div class="text-center">
    <h4 class="my-3">Guest Name: {{ $reservation->guest_name }}</h4>
    <h4 class="my-3">Guest Status: {{ $reservation->tourist_status == 1 ? "civilian" : "military" }}</h4>

    @if($reservation->tourist_status == 0)
        <h4 class="my-3">Military ID: {{ $reservation->military_id }}</h4>
        <h4 class="my-3">Military Rank: {{ $reservation->military_level }}</h4>
    @endif

    @php
        use Carbon\Carbon;
        $start = Carbon::parse($reservation->check_in);
        $end = Carbon::parse($reservation->check_out);
        $days = $start->diffInDays($end);
    @endphp

    <h4 class="my-3">Start Date: {{ $reservation->check_in }}</h4>
    <h4 class="my-3">End Date: {{ $reservation->check_out }}</h4>

    @if($reservation->building_number == -1)
        <h4 class="my-3">Villa: 125 G</h4>



        <div class="w-25 m-auto pb-3" style="border: 1px solid black; border-radius: 7px;">
            <h1>Cost</h1>
            @if($reservation->tourist_status == 1)

                <h4 class="my-3">Number of Days: {{ $days + 1 }}</h4>
                <h4 class="my-3">Cost Per Night:  {{ $reservation->cost_per_night }}  {{-- {{ $reservation->civilian_cost }} --}}</h4>
                <h4 class="my-3">Services Per Night: 100</h4>
                <h4 class="my-3">Total Insurance: 500</h4>
                <h4 class="my-3">Total Cost: {{ $reservation->cost }}</h4>

                @else
                    <h4 class="my-3">Number of Days: {{ $days + 1 }}</h4>
                    <h4 class="my-3">Cost Per Night: {{ $reservation->cost_per_night }}</h4>
                    <h4 class="my-3">Services Per Night: 100</h4>
                    <h4 class="my-3">Total Insurance: 500</h4>
                    <h4 class="my-3">Total Cost: {{ $reservation->cost }}</h4>

            @endif

        </div>









    @else
        <h4 class="my-3">Building Number: {{ $reservation->building_number }}</h4>
        <h4 class="my-3">Apartment Number: {{ $reservation->apartment_number }}</h4>
        <h4 class="my-3">Housing Type: {{ $reservation->type }}</h4>
        
        <div class="w-25 m-auto pb-3" style="border: 1px solid black; border-radius: 7px;">
            <h1>Cost</h1>
            @if($reservation->tourist_status == 1)

                <h4 class="my-3">Number of Days: {{ $days + 1 }}</h4>
                <h4 class="my-3">Cost Per Night:  {{ $reservation->cost_per_night }}  {{-- {{ $reservation->civilian_cost }} --}}</h4>
                <h4 class="my-3">Services Per Night: 100</h4>
                <h4 class="my-3">Total Insurance: 500</h4>
                <h4 class="my-3">Total Cost: {{ $reservation->cost }}</h4>

                @else
                    <h4 class="my-3">Number of Days: {{ $days + 1 }}</h4>
                    <h4 class="my-3">Cost Per Night: {{ $reservation->cost_per_night }}</h4>
                    <h4 class="my-3">Services Per Night: 100</h4>
                    <h4 class="my-3">Total Insurance: 500</h4>
                    <h4 class="my-3">Total Cost: {{ $reservation->cost }}</h4>

            @endif

        </div>

    @endif

    <div class="pb-4">

        <a class="btn btn-primary my-3" href="{{ route('edit' , $reservation->reservation_id) }}">Edit</a><br>

        @if ($reservation->blacklisted == 0)
            <a class="btn btn-dark my-3" href="{{ route('blacklist' , $reservation->reservation_id) }}">Blacklist him</a>
        @else
            <h2 class="text-danger">This person has been blacklisted</h2>
            <h2 class="text-danger">Reason: {{ $reservation->comment }}</h2>
        @endif
        

        @if ($reservation->pick_up == 0 && $reservation->is_confirmed == 1)
            <div>
                <a class="btn btn-success" href="{{ route('mark_as_pick_up' , $reservation->reservation_id) }}">Mark as Pick Up</a>
            </div>
        @endif

    </div>


</div>

@endsection
