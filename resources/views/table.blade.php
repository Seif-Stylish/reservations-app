{{--

@extends("layouts.parent")

@section("content")

<div class="py-4 text-center">
    @include("includes.message")
    <h2 class="text-primary">Table (User)</h2>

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
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const month_select_option = document.querySelector(".month_select_option");
    const tableHead = document.querySelector("#table-head tr");
    const tableBody = document.querySelector("#table-body");

    const apartments = @json($apartments);
    let reservations = @json($reservations); // Made mutable

    const monthDays = {
        January: 31, February: 28, March: 31, April: 30, May: 31,
        June: 30, July: 31, August: 31, September: 30,
        October: 31, November: 30, December: 31
    };

    function getDateString(month, day) {
        const monthIndex = Object.keys(monthDays).indexOf(month) + 1;
        const year = 2025;
        return `${year}-${String(monthIndex).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    function updateReservationInMemory(id, newCheckIn) {
        const reservation = reservations.find(r => r.reservation_id == id);
        if (!reservation) return;

        const checkInDate = new Date(newCheckIn);
        const oldCheckIn = new Date(reservation.check_in);
        const oldCheckOut = new Date(reservation.check_out);
        const duration = Math.ceil((oldCheckOut - oldCheckIn) / (1000 * 60 * 60 * 24));

        const newCheckOut = new Date(checkInDate);
        newCheckOut.setDate(newCheckOut.getDate() + duration);

        reservation.check_in = newCheckIn;
        reservation.check_out = newCheckOut.toISOString().slice(0, 10);
    }

    function showMonth() {
        const selectedMonth = month_select_option.value;
        const daysInMonth = monthDays[selectedMonth];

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
            tr.setAttribute("id", apartment.apartment_id);

            const td = document.createElement("td");
            td.textContent = (apartment.building_number == -1)
                ? "125 / G"
                : `${apartment.building_number} / ${apartment.apartment_number}`;
            tr.appendChild(td);

            let day = 1;
            while (day <= daysInMonth) {
                const dateStr = getDateString(selectedMonth, day);
                const cellDate = new Date(dateStr);

                const matchingReservation = reservations.find(r => {
                    const checkIn = new Date(r.check_in);
                    const checkOut = new Date(r.check_out);
                    const current = new Date(dateStr);
                    return parseInt(r.building_number) === parseInt(apartment.building_number)
                        && parseInt(r.apartment_number) === parseInt(apartment.apartment_number)
                        && current >= checkIn && current <= checkOut;
                });

                if (matchingReservation && dateStr === matchingReservation.check_in) {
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
                        if (tempDate > checkOutDate || tempDate.getMonth() !== currentMonth) break;
                        colSpan++;
                    }

                    const td = document.createElement("td");
                    td.colSpan = colSpan || 1;
                    td.classList.add("reservation-cell");
                    td.setAttribute("draggable", "true");
                    td.dataset.reservationId = matchingReservation.reservation_id;
                    td.dataset.building = apartment.building_number;
                    td.dataset.apartment = apartment.apartment_number;
                    td.dataset.date = matchingReservation.check_in;

                    td.textContent = matchingReservation.guest_name;

                    if (checkOutDate.getMonth() !== checkInDate.getMonth()) {
                        td.textContent += ` (→ ${checkOutDate.getDate().toString().padStart(2, '0')}-${checkOutDate.toLocaleString('default', { month: 'short' })})`;
                    }

                    td.style.textAlign = "center";
                    td.style.cursor = "grab";
                    td.style.border = "2px solid black";
                    td.style.backgroundColor = (today > checkOutDate)
                        ? "#ff9999"
                        : (matchingReservation.pick_up == 1 ? "lightgreen" : (matchingReservation.is_confirmed == 1 ? "lightblue" : "yellow"));

                    td.addEventListener("dragstart", e => {
                        e.dataTransfer.setData("text/plain", JSON.stringify({
                            id: matchingReservation.reservation_id
                        }));
                    });

                    td.addEventListener("click", () => {
                        setTimeout(() => {
                            window.location.href = `/reservation_details/${matchingReservation.reservation_id}`;
                        }, 100);
                    });

                    tr.appendChild(td);
                    day += colSpan;
                } else {
                    const td = document.createElement("td");
                    td.style.textAlign = "center";
                    td.dataset.day = day;
                    td.dataset.date = dateStr;

                    if (cellDate < today) {
                        td.style.backgroundColor = "#f0f0f0";
                        td.style.cursor = "not-allowed";
                    } else {
                        td.style.cursor = "pointer";
                        td.addEventListener("click", chooseApartment);

                        td.ondragover = e => e.preventDefault();
                        td.ondrop = function (e) {
                            e.preventDefault();
                            const data = JSON.parse(e.dataTransfer.getData("text/plain"));
                            const newDate = this.dataset.date;

                            fetch(`/update-reservation/${data.id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ new_check_in: newDate })
                            })
                            .then(res => res.json())
                            .then(response => {
                                if (response.success) {
                                    updateReservationInMemory(data.id, newDate);
                                    showMonth(); // 🔁 Re-render instead of refresh
                                } else {
                                    alert("Update failed.");
                                }
                            })
                            .catch(() => alert("An error occurred while updating."));
                        };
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
            window.location.href = `/book/${JSON.parse(localStorage.getItem("apartment_id"))}`;
        }, 100);
    }

    month_select_option.addEventListener("change", showMonth);
    const currentMonthName = new Date().toLocaleString('default', { month: 'long' });
    month_select_option.value = currentMonthName;
    showMonth();
});
</script>



@endsection


--}}


@extends("layouts.parent")

@section("content")

<div class="py-4 my-5"></div>

<div class="py-4 text-center">
    @include("includes.message")
    <h2 class="text-primary">Table (User)</h2>
</div>

<table class="table table-bordered table-striped" style="z-index: 3">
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
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<!--

<script>
document.addEventListener("DOMContentLoaded", function () {
    const tableHead = document.querySelector("#table-head tr");
    const tableBody = document.querySelector("#table-body");

    const apartments = @json($apartments);
    let reservations = @json($reservations); // mutable

    const currentYear = new Date().getFullYear();
    const daysInYear = [];

    // Get every date in the year
    for (let month = 0; month < 12; month++) {
        const days = new Date(currentYear, month + 1, 0).getDate();
        for (let day = 1; day <= days; day++) {
            const date = new Date(currentYear, month, day);
            const dateStr = date.toISOString().split('T')[0];
            daysInYear.push(dateStr);
        }
    }

    function updateReservationInMemory(id, newCheckIn) {
        const reservation = reservations.find(r => r.reservation_id == id);
        if (!reservation) return;

        const checkInDate = new Date(newCheckIn);
        const oldCheckIn = new Date(reservation.check_in);
        const oldCheckOut = new Date(reservation.check_out);
        const duration = Math.ceil((oldCheckOut - oldCheckIn) / (1000 * 60 * 60 * 24));

        const newCheckOut = new Date(checkInDate);
        newCheckOut.setDate(newCheckOut.getDate() + duration);

        reservation.check_in = newCheckIn;
        reservation.check_out = newCheckOut.toISOString().slice(0, 10);
    }

    function renderYearView() {
        tableHead.innerHTML = '<th>Flat</th>';

        daysInYear.forEach(dateStr => {
            const th = document.createElement("th");
            const dateObj = new Date(dateStr);
            th.textContent = `${dateObj.getDate()}/${dateObj.getMonth() + 1}`;
            tableHead.appendChild(th);
        });

        tableBody.innerHTML = "";
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        apartments.forEach(apartment => {
            const tr = document.createElement("tr");
            tr.setAttribute("id", apartment.apartment_id);

            const td = document.createElement("td");
            td.textContent = (apartment.building_number == -1)
                ? "125 / G"
                : `${apartment.building_number} / ${apartment.apartment_number}`;
            tr.appendChild(td);

            for (let i = 0; i < daysInYear.length;) {
                const currentDateStr = daysInYear[i];
                const currentDate = new Date(currentDateStr);

                const matchingReservation = reservations.find(r => {
                    const checkIn = new Date(r.check_in);
                    const checkOut = new Date(r.check_out);
                    return parseInt(r.building_number) === parseInt(apartment.building_number)
                        && parseInt(r.apartment_number) === parseInt(apartment.apartment_number)
                        && currentDate >= checkIn && currentDate <= checkOut
                        && currentDateStr === r.check_in;
                });

                if (matchingReservation) {
                    const checkInDate = new Date(matchingReservation.check_in);
                    const checkOutDate = new Date(matchingReservation.check_out);
                    checkInDate.setHours(0, 0, 0, 0);
                    checkOutDate.setHours(0, 0, 0, 0);

                    const duration = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)) + 1;

                    const td = document.createElement("td");
                    td.colSpan = duration;
                    td.classList.add("reservation-cell");
                    td.setAttribute("draggable", "true");
                    td.dataset.reservationId = matchingReservation.reservation_id;
                    td.dataset.building = apartment.building_number;
                    td.dataset.apartment = apartment.apartment_number;
                    td.dataset.date = matchingReservation.check_in;
                    td.textContent = matchingReservation.guest_name;

                    td.style.textAlign = "center";
                    td.style.cursor = "grab";
                    td.style.border = "2px solid black";
                    td.style.backgroundColor = (today > checkOutDate)
                        ? "#ff9999"
                        : (matchingReservation.pick_up == 1 ? "lightgreen" : (matchingReservation.is_confirmed == 1 ? "lightblue" : "yellow"));

                    td.addEventListener("dragstart", e => {
                        e.dataTransfer.setData("text/plain", JSON.stringify({
                            id: matchingReservation.reservation_id
                        }));
                    });

                    td.addEventListener("click", () => {
                        setTimeout(() => {
                            window.location.href = `/reservation_details/${matchingReservation.reservation_id}`;
                        }, 100);
                    });

                    tr.appendChild(td);
                    i += duration;
                } else {
                    const td = document.createElement("td");
                    td.dataset.date = currentDateStr;
                    td.style.textAlign = "center";

                    if (currentDate < today) {
                        td.style.backgroundColor = "#f0f0f0";
                        td.style.cursor = "not-allowed";
                    } else {
                        td.style.cursor = "pointer";
                        td.addEventListener("click", chooseApartment);

                        td.ondragover = e => e.preventDefault();
                        td.ondrop = function (e) {
                            e.preventDefault();
                            const data = JSON.parse(e.dataTransfer.getData("text/plain"));
                            const newDate = this.dataset.date;

                            fetch(`/update-reservation/${data.id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ new_check_in: newDate })
                            })
                            .then(res => res.json())
                            .then(response => {
                                if (response.success) {
                                    updateReservationInMemory(data.id, newDate);
                                    renderYearView();
                                } else {
                                    alert("Update failed.");
                                }
                            })
                            .catch(() => alert("An error occurred while updating."));
                        };
                    }

                    tr.appendChild(td);
                    i++;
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
        const date = td.dataset.date;
        const apartment_id = tr.getAttribute("id");

        localStorage.setItem("building_no", JSON.stringify(building_no));
        localStorage.setItem("apartment_no", JSON.stringify(apartment_no));
        localStorage.setItem("day", JSON.stringify((new Date(date)).getDate()));
        localStorage.setItem("month", JSON.stringify((new Date(date)).toLocaleString('default', { month: 'long' })));
        localStorage.setItem("apartment_id", JSON.stringify(apartment_id));

        setTimeout(() => {
            window.location.href = `/book/${apartment_id}`;
        }, 100);
    }

    renderYearView();
});
</script>

-->

@extends("layouts.parent")

@section("content")

<div class="py-4 text-center">
    @include("includes.message")
    <h2 class="text-primary">Table (User)</h2>
</div>

<div class="table-responsive" style="max-height: 80vh; overflow: auto;">
    <table class="table table-bordered table-striped table-fixed" style="min-width: max-content;">
        <thead id="table-head">
            <tr>
                <th class="sticky-col sticky-header bg-white">Flat</th>
                <!-- Dynamic Day Headers -->
            </tr>
        </thead>
        <tbody id="table-body">
            <!-- Dynamic Rows -->
        </tbody>
    </table>
</div>

<script src="{{ url('js/jquery-3.5.1.js') }}"></script>
<script src="{{ url('js/popper.min.js') }}"></script>
<script src="{{ url('js/bootstrap.min.js') }}"></script>
<script src="{{ url('js/main.js') }}"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<style>
    /* Sticky header row */
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    /* Sticky first column */
    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 20;
    }

    /* Ensure first column header (Flat) is above other headers */
    thead .sticky-col {
        z-index: 30;
    }

    /* Prevent table cells from shrinking */
    .table-fixed th,
    .table-fixed td {
        white-space: nowrap;
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const tableHead = document.querySelector("#table-head tr");
    const tableBody = document.querySelector("#table-body");

    const apartments = @json($apartments);
    let reservations = @json($reservations);

    const currentYear = new Date().getFullYear();
    const daysInYear = [];

    for (let month = 0; month < 12; month++) {
        const days = new Date(currentYear, month + 1, 0).getDate();
        for (let day = 1; day <= days; day++) {
            const date = new Date(currentYear, month, day);
            const dateStr = date.toISOString().split('T')[0];
            daysInYear.push(dateStr);
        }
    }

    function updateReservationInMemory(id, newCheckIn) {
        const reservation = reservations.find(r => r.reservation_id == id);
        if (!reservation) return;

        const checkInDate = new Date(newCheckIn);
        const oldCheckIn = new Date(reservation.check_in);
        const oldCheckOut = new Date(reservation.check_out);
        const duration = Math.ceil((oldCheckOut - oldCheckIn) / (1000 * 60 * 60 * 24));

        const newCheckOut = new Date(checkInDate);
        newCheckOut.setDate(newCheckOut.getDate() + duration);

        reservation.check_in = newCheckIn;
        reservation.check_out = newCheckOut.toISOString().slice(0, 10);
    }

    function renderYearView() {
        tableHead.innerHTML = '<th class="sticky-col sticky-header bg-white">Flat</th>';

        daysInYear.forEach(dateStr => {
            const th = document.createElement("th");
            const dateObj = new Date(dateStr);
            th.textContent = `${dateObj.getDate()}/${dateObj.getMonth() + 1}`;
            th.classList.add("sticky-header", "bg-white");
            tableHead.appendChild(th);
        });

        tableBody.innerHTML = "";
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        apartments.forEach(apartment => {
            const tr = document.createElement("tr");
            tr.setAttribute("id", apartment.apartment_id);

            const td = document.createElement("td");
            td.textContent = (apartment.building_number == -1)
                ? "125 / G"
                : `${apartment.building_number} / ${apartment.apartment_number}`;
            td.classList.add("sticky-col", "bg-white");
            tr.appendChild(td);

            for (let i = 0; i < daysInYear.length;) {
                const currentDateStr = daysInYear[i];
                const currentDate = new Date(currentDateStr);

                const matchingReservation = reservations.find(r => {
                    const checkIn = new Date(r.check_in);
                    const checkOut = new Date(r.check_out);
                    return parseInt(r.building_number) === parseInt(apartment.building_number)
                        && parseInt(r.apartment_number) === parseInt(apartment.apartment_number)
                        && currentDate >= checkIn && currentDate <= checkOut
                        && currentDateStr === r.check_in;
                });

                if (matchingReservation) {
                    const checkInDate = new Date(matchingReservation.check_in);
                    const checkOutDate = new Date(matchingReservation.check_out);
                    checkInDate.setHours(0, 0, 0, 0);
                    checkOutDate.setHours(0, 0, 0, 0);

                    const duration = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)) + 1;

                    const td = document.createElement("td");
                    td.colSpan = duration;
                    td.classList.add("reservation-cell");
                    td.setAttribute("draggable", "true");
                    td.dataset.reservationId = matchingReservation.reservation_id;
                    td.dataset.building = apartment.building_number;
                    td.dataset.apartment = apartment.apartment_number;
                    td.dataset.date = matchingReservation.check_in;
                    td.textContent = matchingReservation.guest_name;

                    td.style.textAlign = "center";
                    td.style.cursor = "grab";
                    td.style.border = "2px solid black";
                    td.style.backgroundColor = (today >= checkOutDate)
                        ? "#ff9999"
                        : (matchingReservation.pick_up == 1 ? "lightgreen" : (matchingReservation.is_confirmed == 1 ? "lightblue" : "yellow"));

                    if (matchingReservation.blacklisted == 1) {
                        td.style.backgroundColor = "black";
                        td.style.color = "white";
                    }

                    td.addEventListener("dragstart", e => {
                        e.dataTransfer.setData("text/plain", JSON.stringify({
                            id: matchingReservation.reservation_id
                        }));
                    });

                    td.addEventListener("click", () => {
                        setTimeout(() => {
                            window.location.href = `/reservation_details/${matchingReservation.reservation_id}`;
                        }, 100);
                    });

                    tr.appendChild(td);
                    i += duration;
                } else {
                    const td = document.createElement("td");
                    td.dataset.date = currentDateStr;
                    td.style.textAlign = "center";

                    if (currentDate < today) {
                        td.style.backgroundColor = "#f0f0f0";
                        td.style.cursor = "not-allowed";
                    } else {
                        td.style.cursor = "pointer";
                        td.addEventListener("click", chooseApartment);

                        td.ondragover = e => e.preventDefault();
                        td.ondrop = function (e) {
                            e.preventDefault();
                            const data = JSON.parse(e.dataTransfer.getData("text/plain"));
                            const newDate = this.dataset.date;

                            fetch(`/update-reservation/${data.id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ new_check_in: newDate })
                            })
                            .then(res => res.json())
                            .then(response => {
                                if (response.success) {
                                    updateReservationInMemory(data.id, newDate);
                                    renderYearView();
                                } else {
                                    alert("Update failed.");
                                }
                            })
                            .catch(() => alert("An error occurred while updating."));
                        };
                    }

                    tr.appendChild(td);
                    i++;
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
        const date = td.dataset.date;
        const apartment_id = tr.getAttribute("id");

        localStorage.setItem("building_no", JSON.stringify(building_no));
        localStorage.setItem("apartment_no", JSON.stringify(apartment_no));
        localStorage.setItem("day", JSON.stringify((new Date(date)).getDate()));
        localStorage.setItem("month", JSON.stringify((new Date(date)).toLocaleString('default', { month: 'long' })));
        localStorage.setItem("apartment_id", JSON.stringify(apartment_id));

        setTimeout(() => {
            window.location.href = `/book/${apartment_id}`;
        }, 100);
    }

    renderYearView();
});
</script>

@endsection
