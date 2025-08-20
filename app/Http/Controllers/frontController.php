<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\FormData;
use App\Mail\NeedsHelp;
use App\Mail\PartyForm;
use Mail;

class frontController extends Controller
{


    function home(){
        return view('home');
    }
    function activities(){
        return view('activities');
    }
    function parties(){
        return view('parties');
    }
    function ticketbooking(){
        return view('ticketbooking');
    }

    function blogs(){
        return view('blog.main');
    }

    function contactUs(){
        return view('contact');
    }
    function singleblogs(){
        return view('blog.single');
    }

       function websecure(){
        return view("websecure");
    }
    function destroy(){
        session()->flush();
        return redirect('/safty');
    }

   function bookingSuccess(Request $req){
        
        $typeofticket = $req->ticket;
        $dateofvisit = $req->pickupdate;
        $noofvisit = $req->noofvisit;
        $totalprice = $req->totalPriceCalval;
        $duration = $req->duration;
        
        // $dbs->type_of_ticket = $typeofticket;
        // $dbs->date_of_visit = $dateofvisit;
        // $dbs->no_of_adults = $noofvisit;
        // $dbs->total_price = $totalprice;
        // $dbs->duration = $duration;
        // $dbs->save();
        
        $mailData = [
            'typeofticket' => $typeofticket, 
            'dateofvisit' => $dateofvisit, 
            'noofvisit' => $noofvisit, 
            'totalprice' => $totalprice,
            'duration'=>$duration,
        ];
          
        Mail::to('web.thakurdeva@gmail.com')->send(new FormData($mailData));
        return true;
    }

    function needHelpSuccess(Request $req){
        $name = $req->name;
        $phone = $req->phone;
        $email = $req->email;
        $message = $req->message;
        $mailData = [
            'name' => $name, 
            'phone' => $phone, 
            'email' => $email, 
            'message' => $message,
        ];
          
        Mail::to('web.thakurdeva@gmail.com')->send(new NeedsHelp($mailData));
        return true;

    }

     function PartyFormBooking(Request $req){
        $name = $req->name;
        $phone = $req->phone;
        $email = $req->email;
        $preferredDate = $req->preferredDate;
        $partytype = $req->partytype;
        $message = $req->message;

        $mailData = [
            'name' => $name, 
            'phone' => $phone, 
            'email' => $email, 
            'preferredDate' => $preferredDate, 
            'partytype' => $partytype, 
            'message' => $message,
        ];
          
        Mail::to('web.thakurdeva@gmail.com')->send(new PartyForm($mailData));
        return true;

    }

}



