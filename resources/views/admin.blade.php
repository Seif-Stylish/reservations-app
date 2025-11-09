@extends("layouts.parent")

@section("content")

<div class="py-4 text-center">

    @include("includes.message")

    <h2 class="text-primary">Table (Admin)</h2>

    <div class="py-2"></div>

    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="p-2">
                    <label for="month" class="my-3">Month</label>
                    <select name="month" class="form-control month_select_option d-inline">
                        <option>January</option>
                        <option>February</option>
                        <option>March</option>
                        <option>April</option>
                        <option>May</option>
                        <option>June</option>
                        <option>July</option>
                        <option>August</option>
                        <option>September</option>
                        <option>October</option>
                        <option>November</option>
                        <option>December</option>
                    </select>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="p-2">
                    <label for="search" class="my-3">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search">
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($reservations as $reservation)
                @if ($reservation->is_confirmed == 0)
                    <div class="col-xl-12">
                        <div class="p-2 m-3" style="border: 2px solid black; border-radius: 7px;">
                            <h4>Name: {{ $reservation->guest_name }}</h4>
                            <h4>National Id: {{ $reservation->national_id }}</h4>
                            <h4>Check In: {{ $reservation->check_in }}</h4>
                            <h4>Check Out: {{ $reservation->check_out }}</h4>
                            <h4>Resedential Unit: {{ $reservation->building_number == -1 ? "125 G" : $reservation->building_number . " / " . $reservation->apartment_number }}</h4>
                            
                            <div class="pt-3">
                                <form method="POST" action="{{ route('confirm' , $reservation->reservation_id) }}">
                                    @csrf
                                    <button class="btn btn-primary">Confirm</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>


        <div class="row new_reservation">

        </div>

        

    </div>
</div>

<table class="table table-bordered table-striped">
    <thead id="table-head">
        <tr>
            <th>Flat</th>
            <!-- Dynamic Day Headers -->
        </tr>
    </thead>
    <tbody id="table-body">
        <!-- Dynamic Rows -->
    </tbody>
</table>

<script src="{{ url('js/jquery-3.5.1.js') }}"></script>
<script src="{{ url('js/popper.min.js') }}"></script>
<script src="{{ url('js/bootstrap.min.js') }}"></script>
<script src="{{ url('js/main.js') }}"></script>

<!--
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const month_select_option = document.querySelector(".month_select_option");
        const tableHead = document.querySelector("#table-head tr");
        const tableBody = document.querySelector("#table-body");

        const apartments = @json($apartments);
        const reservations = @json($reservations);

        const monthDays = {
            January: 31,
            February: 28,
            March: 31,
            April: 30,
            May: 31,
            June: 30,
            July: 31,
            August: 31,
            September: 30,
            October: 31,
            November: 30,
            December: 31
        };

        function getDateString(month, day) {
            const monthIndex = Object.keys(monthDays).indexOf(month) + 1;
            const year = 2025;
            const paddedMonth = String(monthIndex).padStart(2, '0');
            const paddedDay = String(day).padStart(2, '0');
            return `${year}-${paddedMonth}-${paddedDay}`;
        }

        function showMonth() {
            const selectedMonth = month_select_option.value;
            const daysInMonth = monthDays[selectedMonth];

            // Clear table head
            while (tableHead.children.length > 1) {
                tableHead.removeChild(tableHead.lastChild);
            }

            for (let i = 1; i <= daysInMonth; i++) {
                const th = document.createElement("th");
                th.textContent = i;
                tableHead.appendChild(th);
            }

            tableBody.innerHTML = "";
            const today = new Date();

            apartments.forEach(apartment => {
                const tr = document.createElement("tr");
                const td = document.createElement("td");
                td.textContent = `${apartment.building_number} / ${apartment.apartment_number}`;
                tr.appendChild(td);

                let day = 1;
                while (day <= daysInMonth) {
                    const dateStr = getDateString(selectedMonth, day);
                    const cellDate = new Date(dateStr);

                    const matchingReservation = reservations.find(r =>
                        parseInt(r.building_number) === parseInt(apartment.building_number) &&
                        parseInt(r.apartment_number) === parseInt(apartment.apartment_number) &&
                        dateStr === r.check_in
                    );

                    if (matchingReservation) {
                        const checkInDate = new Date(matchingReservation.check_in);
                        const checkOutDate = new Date(matchingReservation.check_out);

                        const colSpan = Math.floor((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)) + 1;

                        const td = document.createElement("td");
                        td.colSpan = colSpan;
                        td.textContent = matchingReservation.guest_name;
                        td.style.textAlign = "center";
                        td.style.cursor = "not-allowed";

                        if (today < checkInDate) {
                            td.style.backgroundColor = "lightblue"; // Upcoming
                        } else if (today >= checkInDate && today <= checkOutDate) {
                            td.style.backgroundColor = "lightgreen"; // Current
                        } else if (today > checkOutDate) {
                            td.style.backgroundColor = "#ff9999"; // Past
                        }

                        tr.appendChild(td);
                        day += colSpan;
                    } else {
                        const td = document.createElement("td");
                        td.style.textAlign = "center";
                        td.dataset.day = day; // ✅ Store the actual day in the cell

                        const todayMidnight = new Date();
                        todayMidnight.setHours(0, 0, 0, 0); // Reset time to midnight for accurate comparison

                        if (cellDate < todayMidnight) {
                            td.style.backgroundColor = "#f0f0f0";
                            td.style.cursor = "not-allowed";
                        } else {
                            td.style.cursor = "pointer";
                            td.addEventListener("click", chooseApartment);
                        }

                        tr.appendChild(td);
                        day++;
                    }
                }

                tableBody.appendChild(tr);
            });
        }

        function chooseApartment(e) {
            const td = e.target;
            if (td.style.cursor === "not-allowed") return;

            const tr = td.parentElement;
            const flat = tr.children[0].textContent;

            const parts = flat.split(" / ");
            const building_no = parseInt(parts[0]);
            const apartment_no = parseInt(parts[1]);

            const day = parseInt(td.dataset.day); // ✅ Get the correct day

            
            localStorage.setItem("building_no", building_no);
            localStorage.setItem("apartment_no", apartment_no);
            localStorage.setItem("month", JSON.stringify(month_select_option.value));
            localStorage.setItem("day", day);
            

            
            setTimeout(() => {
                window.location.href = `http://127.0.0.1:8000/book`;
            }, 100);
            
        }

        month_select_option.addEventListener("change", showMonth);
        showMonth();
    });
</script>
-->
<!--
<style>
    .fixed-top
    {
        position: fixed;
        top: 0;
        z-index: 1000;
        background-color: white;
        width: auto; /* You can also use 100% or set it to the table's width */
        left: auto;  /* Optional: avoid defaulting to 0 */
    }
</style>
-->

<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const month_select_option = document.querySelector(".month_select_option");
        const tableHead = document.querySelector("#table-head tr");
        const tableBody = document.querySelector("#table-body");

        const apartments = @json($apartments);
        const reservations = @json($reservations);

        const monthDays = {
            January: 31,
            February: 28,
            March: 31,
            April: 30,
            May: 31,
            June: 30,
            July: 31,
            August: 31,
            September: 30,
            October: 31,
            November: 30,
            December: 31
        };

        function getDateString(month, day) {
            const monthIndex = Object.keys(monthDays).indexOf(month) + 1;
            const year = 2025;
            const paddedMonth = String(monthIndex).padStart(2, '0');
            const paddedDay = String(day).padStart(2, '0');
            return `${year}-${paddedMonth}-${paddedDay}`;
        }

        function showMonth() {
            const selectedMonth = month_select_option.value;
            const daysInMonth = monthDays[selectedMonth];

            // Clear table head
            while (tableHead.children.length > 1) {
                tableHead.removeChild(tableHead.lastChild);
            }

            for (let i = 1; i <= daysInMonth; i++) {
                const th = document.createElement("th");
                th.textContent = i;
                tableHead.appendChild(th);
            }

            tableBody.innerHTML = "";
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            apartments.forEach(apartment => {
                const tr = document.createElement("tr");
                const td = document.createElement("td");
                td.textContent = (apartment.building_number == -1) ? "125 / G" : `${apartment.building_number} / ${apartment.apartment_number}`;
                tr.appendChild(td);
                tr.setAttribute("id", apartment.apartment_id);

                let day = 1;
                while (day <= daysInMonth) {
                    const dateStr = getDateString(selectedMonth, day);
                    const cellDate = new Date(dateStr);

                    const matchingReservation = reservations.find(r =>
                        parseInt(r.building_number) === parseInt(apartment.building_number) &&
                        parseInt(r.apartment_number) === parseInt(apartment.apartment_number) &&
                        dateStr === r.check_in
                    );

                    if (matchingReservation) {
                        const checkInDate = new Date(matchingReservation.check_in);
                        const checkOutDate = new Date(matchingReservation.check_out);
                        checkInDate.setHours(0, 0, 0, 0);
                        checkOutDate.setHours(0, 0, 0, 0);

                        const checkInMonth = checkInDate.getMonth();
                        const currentMonth = Object.keys(monthDays).indexOf(selectedMonth);

                        let colSpan = 0;
                        for (let i = 0; i < 365; i++) {
                            const tempDate = new Date(checkInDate);
                            tempDate.setDate(tempDate.getDate() + i);
                            if (
                                tempDate > checkOutDate ||
                                tempDate.getMonth() !== currentMonth
                            ) {
                                break;
                            }
                            colSpan++;
                        }

                        const td = document.createElement("td");
                        td.colSpan = colSpan > 0 ? colSpan : 1;

                        let text = matchingReservation.guest_name;
                        if (checkOutDate.getMonth() !== checkInDate.getMonth()) {
                            const checkoutDay = checkOutDate.getDate().toString().padStart(2, '0');
                            const checkoutMonth = checkOutDate.toLocaleString('default', { month: 'short' });
                            text += ` (→ ${checkoutDay}-${checkoutMonth})`;
                        }
                        td.textContent = text;

                        td.style.textAlign = "center";
                        td.style.cursor = "pointer";
                        td.style.border = "2px solid black";

                        td.addEventListener("click", function () {
                            setTimeout(() => {
                                window.location.href = `http://127.0.0.1:8000/reservation_details/${matchingReservation.reservation_id}`;
                            }, 100);
                        });

                        // 🔴 Past
                        if (today.getTime() >= checkOutDate.getTime()) {
                            td.style.backgroundColor = "#ff9999";
                        }
                        // 🔵🟡 All other cases (Future or Current)
                        else {
                            if (matchingReservation.pick_up == 1) {
                                td.style.backgroundColor = "lightgreen";
                            } else {
                                td.style.backgroundColor = (matchingReservation.is_confirmed == 1) ? "lightblue" : "yellow";
                            }
                        }

                        tr.appendChild(td);
                        day += colSpan;
                    } else {
                        const td = document.createElement("td");
                        td.style.textAlign = "center";
                        td.dataset.day = day;

                        if (cellDate < today) {
                            td.style.backgroundColor = "#f0f0f0";
                            td.style.cursor = "not-allowed";
                        } else {
                            td.style.cursor = "pointer";
                            td.addEventListener("click", chooseApartment);
                        }

                        tr.appendChild(td);
                        day++;
                    }
                }

                tableBody.appendChild(tr);
            });
        }

        function chooseApartment(e) {
            const td = e.target;
            if (td.style.cursor === "not-allowed") return;

            const tr = td.parentElement;
            const flat = tr.children[0].textContent;

            const parts = flat.split(" / ");
            const building_no = parts[0];
            const apartment_no = parts[1];

            const day = parseInt(td.dataset.day);

            localStorage.setItem("building_no", JSON.stringify(building_no));
            localStorage.setItem("apartment_no", JSON.stringify(apartment_no));
            localStorage.setItem("month", JSON.stringify(month_select_option.value));
            localStorage.setItem("day", JSON.stringify(day));
            localStorage.setItem("apartment_id", JSON.stringify(tr.getAttribute("id")));

            setTimeout(() => {
                window.location.href = `http://127.0.0.1:8000/book/${JSON.parse(localStorage.getItem("apartment_id"))}`;
            }, 100);
        }

        month_select_option.addEventListener("change", showMonth);

        // ✅ Automatically select and display the current month on load
        const currentMonthName = new Date().toLocaleString('default', { month: 'long' });
        month_select_option.value = currentMonthName;
        showMonth();
    });




    Pusher.logToConsole = true;

    
    var pusher = new Pusher('c0afb1c1c05015b8a700', {
      cluster: 'eu'
    });

    var channel = pusher.subscribe('reservation-channel');
    channel.bind('reservation-event', function(data) {
        //alert(JSON.stringify(data.message));

        document.querySelector(".new_reservation").innerHTML = document.querySelector(".new_reservation").innerHTML + `
        
            

            <div class="col-xl-12">
                <div class="p-2 m-3" style="border: 2px solid black; border-radius: 7px;">
                    <h4>Name: ${data.name}</h4>
                    <h4>National Id: ${data.national_id}</h4>
                    <h4>Check In: ${data.check_in}</h4>
                    <h4>Check Out: ${data.check_out}</h4>
                    <h4>Resedential Unit: ${data.building_number == -1 ? '125 G' : data.building_number + ' / ' + data.apartment_number}</h4>
                            
                    <div class="pt-3">
                        <form method="POST" action="http://127.0.0.1:8000/confirm/${data.id}">
                            @csrf
                            <button class="btn btn-primary">Confirm</button>
                        </form>
                    </div>
                </div>
            </div>
        
        
        
        `

    });


</script>


@endsection