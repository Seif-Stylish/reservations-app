@extends("layouts.parent")


@section("content")


<div class="py-4 text-center">

    @include("includes.message")

    <!--<h2 class="text-primary">Welcome To Sedy Kreir</h2>-->
    <h2 class="text-primary building_no"></h2>
    <h2 class="text-primary apartment_no"></h2>
</div>

{{-- action="{{ route('book_post') }}" method="POST" --}}

<div class="container">

    <h1 class="text-primary text-center">Update</h1>

    <h2 class="text-primary text-center">Military Cost: {{ $reservation->military_cost }}</h2>
    <h2 class="text-primary text-center">Civilian Cost: {{ $reservation->civilian_cost }}</h2>

    <form class="reservation_form my-4" method="POST">
        {{-- @csrf --}}
        
        <div class="row p-4">

            <div class="col-xl-12">
                <div class="p-2">
                    <label for="tourist_status" class="mb-3">Status</label>
                    <select class="tourist_status form-control" name="tourist_status">
                        <option value="0" {{ $reservation->tourist_status == 0 ? " selected" : "" }}>Military</option>
                        <option value="1" {{ $reservation->tourist_status == 1 ? "selected" : "" }}>Civilian</option>
                    </select>
                    
                </div>
            </div>

            <div class="col-xl-12 military_data">
                @if($reservation->tourist_status == 0)



                    <div class="row">

                        <div class="col-xl-6">
                            <div class="p-2">
                                <label for="military_id" class="mb-3">Military Id</label>
                                <input type="text" name="military_id" class="form-control" placeholder="military id" value="{{ $reservation->military_id }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="p-2">
                                <label for="military_level" class="mb-3">Rank</label>
                                <select name="military_level" class="form-control">
                                    <option value="Second Lieutenant">Second Lieutenant</option>
                                    <option value="First Lieutenant">First Lieutenant</option>
                                    <option value="Captain">Captain</option>
                                    <option value="Major">Major</option>
                                    <option value="Lieutenant Colonel">Lieutenant Colonel</option>
                                    <option value="Colonel">Colonel</option>
                                    <option value="Brigadier General">Brigadier General</option>
                                    <option value="Lieutenant Major General">Lieutenant Major General</option>
                                </select>
                            </div>
                        </div>


                    </div>



                    @else





                @endif



            </div>

            <div class="col-xl-12">
                <div class="p-2">
                    <label for="name" class="mb-3">Cost</label>
                    <input type="text" name="cost_per_night" class="form-control cost_per_night" placeholder="cost" value="{{ $reservation->cost_per_night }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="name" class="mb-3">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="name" value="{{ $reservation->name }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="check_in" class="mb-3">Check In</label>
                    <input type="date" name="check_in" class="form-control check_in" placeholder="from" value="{{ $reservation->check_in }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="check_out" class="mb-3">Check Out</label>
                    <input type="date" name="check_out" class="form-control check_out" placeholder="to" value="{{ $reservation->check_out }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="national_id" class="mb-3">Id</label>
                    <input type="text" name="national_id" class="form-control" placeholder="national id" value="{{ $reservation->national_id }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="phone_number" class="mb-3">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control" placeholder="phone number" value="{{ $reservation->phone_number }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="car_number" class="mb-3">Car Number</label>
                    <input type="text" name="car_number" class="form-control" placeholder="car number" value="{{ $reservation->car_number }}">
                </div>
            </div>

            <div class="col-xl-12">
                <div class="p-2">
                    <label for="apartment_id" class="mb-3">Apartment</label>
                    <select name="apartment_id" class="form-control">
                        @foreach($apartments as $apartment)
                        
                            <option value="{{ $apartment->apartment_id }}" {{ $reservation->apartment_id == $apartment->apartment_id ? "selected" : "" }}>{{ $apartment->building_number == -1 ? "125 G" : $apartment->building_number . " / " . $apartment->apartment_number }}</option>

                           {{--
                            <option value="{{ $apartment->id }}" {{ $reservation->apartment_id == $apartment->id ? "selected" : "" }} >
                                @php
                                    $buildingId = $apartment->building_id;
                                    $building = $buildingId ? DB::select("SELECT number FROM buildings WHERE id = ?", [$buildingId]) : null;
                                    $buildingNumber = $building[0]->number ?? null;
                                @endphp

                                {{ ($buildingNumber && $apartment->number) ? $buildingNumber . '/' . $apartment->number : '125/G' }}
                            </option>
                            --}}


                        @endforeach
                    </select>
                </div>
            </div>

            

            <div class="col-xl-12">
                <div class="py-3 px-2">
                    <label for="comment" class="mb-3">Comment</label>
                    <input type="text" name="comment" class="form-control" placeholder="comment" value="{{ $reservation->comment }}">
                </div>
            </div>

            <button class="btn btn-primary m-4 update_reservation_btn">Update</button>

            <div class="w-100 text-center all_inputs_are_required">
                <p style="color: red; font-size: 16px;">All Inputs are required</p>
            </div>

            <div class="w-100 text-center check_in_greter_than_check_out">
                <p style="color: red; font-size: 16px;">Check out date must be greater than or equal to the ckeck in date</p>
            </div>

        </div>

    </form>
</div>


<script src="{{url('js/jquery-3.5.1.js')}}"></script>
<script src="{{url('js/popper.min.js')}}"></script>
<script src="{{url('js/bootstrap.min.js')}}"></script>
<script src="{{url('js/main.js')}}"></script>

<script>
    var tourist_status = document.querySelector(".tourist_status");
    var military_data = document.querySelector(".military_data");

    if(tourist_status.value == 0)
    {
        $(military_data).fadeIn(0);
        document.querySelector(".cost_per_night").value = {{ $reservation->military_cost }};
    }

    else
    {
        military_data.style.display = "none";
        document.querySelector(".cost_per_night").value = {{ $reservation->civilian_cost }};
    }

    tourist_status.onchange = function(event)
    {
        if(event.target.value == 0)
        {
            military_data.innerHTML = `
            
            
                    <div class="row">

                        <div class="col-xl-6">
                            <div class="p-2">
                                <label for="military_id" class="mb-3">Military Id</label>
                                <input type="text" name="military_id" class="form-control" placeholder="military id">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="p-2">
                                <label for="military_level" class="mb-3">Rank</label>
                                <select name="military_level" class="form-control">
                                    <option value="Second Lieutenant">Second Lieutenant</option>
                                    <option value="First Lieutenant">First Lieutenant</option>
                                    <option value="Captain">Captain</option>
                                    <option value="Major">Major</option>
                                    <option value="Lieutenant Colonel">Lieutenant Colonel</option>
                                    <option value="Colonel">Colonel</option>
                                    <option value="Brigadier General">Brigadier General</option>
                                    <option value="Lieutenant Major General">Lieutenant Major General</option>
                                </select>
                            </div>
                        </div>


                    </div>


            
            
            `

            $(military_data).fadeIn(500);
            document.querySelector(".cost_per_night").value = {{ $reservation->military_cost }};
        }
        else
        {
            $(military_data).fadeOut(500).then( ()=>{military_data.innerHTML = ``} );
            document.querySelector(".cost_per_night").value = {{ $reservation->civilian_cost }};
        }
    }

    var all_inputs_are_required = document.querySelector(".all_inputs_are_required");
    var check_in_greter_than_check_out = document.querySelector(".check_in_greter_than_check_out");

    $(all_inputs_are_required).fadeOut(0);
    $(check_in_greter_than_check_out).fadeOut(0);

    $(".update_reservation_btn").click(function(e)
    {
        e.preventDefault();

        var check_in = document.querySelector(".check_in");
        var check_out = document.querySelector(".check_out");

        var inputs = document.querySelectorAll("input");

        var isEmpty = 0;

        var check_in_greater_than_check_out_error = 0;

        for(var i = 0; i < inputs.length; i++)
        {
            if(inputs[i].value == "" && inputs[i].getAttribute("name") != "comment")
            {
                $(all_inputs_are_required).fadeIn(500);
                $(check_in_greter_than_check_out).fadeOut(0);
                isEmpty = 1;
                break;
            }        
        }

        if(isEmpty == 0)
        {
            $(all_inputs_are_required).fadeOut(500);

            if(check_in.value > check_out.value)
            {
                $(check_in_greter_than_check_out).fadeIn(500);
                $(all_inputs_are_required).fadeOut(0);
                check_in_greater_than_check_out_error = 1;
            }
            else
            {
                $(check_in_greter_than_check_out).fadeOut(500);
            }
        }

        if(isEmpty == 0 && check_in_greater_than_check_out_error == 0)
        {
            const url = "http://127.0.0.1:8000/update/" + {{$reservation->id }};

            // Create a new form element
            const form = document.createElement("form");
            form.method = "POST";
            form.action = url;

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "_token";
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);

            // Append other form inputs (optional)
            const formData = new FormData(document.querySelector(".reservation_form"));
            for (let [name, value] of formData.entries()) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }

            // Add the form to the body and submit it
            document.body.appendChild(form);
            form.submit();
        }

        


        
    })



</script>


@endsection