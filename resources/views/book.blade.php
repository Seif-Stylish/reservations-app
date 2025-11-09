@extends("layouts.parent")


@section("content")


<div class="py-4 text-center">

    @include("includes.message")


    @if (DB::select("select number from buildings where id = $apartment->building_id")[0]->number == -1)
        <h2 class="text-primary building_no">Villa: 125 G</h2>
        @else
            <h2 class="text-primary building_no">Building: {{ DB::select("select number from buildings where id = $apartment->building_id")[0]->number }}</h2>
            <h2 class="text-primary apartment_no">Apartment: {{ $apartment->number }}</h2>
    @endif

    <h2 class="text-center text-primary">Military Cost: {{ $apartment->military_cost }}</h2>
    <h2 class="text-center text-primary">Civilian Cost: {{ $apartment->civilian_cost }}</h2>

    <!--<h2 class="text-primary">Welcome To Sedy Kreir</h2>-->
    <h2 class="text-primary building_no"></h2>
    <h2 class="text-primary apartment_no"></h2>
</div>

{{-- action="{{ route('book_post') }}" method="POST" --}}

<div class="container">
    <form class="reservation_form">
        {{-- @csrf --}}
        
        <div class="row p-4">

            <div class="col-xl-12">
                <div class="p-2">
                    <label for="tourist_status" class="mb-3">Status</label>
                    <select class="tourist_status form-control" name="tourist_status">
                        <option value="0">Military</option>
                        <option value="1">Civilian</option>
                    </select>
                    
                </div>
            </div>

            <div class="col-xl-12 military_data">
                
            </div>

            <div class="col-xl-12">
                <div class="p-2">
                    <label for="name" class="mb-3">Cost</label>
                    <input type="text" name="cost_per_night" class="form-control cost_per_night" placeholder="cost per night" value="{{ old('cost') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="name" class="mb-3">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="name" value="{{ old('name') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="check_in" class="mb-3">Check In</label>
                    <input type="date" name="check_in" class="form-control check_in" placeholder="from" value="{{ old('check_in') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="check_out" class="mb-3">Check Out</label>
                    <input type="date" name="check_out" class="form-control check_out" placeholder="to" value="{{ old('check_out') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="national_id" class="mb-3">Id</label>
                    <input type="text" name="national_id" class="form-control" placeholder="national id" value="{{ old('national_id') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="phone_number" class="mb-3">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control" placeholder="phone number" value="{{ old('phone_number') }}">
                </div>
            </div>

            <div class="col-xl-4">
                <div class="p-2">
                    <label for="car_number" class="mb-3">Car Number</label>
                    <input type="text" name="car_number" class="form-control" placeholder="car number" value="{{ old('car_number') }}">
                </div>
            </div>

            <div class="col-xl-12">
                <div class="py-3 px-2">
                    <label for="comment" class="mb-3">Comment</label>
                    <input type="text" name="comment" class="form-control" placeholder="comment" value="{{ old('comment') }}">
                </div>
            </div>

            <button class="btn btn-primary m-4 reservation_btn">Submit</button>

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

    military_data.style.display = "none";

    if(tourist_status.value == 0)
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
        $(military_data).fadeIn(0);

        document.querySelector(".cost_per_night").value = {{ $apartment->military_cost }};
    }

    else
    {
        military_data.innerHTML = ``;
        military_data.style.display = "none";

        document.querySelector(".cost_per_night").value = {{ $apartment->civilian_cost }};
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

            document.querySelector(".cost_per_night").value = {{ $apartment->military_cost }};
        }
        else
        {
            document.querySelector(".cost_per_night").value = {{ $apartment->civilian_cost }};

            $(military_data).fadeOut(500).then( ()=>{military_data.innerHTML = ``} );
        }
    }

    var selectedMonth = JSON.parse(localStorage.getItem("month"));
    var selectedDay = JSON.parse(localStorage.getItem("day"));
    var selectedBuilding = JSON.parse(localStorage.getItem("building_no"));
    var selectedApartment = JSON.parse(localStorage.getItem("apartment_no"));
    var apartment_id = JSON.parse(localStorage.getItem("apartment_id"));
    
    
    console.log("month:" , selectedMonth);
    console.log("day:" , selectedDay);
    console.log("building:" , selectedBuilding);
    console.log("apartment:" , selectedApartment);
    console.log("apartment_id:" , apartment_id);


    const monthValues = {
        January: 1,
        February: 2,
        March: 3,
        April: 4,
        May: 5,
        June: 6,
        July: 7,
        August: 8,
        September: 9,
        October: 10,
        November: 11,
        December: 12
    };

    const currentDate = new Date();
    const year = currentDate.getFullYear();

    var check_in = document.querySelector(".check_in");
    var check_out = document.querySelector(".check_out");

    var formattedMonth = ``;
    var formattedDay = ``;

    if(monthValues[selectedMonth] < 10)
    {
        formattedMonth = `0${monthValues[selectedMonth]}`;
    }
    else
    {
        formattedMonth = `${monthValues[selectedMonth]}`;
    }

    if(selectedDay < 10)
    {
        formattedDay = `0${selectedDay}`;
    }
    else
    {
        formattedDay = `${selectedDay}`;
    }


    check_in.value = `${year}-${formattedMonth}-${formattedDay}`;
    check_out.value = `${year}-${formattedMonth}-${formattedDay}`;

    var building_no_html = document.querySelector(".building_no");
    var apartment_no_html = document.querySelector(".apartment_no");

    /*
    building_no_html.innerHTML = "Building : "+ selectedBuilding;
    apartment_no_html.innerHTML = "Apartment: "+ selectedApartment;
    */


    var reservation_btn = document.querySelector(".reservation_btn");

    reservation_btn.addEventListener("click" , submitForm);

    
    function submitForm(e) {
    e.preventDefault(); // Stop default form submission

    // Clear previous errors
    document.querySelectorAll(".error-message").forEach(e => e.remove());

    let isValid = true;

    function showError(input, message) {
        const error = document.createElement("div");
        error.classList.add("error-message");
        error.style.color = "red";
        error.style.fontSize = "14px";
        error.textContent = message;
        input.parentElement.appendChild(error);
        isValid = false;
    }

    // Input fields
    const touristStatus = document.querySelector("[name='tourist_status']");
    const militaryId = document.querySelector("[name='military_id']");
    const militaryLevel = document.querySelector("[name='military_level']");
    const name = document.querySelector("[name='name']");
    const checkIn = document.querySelector("[name='check_in']");
    const checkOut = document.querySelector("[name='check_out']");
    const nationalId = document.querySelector("[name='national_id']");
    const phoneNumber = document.querySelector("[name='phone_number']");
    const carNumber = document.querySelector("[name='car_number']");
    const comment = document.querySelector("[name='comment']");

    // 1. tourist_status
    if (!touristStatus.value || !["0", "1"].includes(touristStatus.value)) {
        showError(touristStatus, "Tourist status is required.");
    }

    // 2. Military fields if status == military
    if (touristStatus.value === "0") {
        if (!militaryId || !militaryId.value) {
            showError(militaryId, "Military ID is required.");
        } else if (!/^\d+$/.test(militaryId.value)) {
            showError(militaryId, "Military ID must be digits.");
        }
        else if (parseInt(militaryId.value, 10) <= 0) {
            showError(militaryId, "Military ID must be a positive number.");
        }

        if (!militaryLevel || !militaryLevel.value) {
            showError(militaryLevel, "Military rank is required.");
        }
    }

    // 3. Name
    if (!name.value) {
        showError(name, "Name is required.");
    } else if (name.value.length < 3 || name.value.length > 50) {
        showError(name, "Name must be between 3 and 50 characters.");
    }

    // 4. Check-in
    if (!checkIn.value) {
        showError(checkIn, "Check-in date is required.");
    }

    else {
        const today = new Date().toISOString().split("T")[0];
        if (checkIn.value < today) {
            showError(checkIn, "Check-in date cannot be in the past.");
        }
    }

    // 5. Check-out
    if (!checkOut.value) {
        showError(checkOut, "Check-out date is required.");
    } else if (checkIn.value && checkOut.value < checkIn.value) {
        showError(checkOut, "Check-out must be after check-in.");
    }

    // 6. National ID (14 digits)
    if (!nationalId.value) {
        showError(nationalId, "National ID is required.");
    } else if (!/^\d{14}$/.test(nationalId.value)) {
        showError(nationalId, "National ID must be exactly 14 digits.");
    }
    else if (parseInt(nationalId.value, 10) <= 0) {
        showError(nationalId, "National ID must be a positive number.");
    }

    // 7. Phone number (starts with 01 followed by 0,1,2,5 then 8 digits)
    if (!phoneNumber.value) {
        showError(phoneNumber, "Phone number is required.");
    } else if (!/^01[0125][0-9]{8}$/.test(phoneNumber.value)) {
        showError(phoneNumber, "Phone number must be 11 digits and start with 010, 011, 012, or 015.");
    }

    // 8. Car number (required, max 10)
    if (!carNumber.value) {
        showError(carNumber, "Car number is required.");
    } else if (carNumber.value.length > 10) {
        showError(carNumber, "Car number must not exceed 10 characters.");
    }

    // 9. Comment (optional, max 255)
    if (comment.value && comment.value.length > 255) {
        showError(comment, "Comment must not exceed 255 characters.");
    }

    // Final result
    if (isValid) {
        //alert("Form is valid and ready to submit.");
        // document.querySelector(".reservation_form").submit(); // Enable this to submit form


        const url = `http://127.0.0.1:8000/book_post/${apartment_id}`;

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
}

</script>


@endsection