<?php

namespace App\Http\Controllers;

use App\Events\ConfirmedSuccessfully;
use App\Events\Reserved;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationsController extends Controller
{
    public function book($id)
    {
        $apartment = DB::select("select a.* , h.military_cost , h.civilian_cost from apartments a , housing_type h where a.type_id = h.id and a.id = $id");

        $apartment = $apartment[0];

        return view("book" , compact("apartment"));
    }

    public function book_post(Request $request , $a_id)
    {
        $rules = [];
        $data = $request->except("_token");

        $a_id = (int)$a_id;

        $data["cost_per_night"] = (int)$data["cost_per_night"];

        $cost_per_night = $data["cost_per_night"];

        if($data["tourist_status"] == 0)
        {
            // military
            $rules = [
                "tourist_status" => ["required", "in:0,1"],
                "military_id" => ["required", "string", "regex:/^\d+$/"],
                "military_level" => ["required"],
                "name" => ["required", "string", "min:3", "max:50"],
                "check_in" => ["required", "date", "date_format:Y-m-d"],
                "check_out" => ["required", "date", "date_format:Y-m-d"],
                "national_id" => ["required", "string", "digits:14"],
                "phone_number" => ["required", "regex:/^01[0125][0-9]{8}$/"],
                "car_number" => ["required", "string", "max:10"],
                "comment" => ["nullable", "string", "max:255"]
            ];
        }
        else
        {
            // civilian
            $rules = [
                "tourist_status" => ["required", "in:0,1"],
                "name" => ["required", "string", "min:3", "max:50"],
                "check_in" => ["required", "date", "date_format:Y-m-d"],
                "check_out" => ["required", "date", "date_format:Y-m-d"],
                "national_id" => ["required", "string", "digits:14"],
                "phone_number" => ["required", "regex:/^01[0125][0-9]{8}$/"],
                "car_number" => ["required", "string", "max:10"],
                "comment" => ["nullable", "string", "max:255"]
            ];
        }

        $request->validate($rules);

        $guest_name = $data["name"];

        $guest_id = $data["national_id"];

        $guest_military_id = $data["military_id"];

        $blacklisted = DB::select("select * from reservations where name = '$guest_name'");

        if(count($blacklisted))
        {
            $blacklisted_id = $blacklisted[0]->id;
            return redirect()->route("book" , $a_id)->with("error" , "this person is blacklisted<br>for more details, click <a href='http://127.0.0.1:8000/reservation_details/$blacklisted_id' style='text-decoration: none'>here</a>");
            // go back with the user details
        }
        
        //dd($data);

        $apartment_id = DB::select("select a.id from apartments a where a.id = $a_id")[0]->id;

        $data["apartment_id"] = $apartment_id;

        //$is_reserved = DB::select("select * from reservations where apartment_id = $apartment_id  and check_in > CURDATE() and check_out > CURDATE()");

        $check_in = $data["check_in"];

        $check_out = $data["check_out"];

        $before_conflict = DB::select("select * from reservations where apartment_id = $apartment_id and ( check_in > '$check_in' and check_in < '$check_out' )");

        $in_between_conflict = DB::select("select * from reservations where apartment_id = $apartment_id and ( (check_in < '$check_in' and check_out > '$check_in') or (check_in < '$check_out' and check_out > '$check_out') )");

        // "select * from reservations where apartment_id = $apartment_id and (check_in < '$check_in' and check_out > '$check_in') or (check_in < '$check_out' and check_out > '$check_out')"

        if(count($in_between_conflict) > 0 || count($before_conflict) > 0)
        {
            return redirect()->route("book" , $a_id)->with("error" , "There is a conflict while reserving this room<br>please try another dates");
        }

        /*

            select r.id as reservation_id , r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.military_cost , ht.civilian_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id


            select r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.military_cost , ht.civilian_cost , (DATEDIFF(check_out , check_in) + 1) * ht.military_cost + (DATEDIFF(check_out , check_in) + 1) * 100 + 500 as total_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id

        */
        $checkInDate = Carbon::parse($data["check_in"]);
        $checkOutDate = Carbon::parse($data["check_out"]);
        
        $bookedDays = $checkOutDate->diffInDays($checkInDate) + 1;

        $current_reservation = 0;

        

        $reserved_successfully_id = DB::table("reservations")->insertGetId($data);



        if($data["tourist_status"] == 0)
        {
            // military

            $current_reservation = DB::select("select r.id as reservation_id , r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.military_cost , (DATEDIFF(check_out , check_in) + 1) * $cost_per_night + (DATEDIFF(check_out , check_in) + 1) * 100 + 500 as total_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id and r.id = $reserved_successfully_id")[0];
        }
        else
        {
            // civilian

            $current_reservation = DB::select("select r.id as reservation_id , r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.civilian_cost , (DATEDIFF(check_out , check_in) + 1) * $cost_per_night + (DATEDIFF(check_out , check_in) + 1) * 100 + 500 as total_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id and r.id = $reserved_successfully_id")[0];
        }


        if($reserved_successfully_id)
        {
            $reservation_info = DB::select("select r.check_in , r.check_out , a.number as apartment_number , b.number as building_number from reservations r , apartments a , buildings b where r.id = $reserved_successfully_id and r.apartment_id = a.id and a.building_id = b.id")[0];

            $cost_updated = DB::update("update reservations set cost = $current_reservation->total_cost where id = $reserved_successfully_id");

            event(new Reserved($reserved_successfully_id , $data["name"] , $data["national_id"] , $data["check_in"] , $data["check_out"] , $reservation_info->building_number , $reservation_info->apartment_number));

            return redirect()->route("book" , $a_id)->with("success" , "reserved successfully<br>building number: ".$reservation_info->building_number."<br>apartment number: ".$reservation_info->apartment_number."<br>from ".$reservation_info->check_in." to ".$reservation_info->check_out);
        }

        return redirect()->route("book" , $a_id)->with("error" , "Something went wrong!\nPlease try again later");
    }

    public function table()
    {
        $apartments = DB::select("select a.id as apartment_id , a.number as apartment_number , b.number as building_number from apartments a , buildings b
        where a.building_id = b.id
        order by b.id
        ");

        $reservations = DB::select("select r.is_confirmed , r.blacklisted , r.pick_up , r.national_id , r.id as reservation_id , r.name as guest_name , a.number as apartment_number , b.number as building_number ,  r.check_in , r.check_out from reservations r, apartments a , buildings b where r.apartment_id = a.id and a.building_id = b.id");

        //dd($reservations);

        return view("table" , compact("apartments" , "reservations"));
    }

    public function updateReservation(Request $request, $id)
    {
        $newCheckIn = $request->input('new_check_in');
        $reservation = DB::table('reservations')->where('id', $id)->first();

        if (!$reservation) {
            return response()->json(['success' => false]);
        }

        $oldCheckIn = new \DateTime($reservation->check_in);
        $oldCheckOut = new \DateTime($reservation->check_out);
        $interval = $oldCheckIn->diff($oldCheckOut)->days;

        $newCheckInDate = new \DateTime($newCheckIn);
        $newCheckOutDate = clone $newCheckInDate;
        $newCheckOutDate->modify("+$interval days");

        DB::table('reservations')->where('id', $id)->update([
            'check_in' => $newCheckInDate->format('Y-m-d'),
            'check_out' => $newCheckOutDate->format('Y-m-d'),
        ]);

        return response()->json(['success' => true]);
    }

    public function extend($id, Request $request)
    {
        $reservation = DB::table('reservations')->where('id', $id)->first();
        $reservation->check_out = $request->new_check_out;
        $reservation->save();

        return response()->json(['success' => true]);
    }


    public function admin()
    {
        $apartments = DB::select("select a.id as apartment_id , a.number as apartment_number , b.number as building_number from apartments a , buildings b
        where a.building_id = b.id
        order by b.id
        ");

        $reservations = DB::select("select r.is_confirmed , r.pick_up , r.national_id , r.id as reservation_id , r.name as guest_name , a.number as apartment_number , b.number as building_number ,  r.check_in , r.check_out from reservations r, apartments a , buildings b where r.apartment_id = a.id and a.building_id = b.id");

        //dd($reservations);

        return view("admin" , compact("apartments" , "reservations"));
    }

    public function x()
    {
        return redirect()->route("table");
    }

    public function reservations(Request $request)
    {
        /*

        $reservations = DB::select("select * from reservations");

        // advanced search

        return view("reservations" , compact("reservations"));

        */


        $query = DB::table("reservations as r")
            ->join("apartments as a", "r.apartment_id", "=", "a.id")
            ->join("buildings as b", "a.building_id", "=", "b.id")
            ->join("housing_type as ht", "a.type_id", "=", "ht.id")
            ->select(
                "r.id as reservation_id",
                "r.blacklisted",
                "r.comment",
                "r.cost_per_night",
                "r.pick_up",
                "r.is_confirmed",
                "r.name as guest_name",
                "r.tourist_status",
                "r.check_in",
                "r.check_out",
                "r.military_id",
                "r.military_level",
                "b.number as building_number",
                "a.number as apartment_number",
                "ht.type",
                "ht.id as type_id",
                "ht.military_cost",
                "ht.civilian_cost",
                "r.cost"
            );

        // ✅ Apply filters if provided
        if ($request->filled("check_in_date")) {
            $query->whereDate("r.check_in", ">=", $request->check_in_date);
        }

        if ($request->filled("check_out_date")) {
            $query->whereDate("r.check_out", "<=", $request->check_out_date);
        }

        if ($request->filled("building_number")) {
            $query->where("b.number", $request->building_number);
        }

        if ($request->filled("apartment_number")) {
            $query->where("a.number", $request->apartment_number);
        }

        $reservations = $query->get();

        return view("reservations", compact("reservations"));


    }

    public function reservation_details($id)
    {
        $reservation = DB::select("select r.id as reservation_id , r.blacklisted , r.comment ,  r.cost_per_night , r.pick_up , r.is_confirmed , r.name as guest_name , r.tourist_status , r.check_in , r.check_out , r.military_id , r.military_level , b.number as building_number , a.number as apartment_number , ht.type , ht.id as type_id , ht.military_cost , ht.civilian_cost , r.cost
        from reservations r , apartments a , buildings b , housing_type ht
        where r.id = $id and r.apartment_id = a.id and a.building_id = b.id and a.type_id = ht.id")[0];

        return view("reservation_details" , compact("reservation"));
    }

    public function edit($id)
    {
        $reservation = DB::select("select r.* , a.number as apartment_number , b.number as building_number , h.military_cost , h.civilian_cost
        from reservations r , apartments a , buildings b , housing_type h
        where r.id = $id and r.apartment_id = a.id and a.building_id = b.id and a.type_id = h.id");

        if(count($reservation) <= 0)
        {
            return redirect()->route("table");
        }

        $reservation = $reservation[0];

        $apartments = DB::select("select a.id as apartment_id , b.id as building_id , a.number as apartment_number , b.number as building_number
        from apartments a , buildings b where a.building_id = b.id
        order by b.id");

        return view("edit" , compact("reservation" , "apartments"));
    }

    public function update(Request $request , $id)
    {
        $rules = [];

        $id = (int)$id;

        $data = $request->all();

        $data = $request->except("_token");

        $data["cost_per_night"] = (int)$data["cost_per_night"];

        $cost_per_night = $data["cost_per_night"];

        if($data["tourist_status"] == 0)
        {
            // military
            $rules = [
                "tourist_status" => ["required", "in:0,1"],
                "military_id" => ["required", "string", "regex:/^\d+$/"],
                "military_level" => ["required"],
                "name" => ["required", "string", "min:3", "max:50"],
                "check_in" => ["required", "date", "date_format:Y-m-d"],
                "check_out" => ["required", "date", "date_format:Y-m-d"],
                "national_id" => ["required", "string", "digits:14"],
                "phone_number" => ["required", "regex:/^01[0125][0-9]{8}$/"],
                "car_number" => ["required", "string", "max:10"],
                "comment" => ["nullable", "string", "max:255"]
            ];
        }
        else
        {
            // civilian
            $rules = [
                "tourist_status" => ["required", "in:0,1"],
                "name" => ["required", "string", "min:3", "max:50"],
                "check_in" => ["required", "date", "date_format:Y-m-d"],
                "check_out" => ["required", "date", "date_format:Y-m-d"],
                "national_id" => ["required", "string", "digits:14"],
                "phone_number" => ["required", "regex:/^01[0125][0-9]{8}$/"],
                "car_number" => ["required", "string", "max:10"],
                "comment" => ["nullable", "string", "max:255"]
            ];
        }

        $request->validate($rules);

        $check_in = $data["check_in"];

        $check_out = $data["check_out"];

        $before_conflict = DB::select("select * from reservations where apartment_id = ". $data['apartment_id'] . "    and ( check_in > '$check_in' and check_in < '$check_out' ) and id <> $id");

        $in_between_conflict = DB::select("select * from reservations where apartment_id = " . $data['apartment_id'] . " and ( (check_in < '$check_in' and check_out > '$check_in') or (check_in < '$check_out' and check_out > '$check_out') ) and id <> $id");

        // "select * from reservations where apartment_id = $apartment_id and (check_in < '$check_in' and check_out > '$check_in') or (check_in < '$check_out' and check_out > '$check_out')"

        if(count($in_between_conflict) > 0 || count($before_conflict) > 0)
        {
            return redirect()->route("edit" , $id)->with("error" , "There is a conflict while reserving this room<br>please try another dates");
        }

        $updated_successfully_id =  DB::table('reservations')->where('id', $id)->update($data);

        $current_reservation = 0;

        if($data["tourist_status"] == 0)
        {
            // military

            $current_reservation = DB::select("select r.id as reservation_id , r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.military_cost , (DATEDIFF(check_out , check_in) + 1) * $cost_per_night + (DATEDIFF(check_out , check_in) + 1) * 100 + 500 as total_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id and r.id = $id")[0];
        }
        else
        {
            // civilian

            $current_reservation = DB::select("select r.id as reservation_id , r.name , r.check_in , r.check_out , DATEDIFF(check_out , check_in) + 1 as no_of_days , a.number as apartment_number , ht.type , ht.civilian_cost , (DATEDIFF(check_out , check_in) + 1) * $cost_per_night + (DATEDIFF(check_out , check_in) + 1) * 100 + 500 as total_cost from reservations r , apartments a , housing_type ht
            where r.apartment_id = a.id and a.type_id = ht.id and r.id = $id")[0];
        }

        

        if($updated_successfully_id)
        {
            $cost_updated = DB::update("update reservations set cost = $current_reservation->total_cost where id = $id");
            return redirect()->route("edit" , $id)->with("success" , "updated successfully");
        }

        return redirect()->route("edit" , $id)->with("error" , "Something went wrong!\nPlease try again later");

    }

    public function confirm($id)
    {
        $is_confirmed = DB::update("update reservations set is_confirmed = 1 where id = $id");

        if($is_confirmed)
        {
            return redirect()->route('admin')->with("success" , "confirmed successfully");
        }
        return redirect()->route('admin')->with("error" , "something went wrong!\nPlease try again later");
    }

    public function mark_as_pick_up($id)
    {
        $reservation = DB::select("select * from reservations where id = $id");
        if(count($reservation) == 0)
        {
            return redirect()->back();
        }

        $reservation = $reservation[0];
        
        if($reservation->pick_up != 0)
        {
            return redirect()->back();
        }

        $is_pick_up = DB::update("update reservations set pick_up = 1 where id = $id");

        if($is_pick_up)
        {
            event(new ConfirmedSuccessfully($id));
            return redirect()->route("reservation_details" , $id)->with("success" , "The client has arrived and ready to check in");
        }
    }

    public function blacklist($id)
    {
        $is_blacklisted = DB::update("update reservations set blacklisted = 1 where id = $id");

        if($is_blacklisted)
        {
            return redirect()->route("reservation_details" , $id)->with("success" , "this person has been blacklisted");
        }
    }

    /*
    public function reject($id)
    {
        $is_rejected = DB::update("update reservations set is_confirmed = -1 where id = $id");

        if($is_rejected)
        {
            return redirect()->route('admin')->with("success" , "rejected successfully");
        }
        return redirect()->route('admin')->with("error" , "something went wrong!\nPlease try again later");
    }
    */

}
